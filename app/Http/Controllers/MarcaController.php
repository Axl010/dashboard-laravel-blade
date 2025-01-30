<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreMarcaRequest;
use App\Http\Requests\UpdateMarcaRequest;
use App\Models\Marca;
use App\Models\Caracteristica;

class MarcaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $marcas = Marca::with('caracteristica')->latest()->get();
        return view('marcas.index',['marcas' => $marcas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('marcas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMarcaRequest $request)
    {
        try {
            DB::beginTransaction();
            $caracteristica = Caracteristica::create($request->validated());
            $caracteristica->marca()->create([
                'caracteristica_id' => $caracteristica->id
            ]);
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
        }

        return redirect()->route('marcas.index')->with('success','Marca Agregada');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Marca $marca)
    {
        return view('marcas.edit',['marca' => $marca]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMarcaRequest $request, Marca $marca)
    {
        Caracteristica::where('id',$marca->caracteristica->id)
        ->update($request->validated());

        return redirect()->route('marcas.index')->with('success','Marca Editada');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mensaje = "";
        $marca = Marca::find($id);

        if($marca->caracteristica->estado == 'activo') {
            Caracteristica::where('id',$marca->caracteristica->id)
            ->update([
                'estado' => 'inactivo'
            ]);
            $mensaje = "Marca Eliminada";
        } else {
            Caracteristica::where('id',$marca->caracteristica->id)
            ->update([
                'estado' => 'activo'
            ]);
            $mensaje = "Marca Restaurada";
        }
        return redirect()->route('marcas.index')->with('success',$mensaje);
    }
}
