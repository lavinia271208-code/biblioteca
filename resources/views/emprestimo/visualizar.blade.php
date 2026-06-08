@extends('leiaute')

@section('titulo')
    Visualizar empréstimo<br>
    <a class="btn btn-dark" href="{{ route('emprestimo.index') }}">Voltar</a>
@endsection

@section('conteudo')

<form action="{{ route('emprestimo.update', ['id' => $emprestimo->id]) }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="aluno_id" class="form-label">Aluno</label>

        <select class="form-control" id="aluno_id" name="aluno_id" required>
            @foreach($alunos as $aluno)
                <option value="{{ $aluno->id }}"
                    {{ $emprestimo->aluno_id == $aluno->id ? 'selected' : '' }}>
                    {{ $aluno->nome }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="livro_id" class="form-label">Livro</label>

        <select class="form-control" id="livro_id" name="livro_id" required>
            @foreach($livros as $livro)
                <option value="{{ $livro->id }}"
                    {{ $emprestimo->livro_id == $livro->id ? 'selected' : '' }}>
                    {{ $livro->nome }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="datahora" class="form-label">Data/Hora do Empréstimo</label>

        <input type="datetime-local"
               class="form-control"
               id="datahora"
               name="datahora"
               value="{{ date('Y-m-d\TH:i', strtotime($emprestimo->datahora)) }}"
               required>
    </div>

    <div class="mb-3">
        <label for="datahora_devolucao" class="form-label">Data/Hora da Devolução</label>

        <input type="datetime-local"
               class="form-control"
               id="datahora_devolucao"
               name="datahora_devolucao"
               value="{{ $emprestimo->datahora_devolucao ? date('Y-m-d\TH:i', strtotime($emprestimo->datahora_devolucao)) : '' }}">
    </div>

    <button type="submit" class="btn btn-primary">Atualizar empréstimo</button>

</form>

@endsection