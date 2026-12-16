<?php

namespace App\Controllers;

/**
 * Controlador provisional para probar las rutas (UT5 · P01).
 */
class Laboratorio extends BaseController
{
    public function index(): string
    {
        return 'Laboratorio::index()';
    }

    public function nuevo(): string
    {
        return 'Laboratorio::nuevo()';
    }

    public function guardar(): string
    {
        $titulo = (string) $this->request->getPost('titulo');
        return 'Laboratorio::guardar() · titulo = ' . esc($titulo);
    }

    public function ficha(string $id): string
    {
        return 'Laboratorio::ficha(' . esc($id) . ')';
    }

    public function autor(string $slug): string
    {
        return 'Laboratorio::autor(' . esc($slug) . ')';
    }

    public function idioma(string $codigo): string
    {
        return 'Laboratorio::idioma(' . esc($codigo) . ')';
    }

    public function obra(string $autor, string $numero): string
    {
        return 'Laboratorio::obra(' . esc($autor) . ', ' . esc($numero) . ')';
    }

    public function documento(string ...$partes): string
    {
        return 'Laboratorio::documento(' . esc(implode('/', $partes)) . ')';
    }

    public function contacto(): string
    {
        return 'Laboratorio::contacto() · Método: ' . esc(strtoupper($this->request->getMethod()));
    }

    public function enlaces(): string
    {
        $links = [
            '<a href="' . url_to('lab.index') . '">Listado (' . url_to('lab.index') . ')</a>',
            '<a href="' . url_to('lab.nuevo') . '">Nuevo (' . url_to('lab.nuevo') . ')</a>',
            '<a href="' . url_to('lab.ficha', 7) . '">Ficha 7 (' . url_to('lab.ficha', 7) . ')</a>',
        ];

        return implode('<br>', $links);
    }
}
