<?php

use App\Support\PackageDetailsImporter;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->json('inclusions_detail')->nullable()->after('inclusions');
        });
        Schema::table('package_itinerary_days', function (Blueprint $table) {
            // ranges such as "2-3"; blank = the day number
            $table->string('day_label', 20)->nullable()->after('day_number');
            $table->text('content_title')->nullable()->change();
        });

        PackageDetailsImporter::run();
    }

    public function down(): void
    {
        Schema::table('packages', fn (Blueprint $table) => $table->dropColumn('inclusions_detail'));
        Schema::table('package_itinerary_days', fn (Blueprint $table) => $table->dropColumn('day_label'));
    }
};
