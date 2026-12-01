<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('form_key', 50);                 // hero_quiz, header_modal, quote_modal, category_modal, package, contact
            $table->string('form_name');
            $table->string('status', 20)->default('new');   // new|contacted|quoted|won|lost

            $table->string('first_name', 100);
            $table->string('last_name', 100)->nullable();
            $table->string('email');
            $table->string('phone_country_code', 10)->nullable();
            $table->string('phone_raw', 40)->nullable();
            $table->string('phone_e164', 20)->nullable();

            $table->date('travel_date')->nullable();
            $table->string('group_size', 10)->nullable();
            $table->string('tour_type', 60)->nullable();
            $table->string('travel_period', 30)->nullable();  // season
            $table->string('destination_country', 30)->nullable();
            $table->string('nights', 10)->nullable();
            $table->string('second_quote', 60)->nullable();
            $table->text('special_requests')->nullable();
            $table->json('quiz_answers')->nullable();

            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->string('package_name')->nullable();

            // consent evidence
            $table->boolean('consent_given')->default(false);
            $table->text('consent_text');
            $table->string('consent_version', 20);
            $table->timestamp('consent_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->text('page_url')->nullable();

            // attribution
            $table->json('first_touch')->nullable();
            $table->json('latest_touch')->nullable();

            // GoHighLevel sync
            $table->string('ghl_status', 20)->default('pending'); // pending|synced|failed|skipped
            $table->string('ghl_contact_id')->nullable();
            $table->text('ghl_error')->nullable();
            $table->unsignedSmallInteger('ghl_attempts')->default(0);
            $table->timestamp('ghl_synced_at')->nullable();

            $table->timestamp('actioned_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('email');
        });

        Schema::create('enquiry_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enquiry_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiry_notes');
        Schema::dropIfExists('enquiries');
    }
};
