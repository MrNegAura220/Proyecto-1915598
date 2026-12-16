<?php

namespace App\Controllers;

class Info extends BaseController
{
    public function index(): string
    {
        d(config('Proyecto'));
        $proyecto = config('Proyecto');
        $app      = config('App');

        $lineas   = [];
        $lineas[] = 'Alumno: ' . esc($proyecto->alumno) . ' · NRE: ' . esc($proyecto->nre);
        $lineas[] = 'Curso: ' . esc($proyecto->curso) . ' · Módulo: ' . esc($proyecto->modulo);
        $lineas[] = 'Entorno actual: ' . ENVIRONMENT;
        $lineas[] = 'Zona horaria: ' . esc($app->appTimezone) . ' · Fecha y hora: ' . date('d/m/Y H:i:s');
        $lineas[] = 'Validación: ' . lang('Validation.required', ['field' => 'nombre']);

        return implode('<br>', $lineas);
    }
}
