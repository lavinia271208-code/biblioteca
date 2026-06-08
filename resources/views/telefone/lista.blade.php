@extends('leiaute')

@section('titulo')
    Gestão de telefones<br>
    <a class="btn btn-light" href="{{ route('telefone.create') }}">Criar telefone</a>
@endsection

@section('conteudo')

    <table class="table table-striped table-sm">
        <tr>
            <th>ID</th>
            <th>Aluno</th>
            <th>Descrição</th>
            <th>Número</th>
            <th>Ações</th>
        </tr>

        @foreach ($telefones as $telefone)
            <tr>
                <td>{{ $telefone->id }}</td>
                <td>{{ $telefone->aluno->nome }}</td>
                <td>{{ $telefone->descricao }}</td>
                <td>{{ $telefone->numero }}</td>

                <td style="white-space: nowrap;">
                    <a title="Ver/editar"
                       class="btn btn-sm btn-secondary"
                       href="{{ route('telefone.view', $telefone->id) }}">Editar
                    </a>

                    <a title="Excluir"
                       class="btn btn-sm btn-danger btn-excluir"
                       href="{{ route('telefone.destroy', $telefone->id) }}">Excluir
                    </a>
                </td>
            </tr>
        @endforeach

    </table>

@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {

    var botoesExcluir = document.querySelectorAll('.btn-excluir');

    botoesExcluir.forEach(function (botao) {
        botao.addEventListener('click', function (event) {
            if (!confirm('Tem certeza que deseja excluir este telefone?')) {
                event.preventDefault();
            }
        });
    });

});
</script>
@endsection