<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TelefoneController extends Controller
{
    public function index()
    {
        return view('telefone.lista', [
            'telefones' => Telefone::all()
        ]);
    }

    public function create()
    {
        return view('telefone.cria', [
            'alunos' => Aluno::all()
        ]);
    }

    public function store(Request $request)
    {
        $telefone = new Telefone();

        $telefone->aluno_id = $request->aluno_id;
        $telefone->descricao = $request->descricao;
        $telefone->numero = $request->numero;
        $telefone->save();
        return redirect()->route('telefone.index');
    }

    public function view($id)
    {
        return view('telefone.visualizar', [
            'telefone' => Telefone::find($id),
            'alunos' => Aluno::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $telefone = Telefone::find($id);

        $telefone->aluno_id = $request->aluno_id;
        $telefone->descricao = $request->descricao;
        $telefone->numero = $request->numero;
        $telefone->save();
        return redirect()->route('telefone.index');
    }

    public function destroy($id)
    {
        Telefone::find($id)->delete();

        return redirect()->route('telefone.index');
    }
}
