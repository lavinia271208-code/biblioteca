@extends('leiaute')

@section('titulo')
    Visualizar telefone<br>
    <a class="btn btn-dark" href="{{ route('telefone.index') }}">Voltar</a>
@endsection

@section('conteudo')

<form action="{{ route('telefone.update', ['id' => $telefone->id]) }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="aluno_id" class="form-label">Aluno</label>

        <select class="form-control"
                id="aluno_id"
                name="aluno_id"
                required>

            @foreach($alunos as $aluno)
                <option value="{{ $aluno->id }}"
                    {{ $telefone->aluno_id == $aluno->id ? 'selected' : '' }}>
                    {{ $aluno->nome }}
                </option>
            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label for="descricao" class="form-label">Descrição</label>
        <input type="text"
               class="form-control"
               id="descricao"
               name="descricao"
               value="{{ old('descricao', $telefone->descricao) }}">
    </div>

    <div class="mb-3">
        <label for="numero" class="form-label">Número</label>
        <input type="text"
               class="form-control"
               id="numero"
               name="numero"
               value="{{ old('numero', $telefone->numero) }}"
               required>
    </div>

    <button type="submit" class="btn btn-primary">Atualizar telefone</button>

</form>

@endsection