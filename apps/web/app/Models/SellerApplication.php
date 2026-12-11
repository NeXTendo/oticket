<?php

namespace App\Models;

use Database\Factories\SellerApplicationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerApplication extends Model
{
    /** @use HasFactory<SellerApplicationFactory> */
    use HasFactory;

    protected $fillable = [
        'applicant_name',
        'organization_name',
        'email',
        'phone',
        'social_handle',
        'event_description',
        'status',
        'user_id',
        'reviewed_by',
        'reviewed_at',
        'account_setup_token_hash',
        'account_setup_expires_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'account_setup_expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
