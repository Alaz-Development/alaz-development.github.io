<?php

namespace App\Models;

use App\Enums\ContactMessageStatus;
use App\Enums\ContactMessageType;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'type',
        'status',
        'name',
        'email',
        'phone',
        'company_name',
        'subject',
        'package_name',
        'profession',
        'team_size',
        'has_existing_site',
        'existing_site_url',
        'preferred_contact',
        'timeline',
        'referral_code',
        'message',
        'kvkk_accepted',
        'source_url',
        'ip_address',
        'user_agent',
        'admin_notes',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => ContactMessageType::class,
            'status' => ContactMessageStatus::class,
            'has_existing_site' => 'boolean',
            'kvkk_accepted' => 'boolean',
            'read_at' => 'datetime',
        ];
    }
}
