<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ModelosController extends BaseController
{
    public function index()
    {
        helper('modelos');

        return view('modelos/index', [
            'title' => 'Modelos | Residencial Villa Verde',
            'modelos' => villaverde_modelos(),
        ]);
    }

    public function show(string $slug)
    {
        helper('modelos');

        $modelo = villaverde_modelo_por_slug($slug);
        if (!$modelo) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('modelos/detalle', [
            'title' => $modelo['nombre'] . ' | Residencial Villa Verde',
            'modelo' => $modelo,
        ]);
    }
}
