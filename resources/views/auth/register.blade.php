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
            box-shadow: 0 0 0 0.25rem rgba(255, 105, 180, 0.1);
            outline: none;
        }

        .btn-register {
            background: linear-gradient(45deg, #ff69b4, #ff1493);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
            color: white;
            width: 100%;
            transition: 0.3s;
        }

        .btn-register:hover {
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

        .register-container {
            min-height: 85vh;
            display: flex;
            align-items: center;
        }

        .input-group-text {
            background-color: #f8f9fa;
            border: 2px solid #fce4ec;
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: #ff69b4;
        }

        .form-control-pink.with-icon {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }
    </style>

    <div class="container register-container py-5">
        <div class="row justify-content-center w-100">
            <div class="col-md-6 col-lg-5">
                <div class="card auth-card">
                    <div class="auth-header">
                        <i class="fa-solid fa-user-plus fa-3x mb-3"></i>
                        <h4>{{ __('DAFTAR AKUN') }}</h4>
                        <p class="small mb-0 opacity-75">Bergabunglah dengan komunitas kami</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="name"
                                    class="form-label small fw-bold text-muted">{{ __('Nama Lengkap') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                    <input id="name" type="text"
                                        class="form-control form-control-pink with-icon @error('name') is-invalid @enderror"
                                        name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                        placeholder="Masukkan nama lengkap">
                                </div>
                                @error('name')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email"
                                    class="form-label small fw-bold text-muted">{{ __('Alamat Email') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                                    <input id="email" type="email"
                                        class="form-control form-control-pink with-icon @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email') }}" required autocomplete="email"
                                        placeholder="email@contoh.com">
                                </div>
                                @error('email')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password"
                                    class="form-label small fw-bold text-muted">{{ __('Kata Sandi') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                    <input id="password" type="password"
                                        class="form-control form-control-pink with-icon @error('password') is-invalid @enderror"
                                        name="password" required autocomplete="new-password" placeholder="Min. 8 karakter">
                                </div>
                                @error('password')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password-confirm"
                                    class="form-label small fw-bold text-muted">{{ __('Konfirmasi Kata Sandi') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-shield-check"></i></span>
                                    <input id="password-confirm" type="password"
                                        class="form-control form-control-pink with-icon" name="password_confirmation"
                                        required autocomplete="new-password" placeholder="Ulangi kata sandi">
                                </div>
                            </div>

                            <div class="mb-0">
                                <button type="submit" class="btn btn-register shadow-sm">
                                    {{ __('DAFTAR SEKARANG') }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card-footer bg-white border-0 text-center pb-4">
                        <p class="small text-muted">Sudah punya akun?
                            <a href="{{ route('login') }}" class="text-pink-link">Masuk di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
