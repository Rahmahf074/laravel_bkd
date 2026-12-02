@extends('app')
@section('content')
<h1 class="h4 mb-3">Absensi</h1>
<form action="{{ route('user.store') }}" method="POST">
    @include('users.form', ['user' => null])
</form>
@endsection
