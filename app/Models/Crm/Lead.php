<?php

namespace App\Models\Crm;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Lead extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'owner_id',
        'first_name',
        'last_name',
        'full_name',
        'mobile',
        'phone',
        'email',
        'company_name',
        'source',
        'status',
        'estimated_value',
        'description',
        'converted_customer_id',
        'converted_at',
        'lost_reason',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'estimated_value' => 'integer',
            'converted_at' => 'datetime',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'converted_customer_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'new' => 'تازه',
            'talking' => 'در حال گفتگو',
            'ready' => 'آماده خرید',
            'won' => 'مشتری شد',
            'lost' => 'بی‌نتیجه',
            default => 'نامشخص',
        };
    }
}
