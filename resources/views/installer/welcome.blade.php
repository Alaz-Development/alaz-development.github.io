@extends('installer.layout')
@section('title', 'Sistem Kontrolü')
@section('content')
    <h1>Sunucu Gereksinimleri</h1>
    <p class="sub">SSH gerekmeden kurulum için sunucu ortamı kontrol ediliyor.</p>

    <div class="check-item">
        <span>PHP Sürümü (Gerekli: {{ $requirements['php']['required'] }})</span>
        <span class="{{ $requirements['php']['passed'] ? 'ok' : 'fail' }}">{{ $requirements['php']['current'] }}</span>
    </div>

    @foreach ($requirements['extensions'] as $ext)
        <div class="check-item">
            <span>PHP {{ $ext['name'] }}</span>
            <span class="{{ $ext['passed'] ? 'ok' : 'fail' }}">{{ $ext['passed'] ? '✓ Aktif' : '✕ Eksik' }}</span>
        </div>
    @endforeach

    @foreach ($requirements['permissions'] as $perm)
        <div class="check-item">
            <span>{{ $perm['path'] }}</span>
            <span class="{{ $perm['passed'] ? 'ok' : 'fail' }}">{{ $perm['passed'] ? '✓ Yazılabilir' : '✕ Yazma İzni Yok' }}</span>
        </div>
    @endforeach

    <div class="actions">
        <span></span>
        <a href="{{ route('installer.database') }}" class="btn btn-primary">Veritabanı Ayarlarına Geç →</a>
    </div>
@endsection
