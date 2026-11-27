<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('solicitudes:revisar-plazos')->dailyAt('08:00');