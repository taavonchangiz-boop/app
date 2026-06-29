<?php

namespace App\Models\Work;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

final class FollowUp extends Model
{
    use SoftDeletes;

    protected $fillable = ['title','description','type','status','result','scheduled_at','completed_at','assigned_to','created_by','related_type','related_id','reminder_sent_at'];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime', 'completed_at' => 'datetime', 'reminder_sent_at' => 'datetime'];
    }

    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'open' => 'باز', 'done' => 'انجام شد', 'cancelled' => 'لغو شد', default => 'نامشخص',
        };
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'call' => 'تماس', 'message' => 'پیام', 'meeting' => 'دیدار', 'other' => 'دیگر', default => 'دیگر',
        };
    }
}
