@extends('installer.layout')
@section('title', 'Kurulum Tamamlandı')
@section('content')
    <h1>Kurulum Başarıyla Tamamlandı!</h1>
    <p class="sub">{{ $summary['app_name'] }} artık kullanıma hazır.</p>

    <div class="alert alert-success">
        Yönetici E-posta: <strong>{{ $summary['admin_email'] }}</strong><br>
        Mevcut uygulamalar, yasal sözleşmeler (Gizlilik, Kullanım Koşulları, KVKK) ve SEO ayarları otomatik yüklendi.
    </div>

    <div class="actions">
        <a href="{{ url('/') }}" class="btn btn-secondary">Siteyi Görüntüle</a>
        <a href="{{ url('/admin') }}" class="btn btn-primary">Admin Paneline Git →</a>
    </div>
@endsection
