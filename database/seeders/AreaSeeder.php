<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        // [nombre, correo, recibe copia, palabras clave para la sugerencia]
        $areas = [
            ['Presidencia Municipal', 'presidente@salinacruz.test', false, 'audiencia,cita,presidente,presidencia'],
            ['Sindicatura Procuradora y Hacendaria', 'sindicatura.hacendaria@salinacruz.test', false, 'patrimonio municipal,demanda,juicio,procuraduría'],
            ['Sindicatura de Gobernación y Reglamentos', 'sindicatura.gobernacion@salinacruz.test', false, 'reglamento,multa,infracción,gobernación'],
            ['Regiduría de Hacienda', 'regiduria.hacienda@salinacruz.test', false, 'presupuesto,cuenta pública,hacienda'],
            ['Regiduría de Obras Públicas, Urbanas e Interoceánicas', 'regiduria.obras@salinacruz.test', false, 'obra pública,interoceánico,urbano'],
            ['Regiduría de Salud', 'regiduria.salud@salinacruz.test', false, 'salud,clínica,médico,vacuna,dengue,hospital'],
            ['Regiduría de Agencias, Barrios y Colonias', 'regiduria.agencias@salinacruz.test', false, 'colonia,barrio,agencia,comité vecinal'],
            ['Regiduría de Educación, Deporte y Fomento Turístico', 'regiduria.educacion@salinacruz.test', false, 'escuela,beca,deporte,turismo,educación,cancha'],
            ['Regiduría de Ecología y Medio Ambiente', 'regiduria.ecologia@salinacruz.test', false, 'basura,ecología,contaminación,reciclaje,medio ambiente'],
            ['Regiduría de Patrimonio Inmaterial', 'regiduria.patrimonio@salinacruz.test', false, 'cultura,tradición,fiesta,danza,patrimonio'],
            ['Regiduría de Parques y Jardines', 'regiduria.parques@salinacruz.test', false, 'parque,jardín,jardin,árbol,arbol,poda,alumbrado,luminaria'],
            ['Regiduría de Equidad y Género', 'regiduria.equidad@salinacruz.test', false, 'violencia,mujer,género,igualdad'],
            ['Regiduría de Aguas Residuales y Alcantarillado', 'regiduria.aguas@salinacruz.test', false, 'agua,fuga,drenaje,alcantarilla,potable,pipa,aguas negras'],
            ['Secretaría Municipal', 'secretaria.municipal@salinacruz.test', true, 'certificación,constancia,acta,cabildo'],
            ['Tesorería Municipal', 'tesoreria@salinacruz.test', false, 'pago,predial,impuesto,adeudo,cobro,recibo'],
            ['Presidencia Honoraria del Sistema Municipal DIF', 'dif@salinacruz.test', false, 'apoyo,despensa,adulto mayor,discapacidad,familia,vivienda'],
            ['Secretaría de Gobierno', 'gobierno@salinacruz.test', false, 'conflicto,gobernación,vecinal,permiso de evento'],
            ['Secretaría de Relaciones Institucionales y Proyectos Estratégicos', 'relaciones@salinacruz.test', false, 'convenio,gestión,institución,proyecto'],
            ['Secretaría de Obras Públicas y Desarrollo Urbano', 'obras@salinacruz.test', false, 'bache,calle,pavimento,banqueta,obra,construcción,puente,licencia de construcción'],
            ['Secretaría de Desarrollo y Fomento Económico', 'fomento@salinacruz.test', false, 'empleo,comercio,negocio,emprendedor,licencia comercial'],
            ['Secretaría de Vialidad y Transporte Municipal', 'vialidad@salinacruz.test', false, 'vialidad,tránsito,transporte,taxi,semáforo,estacionamiento'],
            ['Jefatura de Oficina de Presidencia', 'jefatura.presidencia@salinacruz.test', true, null],
            ['Comisaría de Seguridad Pública Municipal', 'seguridad@salinacruz.test', false, 'seguridad,policía,patrulla,robo,accidente,evento,vigilancia'],
            ['Contraloría Municipal', 'contraloria@salinacruz.test', false, 'queja,denuncia,servidor público,corrupción'],
            ['Dirección de Recursos Humanos', 'rh@salinacruz.test', false, 'personal,sueldo,contratación,nómina'],
        ];

        foreach ($areas as [$nombre, $correo, $copia, $palabras]) {
            Area::create([
                'nombre' => $nombre,
                'correo' => $correo,
                'recibe_copia' => $copia,
                'palabras_clave' => $palabras,
            ]);
        }
    }
}