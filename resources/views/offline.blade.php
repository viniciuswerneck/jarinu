@extends('errors.layout')

@section('eyebrow', 'Sem conexão')
@section('title', 'Você está sem internet')
@section('message', 'Esta página ainda não foi guardada no seu aparelho. As páginas que você já abriu continuam disponíveis; quando a conexão voltar, é só tentar de novo.')
@section('secondary')<a class="secondary" href="javascript:location.reload()">Tentar de novo</a>@endsection
