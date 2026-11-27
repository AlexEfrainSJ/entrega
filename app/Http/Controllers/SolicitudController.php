<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Solicitud;
use App\Services\Asistente;
use App\Services\Avisos;
use App\Support\DiasHabiles;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SolicitudController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Solicitud::visiblesPara($request->user())->with('turnos.area')->latest('id');

        if ($q = trim((string) $request->query('q'))) {
            $consulta->where(fn ($w) => $w
                ->where('folio', 'like', '%'.$q.'%')
                ->orWhere('solicitante_nombre', 'like', '%'.$q.'%')
                ->orWhere('asunto', 'like', '%'.$q.'%'));
        }
        if ($estado = $request->query('estado')) {
            $consulta->where('estado', $estado);
        }
        if ($area = $request->query('area')) {
            $consulta->whereHas('turnos', fn ($t) => $t->where('area_id', $area));
        }

        $solicitudes = $consulta->limit(300)->get();

        // El semáforo se calcula, no se guarda: se filtra ya con los datos en memoria.
        if ($semaforo = $request->query('semaforo')) {
            $solicitudes = $solicitudes->filter(fn ($s) => $s->semaforo === $semaforo)->values();
        }

        return view('solicitudes.index', [
            'solicitudes' => $solicitudes,
            'areas' => Area::orderBy('nombre')->get(),
        ]);
    }

    public function create()
    {
        return view('solicitudes.create', [
            'areas' => Area::orderBy('nombre')->get(),
            'tipos' => Solicitud::TIPOS,
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'fecha_recepcion' => 'required|date_format:Y-m-d',
            'asunto' => 'required|string|max:200',
            'descripcion' => 'nullable|string|max:3000',
            'tipo_asunto' => ['required', Rule::in(Solicitud::TIPOS)],
            'dependencia_origen' => 'nullable|string|max:120',
            'solicitante_nombre' => 'required|string|min:3|max:150',
            'solicitante_telefono' => ['required', 'regex:/^[0-9]{10}$/'],
            'solicitante_correo' => 'nullable|email|max:120',
            'solicitante_colonia' => 'required|string|max:120',
            'revision_notas' => 'nullable|string|max:1000',
            'etiquetas' => 'nullable|string|max:200',
            'areas' => 'nullable|array',
            'areas.*' => 'integer|exists:areas,id',
            'documento' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $solicitud = DB::transaction(function () use ($request, $datos) {
            $solicitud = Solicitud::create(array_merge(
                Arr::only($datos, [
                    'fecha_recepcion', 'asunto', 'descripcion', 'tipo_asunto', 'dependencia_origen',
                    'solicitante_nombre', 'solicitante_telefono', 'solicitante_correo', 'solicitante_colonia',
                    'revision_notas', 'etiquetas',
                ]),
                [
                    'folio' => 'TEMP-'.Str::random(20),
                    'legible' => $request->boolean('legible'),
                    'cumple_requisitos' => $request->boolean('cumple_requisitos'),
                    'estado' => 'recibida',
                    'fecha_limite' => DiasHabiles::sumar(Carbon::parse($datos['fecha_recepcion']), Solicitud::PLAZO_BASE),
                    'recibido_por' => $request->user()->id,
                ]
            ));

            // El folio sale del identificador: la base de datos garantiza que no se repite.
            $solicitud->update(['folio' => sprintf('OP-%s-%06d', now()->format('Y'), $solicitud->id)]);

            $solicitud->guardarDocumento($request->file('documento'), 'solicitud');
            $solicitud->registrar('Solicitud registrada', 'Folio '.$solicitud->folio.'. Recibió: '.$request->user()->name);

            return $solicitud;
        });

        if (! empty($datos['areas'])) {
            $solicitud->canalizar($datos['areas']);
        }

        return redirect()->route('solicitudes.show', $solicitud)
            ->with('ok', 'Solicitud registrada con el folio '.$solicitud->folio.'. Ya puede imprimir el acuse.');
    }

    public function show(Request $request, Solicitud $solicitud)
    {
        abort_unless($solicitud->visiblePara($request->user()), 403);

        $solicitud->load(['recibio', 'turnos.area', 'documentos', 'movimientos.user']);
        $areasLibres = Area::whereNotIn('id', $solicitud->turnos->pluck('area_id'))->orderBy('nombre')->get();

        return view('solicitudes.show', compact('solicitud', 'areasLibres'));
    }

    public function acuse(Solicitud $solicitud)
    {
        return view('solicitudes.acuse', ['solicitud' => $solicitud->load(['recibio', 'turnos.area'])]);
    }

    public function apercibimiento(Solicitud $solicitud)
    {
        abort_unless($solicitud->turnos()->whereNotNull('apercibimiento_at')->exists(), 404);

        return view('solicitudes.apercibimiento', ['solicitud' => $solicitud->load('turnos.area')]);
    }

    /** Sugerencia de áreas con IA. El personal siempre revisa antes de guardar. */
    public function sugerir(Request $request)
    {
        $datos = $request->validate([
            'asunto' => 'required|string|max:200',
            'descripcion' => 'nullable|string|max:3000',
        ]);

        return response()->json(Asistente::sugerir($datos['asunto'], $datos['descripcion'] ?? ''));
    }

    public function documento(Request $request, Solicitud $solicitud)
    {
        $datos = $request->validate([
            'tipo' => ['required', Rule::in(['solicitud', 'respuesta', 'permiso'])],
            'documento' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $documento = $solicitud->guardarDocumento($request->file('documento'), $datos['tipo']);
        $solicitud->registrar('Documento adjuntado', ucfirst($datos['tipo']).': '.$documento->nombre);

        if (in_array($datos['tipo'], ['respuesta', 'permiso'], true)) {
            Avisos::alCiudadano($solicitud, 'Hay un documento disponible', 'Se agregó un documento a su expediente. Puede consultarlo en el portal.');
        }

        return back()->with('ok', 'Documento adjuntado al expediente.');
    }

    public function canalizar(Request $request, Solicitud $solicitud)
    {
        $datos = $request->validate([
            'areas' => 'required|array|min:1',
            'areas.*' => 'integer|exists:areas,id',
        ]);

        $solicitud->canalizar($datos['areas']);

        return back()->with('ok', 'Solicitud turnada y áreas notificadas.');
    }

    public function estado(Request $request, Solicitud $solicitud)
    {
        $datos = $request->validate([
            'estado' => ['required', Rule::in(array_keys(Solicitud::ESTADOS))],
            'nota' => 'required|string|max:300',
        ]);

        $solicitud->cambiarEstado($datos['estado'], $datos['nota']);

        return back()->with('ok', 'Estado actualizado.');
    }

    public function prorroga(Request $request, Solicitud $solicitud)
    {
        abort_if($solicitud->prorroga || $solicitud->estado === 'atendida', 422, 'No se puede registrar la prórroga.');

        $datos = $request->validate(['motivo' => 'required|string|min:5|max:300']);

        $solicitud->update([
            'prorroga' => true,
            'prorroga_motivo' => $datos['motivo'],
            'fecha_limite' => DiasHabiles::sumar($solicitud->fecha_limite, Solicitud::PLAZO_BASE),
        ]);

        $nueva = $solicitud->fecha_limite->format('d/m/Y');
        $solicitud->registrar('Prórroga autorizada', '15 días hábiles adicionales. Nueva fecha límite: '.$nueva.'. '.$datos['motivo']);
        Avisos::alCiudadano($solicitud, 'Prórroga en su solicitud', 'Se autorizó una prórroga de 15 días hábiles. Nueva fecha límite: '.$nueva.'.');

        return back()->with('ok', 'Prórroga registrada. Nueva fecha límite: '.$nueva.'.');
    }

    public function destroy(Request $request, Solicitud $solicitud)
    {
        $datos = $request->validate(['motivo' => 'required|string|min:5|max:300']);

        // La evidencia queda en el historial antes de ocultar el expediente.
        $solicitud->registrar(
            'Eliminación de expediente',
            'Motivo: '.$datos['motivo'].'. Asunto: '.$solicitud->asunto.'. Solicitante: '.$solicitud->solicitante_nombre.'.'
        );
        $solicitud->delete();

        return redirect()->route('solicitudes.index')
            ->with('ok', 'Expediente eliminado. Queda constancia en la bitácora.');
    }
}