<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class DjangoAdminLog extends Model
{
    public const ACTION_ADD = 1;
    public const ACTION_CHANGE = 2;
    public const ACTION_DELETE = 3;

    protected $table = 'django_admin_log';

    public $timestamps = false;

    protected $fillable = [
        'action_time',
        'object_id',
        'object_repr',
        'action_flag',
        'change_message',
        'content_type_id',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'action_time' => 'datetime',
            'action_flag' => 'integer',
            'content_type_id' => 'integer',
            'user_id' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(UsersUser::class, 'user_id');
    }

    public static function recordAction(
        Model $record,
        int $actionFlag,
        string|array $changeMessage = '',
        ?int $userId = null,
        ?int $contentTypeId = null,
    ): ?self {
        $resolvedUserId = $userId ?? auth()->id();

        if (! $resolvedUserId) {
            return null;
        }

        $repr = method_exists($record, '__toString')
            ? (string) $record
            : ($record->name ?? $record->username ?? class_basename($record) . ' #' . $record->getKey());

        $encodedMessage = is_array($changeMessage)
            ? json_encode($changeMessage, JSON_UNESCAPED_UNICODE)
            : $changeMessage;

        return static::query()->create([
            'action_time' => now(),
            'object_id' => (string) $record->getKey(),
            'object_repr' => Str::limit(trim($repr) !== '' ? trim($repr) : (class_basename($record) . ' #' . $record->getKey()), 200, ''),
            'action_flag' => $actionFlag,
            'change_message' => $encodedMessage ?? '',
            'content_type_id' => $contentTypeId,
            'user_id' => $resolvedUserId,
        ]);
    }
}