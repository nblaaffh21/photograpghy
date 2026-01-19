@extends('layouts.app')

@section('content')
    <style>
        .auth-card {
            border: none;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(255, 105, 180, 0.15);
            overflow: hidden;
        }

        .auth-header {
            background: linear-gradient(45deg, #ff69b4, #ff1493);
            color: white;
            text-align: center;
            padding: 30px;
            border: none;
        }

        .auth-header h4 {
            font-weight: 800;
            margin-bottom: 0;
            letter-spacing: 1px;
        }

        .form-control-pink {
            border-radius: 12px;
            padding: 12px 15px;
            border: 2px solid #fce4ec;
            transition: 0.3s;
        }

        .form-control-pink:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 0 0.25 margin-top: rgba(255, 105, 180, 0.1);
            outline: none;
        }

        .btn-login {
            background: linear-gradient(45deg, #ff69b4, #ff1493);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
            color: white;
            width: 100%;
            transition: 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 20, 147, 0.4);
            color: white;
        }

        .text-pink-link {
            color: #ff1493;
            text-decoration: none;
            font-weight: 600;
        }

        .text-pink-link:hover {
            color: #d81b60;
            text-decoration: underline;
        }

        .login-container {
            min-height: 80vh;
            display: flex;
            align-items: center;
        }
    </style>

    <div class="container login-container">
        <div class="row justify-content-center w-100">
            <div class="col-md-5">
                <div class="card auth-card">
                    <div class="auth-header">
                        <i class="fa-solid fa-circle-user fa-3x mb-3"></i>
                        <h4>{{ __('SELAMAT DATANG') }}</h4>
                        <p class="small mb-0 opacity-75">Silakan masuk ke akun Anda</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-4">
                                <label for="email"
                                    class="form-label small fw-bold text-muted">{{ __('Alamat Email') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i
                                            class="fa-solid fa-envelope text-pink"></i></span>
                                    <input id="email" type="email"
                                        class="form-control form-control-pink @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                                        placeholder="nama@email.com">
                                </div>
                                @error('email')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password"
                                    class="form-label small fw-bold text-muted">{{ __('Kata Sandi') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i
                                            class="fa-solid fa-lock text-pink"></i></span>
                                    <input id="password" type="password"
                                        class="form-control form-control-pink @error('password') is-invalid @enderror"
                                        name="password" required autocomplete="current-password" placeholder="••••••••">
                                </div>
                                @error('password')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="row mb-4">
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                            {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label small text-muted" for="remember">
                                            {{ __('Ingat Saya') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="col-6 text-end">
                                    @if (Route::has('password.request'))
                                        <a class="small text-pink-link" href="{{ route('password.request') }}">
                                            {{ __('Lupa Sandi?') }}
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="mb-0">
                                <button type="submit" class="btn btn-login shadow-sm">
                                    {{ __('MASUK SEKARANG') }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card-footer bg-white border-0 text-center pb-4">
                        <p class="small text-muted">Belum punya akun?
                            <a href="{{ route('register') }}" class="text-pink-link">Daftar di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
