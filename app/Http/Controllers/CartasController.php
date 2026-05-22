<?php

namespace App\Http\Controllers;

use App\Models\Carta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CartasController extends Controller
{
    public function index()
    {
        $cartas = Carta::all();

        return view('cartas.index', compact('cartas'));
    }

    public function inserir()
    {
        return view('cartas.inserir');
    }

    public function gravar(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'required|string',
            'numero' => 'required|integer',
            'foto' => 'nullable|image'
        ]);

        if ($request->hasFile('foto')) {

            $foto = $request->file('foto')->store('cartas', 'public');

            $dados['foto'] = $foto;
        }

        Carta::create($dados);

        return redirect()->route('cartas.index');
    }

    public function editar(Carta $carta)
    {
        return view('cartas.editar', compact('carta'));
    }

    public function atualizar(Request $request, Carta $carta)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'required|string',
            'numero' => 'required|integer',
            'foto' => 'nullable|image'
        ]);

        if ($request->hasFile('foto')) {

            if ($carta->foto) {
                Storage::disk('public')->delete($carta->foto);
            }

            $foto = $request->file('foto')->store('cartas', 'public');

            $dados['foto'] = $foto;
        }

        $carta->update($dados);

        return redirect()->route('cartas.index');
    }

    public function excluir(Carta $carta)
    {
        return view('cartas.excluir', compact('carta'));
    }

    public function deletar(Carta $carta)
    {
        if ($carta->foto) {
            Storage::disk('public')->delete($carta->foto);
        }

        $carta->delete();

        return redirect()->route('cartas.index');
    }
}