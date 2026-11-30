@extends('errors.layout')

@section('code', '419')
@section('title', 'A página expirou')
@section('message', 'Por segurança, o formulário vence depois de um tempo parado. Volte, atualize a página e envie de novo.')
@section('secondary')<a class="secondary" href="javascript:history.back()">Voltar</a>@endsection
