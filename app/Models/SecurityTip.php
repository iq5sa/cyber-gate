<?php

namespace App\Models;

use App\Jobs\GenerateVideoThumbnail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecurityTip extends Model
{
    //

    protected $fillable = [
        'title',
        "slug",
        "excerpt",
        "content",
        "image",
        'video_path',
        'video_poster',
        "category_id",
        "is_published",
        "published_at",
    ];
    public function category(): BelongsTo
    {
        return $this->belongsTo(TipCategory::class);
    }


    protected static function booted(): void
    {
        // A poster belongs to its video, so a new video needs a new one
        static::updating(function (SecurityTip $model) {
            if ($model->isDirty('video_path') && ! $model->isDirty('video_poster')) {
                $model->video_poster = null;
            }
        });

        static::saved(function (SecurityTip $model) {
            if ($model->video_path && ! $model->video_poster) {
                GenerateVideoThumbnail::dispatch($model->id);
            }
        });
    }

}
