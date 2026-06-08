@extends('leiaute')

@section('titulo')
    Gestão de livros<br>
    <a class="btn btn-light" href="{{ route('livro.create') }}">Criar livro</a>
@endsection

@section('conteudo')

    <table class="table table-striped table-sm">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Autor</th>
            <th>ISBN</th>
            <th>Ações</th>
        </tr>

        @foreach ($livros as $livro)
            <tr>
                <td>{{ $livro->id }}</td>
                <td>{{ $livro->nome }}</td>
                <td>{{ $livro->autor }}</td>
                <td>{{ $livro->isbn }}</td>

                <td style="white-space: nowrap;">
                    <a title="Ver/editar"
                       class="btn btn-sm btn-secondary"
                       href="{{ route('livro.view', $livro->id) }}">Editar
                    </a>

                    <a title="Excluir"
                       class="btn btn-sm btn-danger btn-excluir"
                       href="{{ route('livro.destroy', $livro->id) }}">Excluir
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
            if (!confirm('Tem certeza que deseja excluir este livro?')) {
                event.preventDefault();
            }
        });
    });

});
</script>
@endsection