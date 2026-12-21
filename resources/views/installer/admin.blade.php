@extends('installer.layout')
@section('title', 'Yönetici Hesabı')
@section('content')
    <h1>Yönetici Hesabı Oluştur</h1>
    <p class="sub">Kurulum tamamlandığında tablolar oluşturulacak ve tüm mevcut uygulama/sözleşme içerikleri otomatik yüklenecektir.</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('installer.finish') }}">
        @csrf
        <div class="field">
            <label>Yönetici Ad Soyad</label>
            <input name="admin_name" value="{{ old('admin_name', 'Alaz Admin') }}" required>
        </div>
        <div class="field">
            <label>Yönetici E-posta</label>
            <input name="admin_email" type="email" value="{{ old('admin_email', 'info@alazdevelopment.com') }}" required>
        </div>
        <div class="row">
            <div class="field">
                <label>Şifre (en az 8 karakter)</label>
                <input name="admin_password" type="password" required>
            </div>
            <div class="field">
                <label>Şifre Tekrar</label>
                <input name="admin_password_confirmation" type="password" required>
            </div>
        </div>
        <div class="actions">
            <a href="{{ route('installer.database') }}" class="btn btn-secondary">← Geri</a>
            <button type="submit" class="btn btn-primary">Kurulumu Tamamla</button>
        </div>
    </form>
@endsection
