<?php

namespace App\Models\Work;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Task extends Model
{
    use SoftDeletes;

    protected $fillable = ['title','description','assigned_to','created_by','related_type','related_id','priority','status','due_at','completed_at'];

    protected function casts(): array
    {
        return ['due_at' => 'datetime', 'completed_at' => 'datetime'];
    }

    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'open' => 'باز', 'done' => 'انجام شد', 'cancelled' => 'لغو شد', default => 'نامشخص',
        };
    }

    public function priorityLabel(): string
    {
        return match ($this->priority) {
            'low' => 'آرام', 'medium' => 'معمولی', 'high' => 'فوری', default => 'معمولی',
        };
    }
}
