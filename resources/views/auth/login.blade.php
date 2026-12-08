@extends('layouts.app')

@section('title', 'Masuk - KitLab')

@section('content')
<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <div class="billing-details">
            <div class="section-title">
                <h3 class="title">Masuk ke KitLab</h3>
            </div>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <input class="input" type="email" name="email" value="{{ old('email') }}" placeholder="Alamat Email" autocomplete="username" required autofocus>
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <input class="input" type="password" name="password" placeholder="Kata Sandi" autocomplete="current-password" required>
                    @error('password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        Ingat saya
                    </label>
                </div>
                <button type="submit" class="primary-btn order-submit" style="width:100%;">Masuk Sekarang</button>
            </form>
            <p style="margin-top:15px;">Belum punya akun? <a href="{{ route('register') }}" style="color:#D10024; font-weight:600;">Daftar sebagai Mahasiswa</a></p>
        </div>
    </div>
</div>
@endsection
