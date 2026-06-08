<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmprestimoController extends Controller
{
    public function index()
    {
        return view('emprestimo.lista', [
            'emprestimos' => Emprestimo::all()
        ]);
    }

    public function create()
    {
        return view('emprestimo.cria', [
            'alunos' => Aluno::all(),
            'livros' => Livro::all()
        ]);
    }

    public function store(Request $request)
    {
        $emprestimo = new Emprestimo();

        $emprestimo->aluno_id = $request->aluno_id;
        $emprestimo->livro_id = $request->livro_id;
        $emprestimo->datahora = $request->datahora;
        $emprestimo->datahora_devolucao = $request->datahora_devolucao;
        $emprestimo->save();
        return redirect()->route('emprestimo.index');
    }

    public function view($id)
    {
        return view('emprestimo.visualizar', [
            'emprestimo' => Emprestimo::find($id),
            'alunos' => Aluno::all(),
            'livros' => Livro::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $emprestimo = Emprestimo::find($id);

        $emprestimo->aluno_id = $request->aluno_id;
        $emprestimo->livro_id = $request->livro_id;
        $emprestimo->datahora = $request->datahora;
        $emprestimo->datahora_devolucao = $request->datahora_devolucao;
        $emprestimo->save();
        return redirect()->route('emprestimo.index');
    }

    public function destroy($id)
    {
        Emprestimo::find($id)->delete();

        return redirect()->route('emprestimo.index');
    }
}
