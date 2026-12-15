<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookmarks', function (Blueprint $table) {
            $table->unsignedInteger('page_number')
                ->default(1)
                ->after('book_id');

            $table->unique(
                ['user_id', 'book_id', 'page_number'],
                'bookmarks_user_book_page_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('bookmarks', function (Blueprint $table) {
            $table->dropUnique('bookmarks_user_book_page_unique');
            $table->dropColumn('page_number');
        });
    }
};