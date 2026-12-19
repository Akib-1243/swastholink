<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    private const array TABLES = ['communication_preferences', 'message_threads', 'message_participants', 'messages', 'support_tickets', 'support_messages', 'contact_messages', 'clinical_safety_cases'];

    public function up(): void
    {
        Schema::create('communication_preferences', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->string('category', 16);
            $table->string('channel', 16);
            $table->boolean('enabled')->default(false);
            $table->timestamps();
            $table->unique(['user_id', 'category', 'channel']);
        });
        Schema::create('message_threads', function (Blueprint $table): void {
            $this->stepped($table, 'open');
            $table->foreignUuid('workspace_id')->index()->constrained()->restrictOnDelete();
            $table->foreignUuid('patient_id')->index()->constrained()->restrictOnDelete();
            $table->foreignUuid('appointment_id')->nullable()->index()->constrained()->restrictOnDelete();
            $table->string('subject', 200);
            $table->timestamp('last_message_at');
        });
        Schema::create('message_participants', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('thread_id')->constrained('message_threads')->restrictOnDelete();
            $table->foreignUuid('user_id')->index()->constrained('users')->restrictOnDelete();
            $table->string('status', 16)->default('active');
            $table->timestamp('last_read_at', 6)->nullable();
            $table->timestamps();
            $table->unique(['thread_id', 'user_id']);
        });
        Schema::create('messages', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('thread_id')->constrained('message_threads')->restrictOnDelete();
            $table->foreignUuid('sender_id')->index()->constrained('users')->restrictOnDelete();
            $table->text('body_encrypted');
            $table->timestamp('sent_at', 6);
            $table->timestamps();
            $table->index(['thread_id', 'sent_at']);
        });
        Schema::create('support_tickets', function (Blueprint $table): void {
            $this->stepped($table, 'open');
            $table->foreignUuid('requester_id')->index()->constrained('users')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->nullable()->index()->constrained()->restrictOnDelete();
            $table->string('ticket_number', 32)->unique();
            $table->string('category', 64);
            $table->string('subject', 200);
            $table->string('priority', 16)->default('normal');
            $table->timestamp('escalated_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->index(['status', 'priority', 'created_at']);
        });
        Schema::create('support_messages', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('ticket_id')->constrained('support_tickets')->restrictOnDelete();
            $table->foreignUuid('author_id')->index()->constrained('users')->restrictOnDelete();
            $table->text('body');
            $table->boolean('internal')->default(false);
            $table->timestamp('sent_at');
            $table->timestamps();
            $table->index(['ticket_id', 'sent_at']);
        });
        Schema::create('contact_messages', function (Blueprint $table): void {
            $this->stepped($table, 'new');
            $table->string('name', 150);
            $table->string('email', 254);
            $table->string('topic', 16);
            $table->text('body');
            $table->index(['status', 'created_at']);
        });
        Schema::create('clinical_safety_cases', function (Blueprint $table): void {
            $this->stepped($table, 'draft');
            $table->foreignUuid('workspace_id')->index()->constrained()->restrictOnDelete();
            $table->foreignUuid('record_id')->nullable()->index()->constrained('patient_records')->restrictOnDelete();
            $table->string('title', 200);
            $table->text('hazard');
            $table->text('mitigation')->nullable();
            $table->foreignUuid('written_by')->index()->constrained('users')->restrictOnDelete();
            $table->foreignUuid('approved_by')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->timestamp('approved_at')->nullable();
        });

        $this->grantSupport();

        if (DB::getDriverName() === 'pgsql') {
            foreach ([
                'communication_preferences_category_check' => ['communication_preferences', "category IN ('appointments', 'results', 'billing', 'care', 'security', 'news')"],
                'communication_preferences_channel_check' => ['communication_preferences', "channel IN ('in_app', 'email', 'sms')"],
                'communication_preferences_security_check' => ['communication_preferences', "enabled OR category <> 'security'"],
                'message_threads_status_check' => ['message_threads', "status IN ('open', 'closed')"],
                'message_participants_status_check' => ['message_participants', "status IN ('active', 'left')"],
                'support_tickets_status_check' => ['support_tickets', "status IN ('open', 'waiting', 'escalated', 'resolved', 'closed')"],
                'support_tickets_priority_check' => ['support_tickets', "priority IN ('low', 'normal', 'high', 'urgent')"],
                'contact_messages_status_check' => ['contact_messages', "status IN ('new', 'handled', 'spam')"],
                'contact_messages_topic_check' => ['contact_messages', "topic IN ('general', 'partner', 'press', 'career', 'other')"],
                'clinical_safety_cases_status_check' => ['clinical_safety_cases', "status IN ('draft', 'in_review', 'approved', 'closed')"],
                'clinical_safety_cases_approved_check' => ['clinical_safety_cases', '(approved_at IS NULL) = (approved_by IS NULL)'],
                'clinical_safety_cases_approver_check' => ['clinical_safety_cases', 'approved_by <> written_by'],
            ] as $name => [$table, $rule]) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$rule})");
            }
        }
    }

    public function down(): void
    {
        foreach (array_reverse(self::TABLES) as $table) {
            Schema::dropIfExists($table);
        }
        DB::table('capabilities')->where('code', 'support.manage')->delete();
    }

    private function stepped(Blueprint $table, string $status): void
    {
        $table->uuid('id')->primary();
        $table->string('status', 16)->default($status);
        $table->unsignedInteger('version')->default(1);
        $table->timestamps();
    }

    /** Existing installations already have their roles; new ones get them from RoleSeeder. */
    private function grantSupport(): void
    {
        $role = DB::table('roles')->where('code', 'platform_admin')->value('id');
        if ($role === null || DB::table('capabilities')->where('code', 'support.manage')->exists()) {
            return;
        }
        $times = ['created_at' => now(), 'updated_at' => now()];
        $capability = (string) Str::uuid();
        DB::table('capabilities')->insert(['id' => $capability, 'code' => 'support.manage', 'description' => 'Answer support tickets and contact messages', ...$times]);
        DB::table('role_capabilities')->insert(['role_id' => $role, 'capability_id' => $capability, ...$times]);
    }
};
