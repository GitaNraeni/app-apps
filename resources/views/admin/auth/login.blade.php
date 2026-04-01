@extends('layouts.auth')

@section('title', 'Login Admin')

@section('content')
    <div class="card shadow-sm" style="width: 400px">
        <div class="card-header text-center">
            <h5 class="card-title mb-0">Login Admin</h5>
        </div>

        <form class="card-body" method="POST" action="{{ route('admin.login') }}">
            @csrf

            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text"
                        name="username"
                        class="form-control @error('username') is-invalid @enderror"
                        placeholder="Username">
                </div>

                @error('username')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-key"></i>
                    </span>

                    <input type="password"
                        id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        name="password" placeholder="Password">

                    <span class="input-group-text" style="cursor: pointer" onclick="togglePassword()">
                        <i id="icon-password" class="bi bi-eye"></i>
                    </span>
                </div>
                
                @error('password')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            
            <div class="d-grid mb-2">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>
        </form>
    </div>
@endsection

@push('js')
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const iconPassword = document.getElementById('icon-password');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                iconPassword.classList.remove('bi-eye');
                iconPassword.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                iconPassword.classList.remove('bi-eye-slash');
                iconPassword.classList.add('bi-eye');
            }
        }
    </script>
@endpush