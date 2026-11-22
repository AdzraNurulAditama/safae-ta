
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('author_royalties', function (Blueprint $table) {
            $table->id();

            // Pemilik royalti
            $table->foreignId('author_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Pengguna yang melakukan pembelian
            $table->foreignId('buyer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Buku dan bab terkait
            $table->foreignId('book_id')
                ->nullable()
                ->constrained('books')
                ->nullOnDelete();

            $table->foreignId('chapter_id')
                ->nullable()
                ->constrained('chapters')
                ->nullOnDelete();

            // Sumber transaksi
            // chapter_unlock atau book_purchase
            $table->string('source_type');

            // ID transaksi sumber untuk mencegah royalti ganda
            $table->unsignedBigInteger('source_id');

            // Jumlah poin royalti
            $table->unsignedInteger('royalty_points')->default(0);

            // Nilai rupiah atau nilai setara
            $table->unsignedBigInteger('nominal_rupiah')->default(0);

            // true jika hanya transaksi simulasi
            $table->boolean('is_simulation')->default(false);

            $table->timestamps();

            // Satu transaksi sumber hanya boleh menghasilkan satu royalti
            $table->unique(
                ['source_type', 'source_id'],
                'author_royalties_source_unique'
            );

            $table->index('author_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('author_royalties');
    }
};
