<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One entry in a case's history. Written by Report, never edited. */
class ReportEvent extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'actor_name', 'type', 'from', 'to', 'comment'];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
