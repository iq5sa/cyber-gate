<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = ['course_id', 'title', 'content', 'video_url', 'order'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * How to show the lesson video: video_url holds either a link or a path on the public disk.
     *
     * @return array{type: 'youtube'|'file'|'link', url: string}|null
     */
    public function video(): ?array
    {
        $value = trim((string) $this->video_url);

        if ($value === '') {
            return null;
        }

        if (! preg_match('#^https?://#i', $value)) {
            return ['type' => 'file', 'url' => asset('storage/'.ltrim($value, '/'))];
        }

        if (preg_match('#^https?://(?:www\.|m\.)?(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([\w-]{11})#i', $value, $match)) {
            return ['type' => 'youtube', 'url' => "https://www.youtube-nocookie.com/embed/{$match[1]}"];
        }

        $extension = strtolower(pathinfo((string) parse_url($value, PHP_URL_PATH), PATHINFO_EXTENSION));

        return ['type' => in_array($extension, ['mp4', 'webm', 'ogg'], true) ? 'file' : 'link', 'url' => $value];
    }
}
