<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->string('budget', 60)->nullable()->after('nights');
            // which button opened the popup (label) and where it sits on the page
            $table->string('cta_button', 190)->nullable()->after('page_url');
            $table->string('cta_location', 190)->nullable()->after('cta_button');
        });
    }

    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropColumn(['budget', 'cta_button', 'cta_location']);
        });
    }
};
