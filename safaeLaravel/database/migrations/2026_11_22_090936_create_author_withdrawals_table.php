
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('author_withdrawals', function (Blueprint $table) {
            $table->id();

            // Penulis yang mengajukan pencairan
            $table->foreignId('author_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Jumlah poin yang dicairkan
            $table->unsignedInteger('points');

            // Konversi poin ke rupiah
            $table->unsignedBigInteger('nominal_rupiah');

            // Informasi rekening atau e-wallet
            $table->string('payment_method');
            $table->string('account_name');
            $table->string('account_number');

            // pending, paid, rejected
            $table->string('status')->default('pending');

            // Catatan admin ketika memproses pencairan
            $table->text('admin_note')->nullable();

            // Waktu pencairan berhasil diproses
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            $table->index(['author_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('author_withdrawals');
    }
};
