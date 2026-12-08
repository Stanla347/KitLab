@extends('layouts.app')

@section('title', 'Daftar Mahasiswa - KitLab')

@section('content')
<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <div class="billing-details">
            <div class="section-title">
                <h3 class="title">Daftar Akun Mahasiswa</h3>
            </div>
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="form-group">
                    <input class="input" type="text" name="name" value="{{ old('name') }}" placeholder="Nama Lengkap" autocomplete="name" required autofocus>
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <input class="input" type="email" name="email" value="{{ old('email') }}" placeholder="Alamat Email" autocomplete="username" required>
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <input class="input" type="password" name="password" placeholder="Kata Sandi (Min. 8 Karakter)" autocomplete="new-password" required>
                    @error('password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <input class="input" type="password" name="password_confirmation" placeholder="Ulangi Kata Sandi" autocomplete="new-password" required>
                </div>
                <button type="submit" class="primary-btn order-submit" style="width:100%;">Daftar Sekarang</button>
            </form>
            <p style="margin-top:15px;">Sudah punya akun? <a href="{{ route('login') }}" style="color:#D10024; font-weight:600;">Masuk</a></p>
        </div>
    </div>
</div>
@endsection
