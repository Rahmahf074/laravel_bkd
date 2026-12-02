@extends('layouts.app')
@section('title', 'index')
@section('content')
<h1 class="h4 mb-3">Absensii</h1>
<form action="{{ route('users.store') }}" method="POST">
    @include('users.form', ['user' => null])
</form>
@endsection
