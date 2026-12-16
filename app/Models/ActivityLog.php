<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'actor_name',
        'action',
        'target_type',
        'description',
        'ip_address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mencatat aktivitas admin pada panel pengelolaan.
     */
    public static function record(string $action, string $targetType, string $description, ?User $actor = null): void
    {
        $user = $actor ?? Auth::user();

        if (! $user) {
            return;
        }

        self::query()->create([
            'user_id' => $user->id,
            'actor_name' => $user->name,
            'action' => $action,
            'target_type' => $targetType,
            'description' => $description,
            'ip_address' => app()->runningInConsole() ? null : request()?->ip(),
        ]);
    }
}
