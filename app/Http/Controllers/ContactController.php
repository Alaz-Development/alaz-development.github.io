<?php

namespace App\Http\Controllers;

use App\Enums\ContactMessageStatus;
use App\Enums\ContactMessageType;
use App\Enums\ReferralUsageStatus;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\ReferralCode;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Honeypot spam kontrolü
        if (filled($request->input('website_hp'))) {
            return back()->with('contact_success', 'Mesajınız başarıyla alındı. En kısa sürede dönüş yapacağız.');
        }

        $validated = $request->validate([
            'type' => ['required', 'in:contact,klinik_quote,petshop_quote'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'subject' => ['nullable', 'string', 'max:200'],
            'package_name' => ['nullable', 'string', 'max:150'],
            'profession' => ['nullable', 'string', 'max:150'],
            'team_size' => ['nullable', 'string', 'max:80'],
            'has_existing_site' => ['nullable', 'boolean'],
            'existing_site_url' => ['nullable', 'string', 'max:255'],
            'preferred_contact' => ['nullable', 'string', 'max:50'],
            'timeline' => ['nullable', 'string', 'max:50'],
            'referral_code' => ['nullable', 'string', 'max:64'],
            'message' => ['required', 'string', 'min:5', 'max:4000'],
            'kvkk_accepted' => ['accepted'],
        ], [
            'name.required' => 'Lütfen adınızı ve soyadınızı girin.',
            'email.required' => 'Lütfen e-posta adresinizi girin.',
            'email.email' => 'Lütfen geçerli bir e-posta adresi girin.',
            'message.required' => 'Lütfen mesajınızı veya talebinizi yazın.',
            'message.min' => 'Mesajınız en az 5 karakter olmalıdır.',
            'kvkk_accepted.accepted' => 'Devam etmek için KVKK Aydınlatma Metni\'ni onaylamanız gerekir.',
        ]);

        $referralCodeModel = null;
        $normalizedRef = isset($validated['referral_code']) && trim($validated['referral_code']) !== ''
            ? ReferralCode::normalizeCode($validated['referral_code'])
            : null;

        if ($normalizedRef !== null && $normalizedRef !== '') {
            $referralCodeModel = ReferralCode::findByCode($normalizedRef);

            if ($referralCodeModel === null) {
                return back()
                    ->withInput()
                    ->withErrors(['referral_code' => 'Girdiğiniz referans kodu geçersiz. Kodu kontrol edin veya boş bırakın.']);
            }

            $check = $referralCodeModel->validateForScope($validated['type']);
            if (! $check['valid']) {
                return back()
                    ->withInput()
                    ->withErrors(['referral_code' => $check['message']]);
            }
        }

        $contactMessage = ContactMessage::query()->create([
            'type' => ContactMessageType::from($validated['type']),
            'status' => ContactMessageStatus::New,
            'name' => trim($validated['name']),
            'email' => mb_strtolower(trim($validated['email'])),
            'phone' => isset($validated['phone']) ? trim($validated['phone']) : null,
            'company_name' => isset($validated['company_name']) ? trim($validated['company_name']) : null,
            'subject' => isset($validated['subject']) ? trim($validated['subject']) : null,
            'package_name' => isset($validated['package_name']) ? trim($validated['package_name']) : null,
            'profession' => isset($validated['profession']) ? trim($validated['profession']) : null,
            'team_size' => isset($validated['team_size']) ? trim($validated['team_size']) : null,
            'has_existing_site' => $request->has('has_existing_site') ? $request->boolean('has_existing_site') : null,
            'existing_site_url' => isset($validated['existing_site_url']) ? trim($validated['existing_site_url']) : null,
            'preferred_contact' => $validated['preferred_contact'] ?? null,
            'timeline' => $validated['timeline'] ?? null,
            'referral_code' => $referralCodeModel?->code,
            'referral_code_id' => $referralCodeModel?->id,
            'referral_status' => $referralCodeModel !== null ? ReferralUsageStatus::Pending : null,
            'discount_snapshot' => $referralCodeModel?->discountLabel(),
            'message' => trim($validated['message']),
            'kvkk_accepted' => true,
            'source_url' => $request->headers->get('referer'),
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
        ]);

        if ($referralCodeModel !== null) {
            $referralCodeModel->increment('uses_count');
        }

        if ((bool) SiteSetting::getValue('send_email_notifications', true)) {
            $recipient = (string) SiteSetting::getValue('notification_email', SiteSetting::getValue('contact_email', ''));
            if (filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                try {
                    Mail::to($recipient)->send(new ContactMessageReceived($contactMessage));
                } catch (Throwable $e) {
                    Log::warning('İletişim bildirimi e-postası gönderilemedi.', [
                        'message_id' => $contactMessage->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        $anchor = $validated['type'] === 'contact' ? '#iletisim' : '#teklif-formu';
        $successText = $validated['type'] === 'contact'
            ? 'Mesajınız başarıyla iletildi. En kısa sürede e-posta ile dönüş yapacağız.'
            : 'Teklif talebiniz alındı! Ekibimiz detayları inceleyip en kısa sürede size dönüş yapacaktır.';

        return redirect(url()->previous().$anchor)
            ->with('contact_success', $successText)
            ->with('lead_submitted_type', $validated['type']);
    }
}
