<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('status', 20)->default('new')->change();
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('outcome')->nullable();
            $table->timestamp('status_changed_at')->nullable();
        });

        // Until now a report was only ever updated by changing its status.
        // updated_at is set to itself because MySQL may refresh it otherwise.
        DB::table('reports')->update([
            'status_changed_at' => DB::raw('updated_at'),
            'updated_at' => DB::raw('updated_at'),
        ]);
        $this->rename(['pending' => 'new', 'reviewed' => 'in_progress']);

        Schema::create('report_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('author_name');
            $table->text('body');
            $table->timestamp('created_at');
        });

        // Names are copied so the history still reads correctly after a user is deleted
        Schema::create('report_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('actor_name');
            $table->string('type', 20);
            $table->string('from')->nullable();
            $table->string('to')->nullable();
            $table->text('comment')->nullable();
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_events');
        Schema::dropIfExists('report_notes');

        Schema::table('reports', function (Blueprint $table) {
            $table->dropConstrainedForeignId('assigned_to');
            $table->dropColumn(['outcome', 'status_changed_at']);
        });

        $this->rename(['new' => 'pending', 'in_progress' => 'reviewed']);

        Schema::table('reports', function (Blueprint $table) {
            $table->enum('status', ['pending', 'reviewed', 'closed'])->default('pending')->change();
        });
    }

    /** @param array<string, string> $statuses */
    private function rename(array $statuses): void
    {
        foreach ($statuses as $from => $to) {
            DB::table('reports')->where('status', $from)
                ->update(['status' => $to, 'updated_at' => DB::raw('updated_at')]);
        }
    }
};
