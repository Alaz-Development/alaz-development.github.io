<?php

namespace App\Http\Controllers\Api;

use App\Enums\ReferralRewardType;
use App\Enums\ReferralScope;
use App\Enums\ReferralUsageStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\ReferralCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReferralApiController extends Controller
{
    /**
     * GET /api/v1/referrals/validate?code=ALAZ-XXXX&scope=klinik
     */
    public function validateCode(Request $request): JsonResponse
    {
        $rawCode = (string) $request->query('code', $request->input('code', ''));
        $requestedScope = $request->query('scope', $request->input('scope'));
        $normalized = ReferralCode::normalizeCode($rawCode);

        if ($normalized === '') {
            return response()->json([
                'valid' => false,
                'reason' => 'empty',
                'code' => null,
                'message' => 'Lütfen geçerli bir referans kodu girin.',
            ], 422);
        }

        $referral = ReferralCode::findByCode($normalized);
        if ($referral === null) {
            return response()->json([
                'valid' => false,
                'reason' => 'not_found',
                'code' => $normalized,
                'message' => 'Girdiğiniz referans kodu bulunamadı.',
            ], 200);
        }

        $check = $referral->validateForScope(is_string($requestedScope) ? $requestedScope : null);
        $scope = $referral->scope ?? ReferralScope::All;
        $discountType = $referral->discount_type ?? ReferralRewardType::Percent;

        return response()->json([
            'valid' => $check['valid'],
            'reason' => $check['reason'],
            'code' => $referral->code,
            'scope' => $scope->value,
            'scope_label' => $scope->getLabel(),
            'discount' => [
                'type' => $discountType->value,
                'value' => (float) $referral->discount_value,
                'label' => $referral->discountLabel(),
            ],
            'message' => $check['message'],
        ], 200);
    }

    /**
     * GET /api/v1/referrals/me
     * Header: Authorization: Bearer <api_token>  veya  X-Referral-Token: <api_token>
     */
    public function me(Request $request): JsonResponse
    {
        $token = trim((string) ($request->bearerToken() ?: $request->header('X-Referral-Token', '')));
        if ($token === '') {
            return response()->json([
                'message' => 'Referans API anahtarı eksik.',
            ], 401);
        }

        $referral = ReferralCode::query()->where('api_token', $token)->first();
        if ($referral === null) {
            return response()->json([
                'message' => 'Geçersiz referans API anahtarı.',
            ], 401);
        }

        $usages = $referral->usages()
            ->latest('created_at')
            ->limit(100)
            ->get();

        $pendingCount = 0;
        $convertedCount = 0;
        $paidCount = 0;
        $cancelledCount = 0;
        $earnedCommission = 0.0;
        $paidCommission = 0.0;
        $pendingCommission = 0.0;

        $allUsagesStats = $referral->usages()
            ->select(['referral_status', 'commission_amount'])
            ->get();

        foreach ($allUsagesStats as $item) {
            $status = $item->referral_status ?? ReferralUsageStatus::Pending;
            $commission = (float) ($item->commission_amount ?? 0);

            match ($status) {
                ReferralUsageStatus::Pending => $pendingCount++,
                ReferralUsageStatus::Converted => (function () use (&$convertedCount, &$earnedCommission, &$pendingCommission, $commission): void {
                    $convertedCount++;
                    $earnedCommission += $commission;
                    $pendingCommission += $commission;
                })(),
                ReferralUsageStatus::Paid => (function () use (&$paidCount, &$earnedCommission, &$paidCommission, $commission): void {
                    $paidCount++;
                    $earnedCommission += $commission;
                    $paidCommission += $commission;
                })(),
                ReferralUsageStatus::Cancelled => $cancelledCount++,
            };
        }

        $scope = $referral->scope ?? ReferralScope::All;
        $discountType = $referral->discount_type ?? ReferralRewardType::Percent;
        $commissionType = $referral->commission_type ?? ReferralRewardType::Percent;
        $urls = $referral->shareUrls();

        return response()->json([
            'referral' => [
                'code' => $referral->code,
                'owner_name' => $referral->owner_name,
                'owner_company' => $referral->owner_company,
                'is_active' => (bool) $referral->is_active,
                'scope' => $scope->value,
                'scope_label' => $scope->getLabel(),
                'max_uses' => $referral->max_uses,
                'expires_at' => $referral->expires_at?->toIso8601String(),
                'discount' => [
                    'type' => $discountType->value,
                    'value' => (float) $referral->discount_value,
                    'label' => $referral->discountLabel(),
                ],
                'commission' => [
                    'type' => $commissionType->value,
                    'value' => (float) $referral->commission_value,
                    'label' => $referral->commissionLabel(),
                ],
            ],
            'share' => [
                'klinik_url' => $urls['klinik_url'],
                'petshop_url' => $urls['petshop_url'],
                'default_url' => $urls['default_url'],
                'whatsapp_text' => $referral->whatsappMessage(),
                'whatsapp_url' => $referral->whatsappShareUrl(),
            ],
            'stats' => [
                'clicks_count' => (int) $referral->clicks_count,
                'total_uses' => (int) $referral->uses_count,
                'pending_count' => $pendingCount,
                'converted_count' => $convertedCount,
                'paid_count' => $paidCount,
                'cancelled_count' => $cancelledCount,
                'total_earned_commission' => round($earnedCommission, 2),
                'paid_commission' => round($paidCommission, 2),
                'pending_commission' => round($pendingCommission, 2),
                'currency' => 'TRY',
            ],
            'usages' => $usages->map(static function (ContactMessage $usage): array {
                $status = $usage->referral_status ?? ReferralUsageStatus::Pending;

                return [
                    'id' => $usage->id,
                    'masked_name' => $usage->maskedName(),
                    'package_name' => $usage->package_name ?: 'Genel Teklif Talebi',
                    'status' => $status->value,
                    'status_label' => $status->getLabel(),
                    'commission_amount' => $usage->commission_amount !== null ? (float) $usage->commission_amount : null,
                    'used_at' => $usage->created_at?->toIso8601String(),
                ];
            })->values()->all(),
        ]);
    }
}
