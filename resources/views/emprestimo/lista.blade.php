@extends('leiaute')

@section('titulo')
    Gestão de empréstimos<br>
    <a class="btn btn-light" href="{{ route('emprestimo.create') }}">Criar empréstimo</a>
@endsection

@section('conteudo')

<table class="table table-striped table-sm">
    <tr>
        <th>ID</th>
        <th>Aluno</th>
        <th>Livro</th>
        <th>Data Empréstimo</th>
        <th>Data Devolução</th>
        <th>Ações</th>
    </tr>

    @foreach ($emprestimos as $emprestimo)
        <tr>
            <td>{{ $emprestimo->id }}</td>
            <td>{{ $emprestimo->aluno->nome }}</td>
            <td>{{ $emprestimo->livro->nome }}</td>
            <td>{{ $emprestimo->datahora }}</td>
            <td>{{ $emprestimo->datahora_devolucao }}</td>

            <td style="white-space: nowrap;">
                <a title="Ver/editar"
                   class="btn btn-sm btn-secondary"
                   href="{{ route('emprestimo.view', $emprestimo->id) }}">Editar
                </a>

                <a title="Excluir"
                   class="btn btn-sm btn-danger btn-excluir"
                   href="{{ route('emprestimo.destroy', $emprestimo->id) }}">Excluir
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
            if (!confirm('Tem certeza que deseja excluir este empréstimo?')) {
                event.preventDefault();
            }
        });
    });

});
</script>
@endsection