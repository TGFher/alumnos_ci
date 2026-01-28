<?php

namespace App\Controllers;

use App\Models\AlumnoModel;

class Alumnos extends BaseController
{
    // Muestra la tabla
    public function index()
    {
        $model = new AlumnoModel();
        $data['alumnos'] = $model->findAll();

        return view('alumnos/index', $data);
    }

    // Muestra el formulario
    public function create()
    {
        return view('alumnos/create');
    }

    // Guarda el alumno (POST)
    public function store()
    {
        $nombre   = trim($this->request->getPost('nombre'));
        $apellido = trim($this->request->getPost('apellido'));
        $telefono = trim($this->request->getPost('telefono'));

        if ($nombre === '' || $apellido === '' || $telefono === '') {
            return redirect()->back()->with('error', 'Nombre, apellido y teléfono son obligatorios.');
        }

        $model = new AlumnoModel();
        $model->insert([
            'nombre'   => $nombre,
            'apellido' => $apellido,
            'telefono' => $telefono,
        ]);

        return redirect()->to('/alumnos');
    }
}
