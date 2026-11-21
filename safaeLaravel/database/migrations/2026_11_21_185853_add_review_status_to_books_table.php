
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->enum('review_status', [
                'pending',
                'revision',
                'resubmitted',
                'approved',
                'rejected'
            ])->nullable()->after('status');
        });

        DB::table('books')
            ->where('status', 'pending')
            ->update(['review_status' => 'pending']);

        DB::table('books')
            ->where('status', 'approved')
            ->update(['review_status' => 'approved']);

        DB::table('books')
            ->where('status', 'rejected')
            ->update(['review_status' => 'rejected']);
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('review_status');
        });
    }
};
