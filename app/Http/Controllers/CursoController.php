<?php
// app/Http/Controllers/CursoController.php

namespace App\Http\Controllers;

use App\Models\Curso;

class CursoController extends Controller
{
    public function index()
    {
        $cursos = Curso::all();
        return $cursos->isEmpty()
            ? "No hay cursos. Crea uno así: /crear/algebra/lineal"
            : response()->json($cursos, 200, [], JSON_PRETTY_PRINT);
    }

    public function crear($nombre, $descripcion)
    {
        $curso = Curso::create([
            'nombre'      => ucfirst($nombre),
            'descripcion' => ucfirst(str_replace('-', ' ', $descripcion))
        ]);

        return "Creado → ID: {$curso->id} | {$curso->nombre} - {$curso->descripcion}";
    }

 
    public function ver($id)
    {
        $curso = Curso::find($id);
        return $curso ? $curso : "Curso $id no existe";
    }

    public function actualizar($id, $nombre = null, $descripcion = null)
    {
        $curso = Curso::find($id);
        if (!$curso) return "Curso $id no existe";

        if ($nombre)       $curso->nombre      = ucfirst($nombre);
        if ($descripcion)  $curso->descripcion = ucfirst(str_replace('-', ' ', $descripcion));

        $curso->save();
        return "Actualizado → {$curso->nombre} - {$curso->descripcion}";
    }
    public function eliminar($id)
    {
        $curso = Curso::find($id);
        if (!$curso) return "Curso $id no existe";

        $curso->delete();
        return "Curso $id eliminado para siempre";
    }
}