
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reading_histories', function (Blueprint $table) {
            if (!Schema::hasColumn('reading_histories', 'last_page')) {
                $table->unsignedInteger('last_page')->default(1);
            }

            if (!Schema::hasColumn('reading_histories', 'total_pages')) {
                $table->unsignedInteger('total_pages')->default(1);
            }
        });
    }

    public function down(): void
    {
        Schema::table('reading_histories', function (Blueprint $table) {
            $table->dropColumn(['last_page', 'total_pages']);
        });
    }
};
