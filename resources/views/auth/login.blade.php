@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card shadow-sm border-0" style="border-radius:16px;background:#fffaf3;">
                <div class="card-body">

                    <h4 class="mb-4 text-center" style="color:#7a5c3a;">
                        Login
                    </h4>

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('login.proses') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <input class="form-control"
                                   name="username"
                                   placeholder="Username"
                                   required>
                        </div>

                        <div class="mb-4">
                            <input type="password"
                                   class="form-control"
                                   name="password"
                                   placeholder="Password"
                                   required>
                        </div>

                        <button class="btn w-100"
                                style="background:#a0896f;color:white;">
                            Login
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
