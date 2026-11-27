@php($textos = ['verde' => 'En tiempo', 'amarillo' => 'Por vencer', 'rojo' => 'Vencida', 'atendida' => 'Atendida'])
<span class="sem {{ $s->semaforo }}">{{ $textos[$s->semaforo] }}</span>