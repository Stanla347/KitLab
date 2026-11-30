@extends('layouts.app')

@section('title', 'Masuk - KitLab')

@section('content')
<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <div class="billing-details">
            <div class="section-title">
                <h3 class="title">Masuk ke KitLab</h3>
            </div>
            <form action="/login" method="POST">
                @csrf
                <div class="form-group">
                    <input class="input" type="email" name="email" placeholder="Alamat Email" required>
                </div>
                <div class="form-group">
                    <input class="input" type="password" name="password" placeholder="Kata Sandi" required>
                </div>
                <button type="submit" class="primary-btn order-submit" style="width:100%;">Masuk Sekarang</button>
            </form>
            <p style="margin-top:15px;">Belum punya akun? <a href="/register" style="color:#D10024; font-weight:600;">Daftar sebagai Mahasiswa</a></p>
        </div>
    </div>
</div>
@endsection