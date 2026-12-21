@extends('installer.layout')
@section('title', 'Veritabanı Ayarları')
@section('content')
    <h1>Site &amp; Veritabanı Ayarları</h1>
    <p class="sub">MySQL veya SQLite bağlantı bilgilerinizi girin.</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('installer.database.save') }}">
        @csrf
        <div class="row">
            <div class="field">
                <label>Site Adı</label>
                <input name="app_name" value="{{ old('app_name', $defaults['app_name']) }}" required>
            </div>
            <div class="field">
                <label>Site URL</label>
                <input name="app_url" type="url" value="{{ old('app_url', $defaults['app_url']) }}" required>
            </div>
        </div>
        <div class="row">
            <div class="field">
                <label>Veritabanı Sürücüsü</label>
                <select name="db_connection">
                    <option value="mysql" @selected(old('db_connection', $defaults['db_connection']) === 'mysql')>MySQL / MariaDB</option>
                    <option value="sqlite" @selected(old('db_connection', $defaults['db_connection']) === 'sqlite')>SQLite</option>
                </select>
            </div>
            <div class="field">
                <label>Veritabanı Adı (SQLite için database.sqlite)</label>
                <input name="db_database" value="{{ old('db_database', $defaults['db_database']) }}" required>
            </div>
        </div>
        <div class="row">
            <div class="field">
                <label>MySQL Host</label>
                <input name="db_host" value="{{ old('db_host', $defaults['db_host']) }}">
            </div>
            <div class="field">
                <label>MySQL Port</label>
                <input name="db_port" type="number" value="{{ old('db_port', $defaults['db_port']) }}">
            </div>
        </div>
        <div class="row">
            <div class="field">
                <label>MySQL Kullanıcı Adı</label>
                <input name="db_username" value="{{ old('db_username', $defaults['db_username']) }}">
            </div>
            <div class="field">
                <label>MySQL Şifre</label>
                <input name="db_password" type="password">
            </div>
        </div>
        <div class="field">
            <label>GitHub Token (Private repo için opsiyonel)</label>
            <input name="github_token" type="password" placeholder="ghp_... (Public repo ise boş bırakın)">
        </div>

        <div class="actions">
            <a href="{{ route('installer.welcome') }}" class="btn btn-secondary">← Geri</a>
            <button type="submit" class="btn btn-primary">Kaydet ve Devam Et →</button>
        </div>
    </form>
@endsection
