<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yeni Talep</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background:#f5f6f7; padding:24px; color:#1f2a30;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:12px; padding:24px; border:1px solid #e2e6e8;">
        <h2 style="margin-top:0; color:#ff6b00;">Yeni {{ $contactMessage->type->getLabel() }}</h2>
        <table style="width:100%; border-collapse:collapse; font-size:14px;">
            <tr><td style="padding:6px 0; color:#5a6870;">Ad Soyad:</td><td style="padding:6px 0;"><strong>{{ $contactMessage->name }}</strong></td></tr>
            <tr><td style="padding:6px 0; color:#5a6870;">E-posta:</td><td style="padding:6px 0;">{{ $contactMessage->email }}</td></tr>
            @if($contactMessage->phone)
                <tr><td style="padding:6px 0; color:#5a6870;">Telefon:</td><td style="padding:6px 0;">{{ $contactMessage->phone }}</td></tr>
            @endif
            @if($contactMessage->company_name)
                <tr><td style="padding:6px 0; color:#5a6870;">Kurum / İşletme:</td><td style="padding:6px 0;">{{ $contactMessage->company_name }}</td></tr>
            @endif
            @if($contactMessage->package_name)
                <tr><td style="padding:6px 0; color:#5a6870;">Paket:</td><td style="padding:6px 0;"><strong>{{ $contactMessage->package_name }}</strong></td></tr>
            @endif
            @if($contactMessage->profession)
                <tr><td style="padding:6px 0; color:#5a6870;">Uzmanlık / Sektör:</td><td style="padding:6px 0;">{{ $contactMessage->profession }}</td></tr>
            @endif
            @if($contactMessage->team_size)
                <tr><td style="padding:6px 0; color:#5a6870;">Ekip / Uzman Sayısı:</td><td style="padding:6px 0;">{{ $contactMessage->team_size }}</td></tr>
            @endif
            @if($contactMessage->preferred_contact)
                <tr><td style="padding:6px 0; color:#5a6870;">İletişim Tercihi:</td><td style="padding:6px 0;">{{ $contactMessage->preferred_contact }}</td></tr>
            @endif
            @if($contactMessage->timeline)
                <tr><td style="padding:6px 0; color:#5a6870;">Zamanlama:</td><td style="padding:6px 0;">{{ $contactMessage->timeline }}</td></tr>
            @endif
            @if($contactMessage->referral_code)
                <tr><td style="padding:6px 0; color:#5a6870;">Referans Kodu:</td><td style="padding:6px 0;"><strong>{{ $contactMessage->referral_code }}</strong></td></tr>
            @endif
        </table>
        <hr style="border:none; border-top:1px solid #e2e6e8; margin:16px 0;">
        <p style="font-size:14px; line-height:1.6; white-space:pre-line;">{{ $contactMessage->message }}</p>
        <p style="margin-top:20px; font-size:12px; color:#5a6870;">
            Admin panelinden incelemek için: <a href="{{ url('/admin/contact-messages/'.$contactMessage->id.'/edit') }}">Mesajı Aç</a>
        </p>
    </div>
</body>
</html>
