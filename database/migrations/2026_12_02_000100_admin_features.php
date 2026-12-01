<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Admin features ported from the GoAustriaTours admin: user roles, page revisions, quiz builder,
 * Google Sheet sync status on enquiries. Existing admin users become Admin, so nobody loses access.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_users', function (Blueprint $t) {
            $t->string('role', 20)->default('admin')->after('email');
        });

        // Built-in pages (seeded from the original site) cannot be deleted; pages made in the admin can.
        Schema::table('pages', function (Blueprint $t) {
            $t->boolean('is_system')->default(false)->after('template');
        });
        \Illuminate\Support\Facades\DB::table('pages')->update(['is_system' => true]);

        Schema::create('page_revisions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('page_id')->constrained()->cascadeOnDelete();
            $t->foreignId('admin_user_id')->nullable()->constrained('admin_users')->nullOnDelete();
            $t->json('snapshot');             // title, SEO fields, content, body, flags
            $t->string('note', 120)->nullable();
            $t->timestamps();
            $t->index(['page_id', 'created_at']);
        });

        Schema::create('quiz_steps', function (Blueprint $t) {
            $t->id();
            $t->string('key', 40)->unique();  // field name the answer is stored under
            $t->string('question');
            $t->string('help')->nullable();
            $t->string('kind', 20)->default('tiles'); // tiles | dropdown | date
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('quiz_options', function (Blueprint $t) {
            $t->id();
            $t->foreignId('quiz_step_id')->constrained()->cascadeOnDelete();
            $t->string('label');
            $t->string('value');              // stored on the enquiry
            $t->string('icon', 190)->nullable(); // image path (public/images/...)
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::table('enquiries', function (Blueprint $t) {
            $t->string('sheet_status', 20)->default('skipped')->after('ghl_synced_at'); // skipped|pending|synced|failed
            $t->text('sheet_error')->nullable()->after('sheet_status');
            $t->timestamp('sheet_synced_at')->nullable()->after('sheet_error');
        });
    }

    public function down(): void
    {
        Schema::table('enquiries', fn (Blueprint $t) => $t->dropColumn(['sheet_status', 'sheet_error', 'sheet_synced_at']));
        Schema::dropIfExists('quiz_options');
        Schema::dropIfExists('quiz_steps');
        Schema::dropIfExists('page_revisions');
        Schema::table('pages', fn (Blueprint $t) => $t->dropColumn('is_system'));
        Schema::table('admin_users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
