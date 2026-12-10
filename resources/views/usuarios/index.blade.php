@extends('layouts.app')

@section('titulo', 'Usuários')

@section('acoes')
    <a href="{{ route('usuarios.create') }}" class="btn btn-primario">Novo usuário</a>
@endsection

@section('conteudo')
<div class="tabela-box">
    <table class="tabela">
        <thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Situação</th><th></th></tr></thead>
        <tbody>
            @foreach ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ $usuario->role->label() }}</td>
                    <td>{{ $usuario->active ? 'Ativo' : 'Desativado' }}</td>
                    <td class="text-right"><a class="link" href="{{ route('usuarios.edit', $usuario) }}">Editar</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $usuarios->links() }}
@endsection
