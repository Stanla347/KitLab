@extends('layouts.app')

@section('title', 'Daftar Mahasiswa - KitLab')

@section('content')
<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <div class="billing-details">
            <div class="section-title">
                <h3 class="title">Daftar Akun Mahasiswa</h3>
            </div>
            <form action="/register" method="POST">
                @csrf
                <div class="form-group">
                    <input class="input" type="text" name="name" placeholder="Nama Lengkap" required>
                </div>
                <div class="form-group">
                    <input class="input" type="email" name="email" placeholder="Alamat Email" required>
                </div>
                <div class="form-group">
                    <input class="input" type="password" name="password" placeholder="Kata Sandi (Min. 6 Karakter)" required>
                </div>
                <div class="form-group">
                    <input class="input" type="password" name="password_confirmation" placeholder="Ulangi Kata Sandi" required>
                </div>
                <button type="submit" class="primary-btn order-submit" style="width:100%;">Daftar Sekarang</button>
            </form>
        </div>
    </div>
</div>
@endsection