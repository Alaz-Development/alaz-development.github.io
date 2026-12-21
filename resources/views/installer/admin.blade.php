@extends('installer.layout')
@section('title', 'Yönetici Hesabı')
@section('content')
    <h1>Yönetici Hesabı Oluştur</h1>
    <p class="sub">Admin paneline giriş için kendi yönetici bilgilerinizi belirleyin. Sistemde varsayılan veya sabit bir admin şifresi bulunmaz.</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('installer.finish') }}" autocomplete="off">
        @csrf
        <div class="field">
            <label for="admin_name">Yönetici Ad Soyad *</label>
            <input id="admin_name" name="admin_name" type="text" value="{{ old('admin_name') }}" placeholder="Adınız Soyadınız" required>
        </div>
        <div class="field">
            <label for="admin_email">Yönetici E-posta Adresi *</label>
            <input id="admin_email" name="admin_email" type="email" value="{{ old('admin_email') }}" placeholder="yonetici@alanadiniz.com" required>
        </div>
        <div class="row">
            <div class="field">
                <label for="admin_password">Şifre (en az 8 karakter) *</label>
                <input id="admin_password" name="admin_password" type="password" placeholder="Güçlü bir şifre girin" required>
            </div>
            <div class="field">
                <label for="admin_password_confirmation">Şifre Tekrar *</label>
                <input id="admin_password_confirmation" name="admin_password_confirmation" type="password" placeholder="Şifreyi tekrar girin" required>
            </div>
        </div>
        <div class="actions">
            <a href="{{ route('installer.database') }}" class="btn btn-secondary">← Geri</a>
            <button type="submit" class="btn btn-primary">Kurulumu Tamamla</button>
        </div>
    </form>
@endsection
