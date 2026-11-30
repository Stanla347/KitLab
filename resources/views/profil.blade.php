@extends('layouts.app')

@section('title', 'Profil Akun Saya - KitLab')

@section('content')
<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <div class="billing-details">
            <div class="section-title">
                <h3 class="title">Pengaturan Profil Akun</h3>
                <p class="text-muted">Perbarui informasi identitas atau kata sandi akun Anda.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin-bottom: 0; padding-left: 18px;">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/profil" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Peran Akun (Role)</label>
                    <input class="input" type="text" value="{{ strtoupper($user->role) }}" disabled style="background: #f5f5f5; color: #777;">
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input class="input" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group">
                    <label>Alamat Email</label>
                    <input class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>

                <hr>
                <p class="text-muted small"><strong>Ubah Kata Sandi</strong> (Kosongkan jika tidak ingin mengganti kata sandi)</p>

                <div class="form-group">
                    <label>Kata Sandi Baru (Min. 6 Karakter)</label>
                    <input class="input" type="password" name="password" placeholder="Masukkan kata sandi baru">
                </div>

                <div class="form-group">
                    <label>Konfirmasi Kata Sandi Baru</label>
                    <input class="input" type="password" name="password_confirmation" placeholder="Ulangi kata sandi baru">
                </div>

                <button type="submit" class="primary-btn" style="width: 100%;">
                    <i class="fa fa-save"></i> Simpan Perubahan Profil
                </button>
            </form>
        </div>
    </div>
</div>
@endsection