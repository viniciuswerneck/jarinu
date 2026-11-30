@extends('errors.layout')

@section('code', '403')
@section('title', 'Acesso negado')
@section('message', 'Você não tem permissão para ver esta página. Se acha que deveria ter, entre com a conta certa ou fale com a gente.')
@section('secondary')<a class="secondary" href="/contato">Fale com a gente</a>@endsection
