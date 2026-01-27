@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
<div class="col-md-4">

<h4 class="mb-3">Login</h4>

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('login.proses') }}" method="POST">
@csrf

<div class="mb-2">
    <input class="form-control" name="username" placeholder="Username">
</div>

<div class="mb-2">
    <input type="password" class="form-control" name="password" placeholder="Password">
</div>

<button class="btn btn-primary w-100">Login</button>

</form>
</div>
</div>
@endsection
