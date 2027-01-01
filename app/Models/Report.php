<?php

namespace App\Models;

use App\Enums\CaseStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use LogicException;

class Report extends Model
{

    use HasFactory;
    //

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'reporter_role',
        'title',
        'category',
        'impact',
        'ongoing',
        'who_affected',
        'sensitive_data',
        'description',
        'follow_up',
        'confirm',
        'agree_policy',
        'reference',
    ];

    /** Status and assignee change only through the methods below, which record history. */
    protected $attributes = [
        'status' => 'new',
    ];

    protected $casts = [
        'ongoing' => 'boolean',
        'confirm' => 'boolean',
        'agree_policy' => 'boolean',
        'status' => CaseStatus::class,
        'status_changed_at' => 'datetime',
    ];

    public function attachments()
    {
        return $this->hasMany(ReportAttachment::class, 'report_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function notes()
    {
        return $this->hasMany(ReportNote::class)->latest('id');
    }

    public function events()
    {
        return $this->hasMany(ReportEvent::class)->latest('id');
    }

    public function changeStatus(CaseStatus $status, User $actor, ?string $outcome = null): void
    {
        DB::transaction(function () use ($status, $actor, $outcome) {
            $current = $this->lockedStatus();

            if (! $current->canBecome($status)) {
                throw new LogicException("A case can't go from $current->value to $status->value.");
            }

            if ($status === CaseStatus::Closed && blank($outcome)) {
                throw new LogicException('Closing a case needs an outcome.');
            }

            // Reopening clears the outcome here, but the history keeps it
            $this->outcome = $status === CaseStatus::Closed ? $outcome : null;
            $this->status = $status;
            $this->status_changed_at = now();
            $this->save();

            $this->record($actor, 'status', $current->value, $status->value, $this->outcome);
        });
    }

    public function assignTo(?User $assignee, User $actor): void
    {
        if ($assignee && ! $assignee->canHandleCases()) {
            throw new LogicException('Only admins and responders can be assigned a case.');
        }

        DB::transaction(function () use ($assignee, $actor) {
            $this->lockedStatus();
            $previous = $this->assignee;

            if ($previous?->id === $assignee?->id) {
                return;
            }

            $this->assignee()->associate($assignee);
            $this->save();

            $this->record($actor, 'assignment', $previous?->name, $assignee?->name);
        });
    }

    public function addNote(string $body, User $author): void
    {
        $this->notes()->create([
            'user_id' => $author->id,
            'author_name' => $author->name,
            'body' => $body,
        ]);
        $this->unsetRelation('notes');
    }

    /** Lock the row and reload it, so two people can't act on an outdated case. */
    private function lockedStatus(): CaseStatus
    {
        static::query()->lockForUpdate()->findOrFail($this->id);
        $this->refresh();

        return $this->status;
    }

    private function record(User $actor, string $type, ?string $from, ?string $to, ?string $comment = null): void
    {
        $this->events()->create([
            'user_id' => $actor->id,
            'actor_name' => $actor->name,
            'type' => $type,
            'from' => $from,
            'to' => $to,
            'comment' => $comment,
        ]);
        $this->unsetRelation('events');
    }


    /**
     * Scope for recent reports
     */
    public function scopeLatestFirst($query)
    {
        return $query->orderByDesc('created_at');
    }


}
