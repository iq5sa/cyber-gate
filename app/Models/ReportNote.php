<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Staff-only note on a case. Never show these to reporters. */
class ReportNote extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'author_name', 'body'];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
