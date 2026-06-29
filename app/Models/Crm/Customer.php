<?php

namespace App\Models\Crm;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Customer extends Model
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
        'job_title',
        'city',
        'province',
        'address',
        'source',
        'status',
        'importance',
        'description',
        'created_by',
        'updated_by',
        'last_contacted_at',
    ];

    protected function casts(): array
    {
        return [
            'last_contacted_at' => 'datetime',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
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
            'active' => 'فعال',
            'inactive' => 'غیرفعال',
            'potential' => 'در حال آشنایی',
            default => 'نامشخص',
        };
    }

    public function importanceLabel(): string
    {
        return match ($this->importance) {
            'low' => 'معمولی',
            'medium' => 'مهم',
            'high' => 'خیلی مهم',
            default => 'معمولی',
        };
    }
}
