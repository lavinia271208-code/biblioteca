<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LivroController extends Controller
{
    public function index()
    {
        return view('livro.lista', [
            'livros' => Livro::all()
        ]);
    }

    public function create()
    {
        return view('livro.cria');
    }

    public function store(Request $request)
    {
        $livro = new Livro();
        $livro->nome = $request->nome;
        $livro->autor = $request->autor;
        $livro->isbn = $request->isbn;
        $livro->save();
        return redirect()->route('livro.index');
    }

    public function view($id)
    {
        return view('livro.visualizar', [
            'livro' => Livro::find($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $livro = Livro::find($id);

        $livro->nome = $request->nome;
        $livro->autor = $request->autor;
        $livro->isbn = $request->isbn;
        $livro->save();
        return redirect()->route('livro.index');
    }

    public function destroy($id)
    {
        Livro::find($id)->delete();

        return redirect()->route('livro.index');
    }
}
