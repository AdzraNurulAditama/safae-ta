<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportGutenbergBooks extends Command
{
    protected $signature = 'books:import-gutenberg
        {--jenis= : fiksi atau nonfiksi. Kosong = keduanya}
        {--genre= : Satu genre Safae saja (mis. Romance). Kosong = semua genre}
        {--limit=10 : Maksimal buku per genre}
        {--user= : ID user pengunggah (opsional, kolom user_id boleh NULL)}
        {--status=pending : Status buku hasil impor}
        {--tahun= : Nilai kolom year (default: tahun sekarang)}
        {--halaman-fiksi=120 : Jumlah halaman dummy untuk fiksi}
        {--halaman-nonfiksi=30 : Jumlah halaman dummy untuk nonfiksi}
        {--dry-run : Tampilkan hasilnya saja tanpa menyimpan}';

    protected $description = 'Impor buku fiksi dan nonfiksi dummy dari Project Gutenberg (via Gutendex) ke tabel books';

    private const API_URL = 'https://gutendex.com/books';

    /**
     * jenis_buku => [genre Safae => kata kunci topik di Gutenberg]
     *
     * Gutenberg hanya berisi buku domain publik (rata-rata terbit sebelum 1930-an),
     * jadi topik teknologi modern tidak ada. Genre bertanda "stand-in" di bawah
     * hanya dipetakan ke topik terdekat; yang dipakai model adalah pola baca,
     * bukan isi bukunya.
     */
    private const GENRES = [
        'fiksi' => [
            'Romance' => 'romance',
            'Action'  => 'adventure',
            'Horror'  => 'horror',
            'Komedi'  => 'humor',
            'Novel'   => 'fiction',
        ],
        'nonfiksi' => [
            'Pemrograman'       => 'mathematics',   // stand-in
            'Basis Data'        => 'statistics',    // stand-in
            'Jaringan'          => 'telegraph',     // stand-in
            'Sistem Informasi'  => 'communication', // stand-in
            'Kecerdasan Buatan' => 'logic',         // stand-in
            'Hobi'              => 'gardening',
            'Ekonomi'           => 'economics',
            'Kesehatan'         => 'hygiene',
            'Pendidikan'        => 'education',
            'Hukum'             => 'law',
            'Psikologi'         => 'psychology',
        ],
    ];

    /** tipe_konten per jenis. Nonfiksi dirotasi sebagai stand-in tugas akhir/skripsi/jurnal. */
    private const TIPE_KONTEN = [
        'fiksi'    => ['novel'],
        'nonfiksi' => ['karya ilmiah', 'tugas akhir', 'skripsi', 'jurnal'],
    ];

    public function handle(): int
    {
        $jenisOpt = $this->option('jenis');
        if ($jenisOpt && !isset(self::GENRES[$jenisOpt])) {
            $this->error('--jenis harus fiksi atau nonfiksi.');
            return self::FAILURE;
        }

        // Susun daftar target: [jenis, genre, topik]
        $targets = [];
        foreach (self::GENRES as $jenis => $genres) {
            if ($jenisOpt && $jenisOpt !== $jenis) {
                continue;
            }
            foreach ($genres as $genre => $topic) {
                if ($this->option('genre') && $this->option('genre') !== $genre) {
                    continue;
                }
                $targets[] = [$jenis, $genre, $topic];
            }
        }
        if (!$targets) {
            $this->error('Tidak ada genre yang cocok dengan opsi yang kamu berikan.');
            return self::FAILURE;
        }

        $limit    = (int) $this->option('limit');
        $dryRun   = (bool) $this->option('dry-run');
        $year     = (int) ($this->option('tahun') ?: now()->year);
        $userId   = $this->option('user') ? (int) $this->option('user') : null;
        $imported = 0;

        foreach ($targets as [$jenis, $genre, $topic]) {
            $this->info("== {$jenis} / {$genre} (topik: {$topic}) ==");

            // Kalau muncul error SSL (cURL error 60) di Windows lokal,
            // tambahkan ->withoutVerifying() setelah Http::timeout(20).
            $response = Http::timeout(20)->get(self::API_URL, [
                'topic'     => $topic,
                'languages' => 'en',
                'mime_type' => 'text/',
            ]);

            if ($response->failed()) {
                $this->warn('  Gagal mengambil data: HTTP ' . $response->status());
                continue;
            }

            $count = 0;
            foreach ($response->json('results', []) as $b) {
                if ($count >= $limit) {
                    break;
                }

                $title  = Str::limit(trim($b['title'] ?? ''), 250, '');
                $author = Str::limit($b['authors'][0]['name'] ?? 'Anonim', 250, '');
                if ($title === '') {
                    continue;
                }

                if (DB::table('books')->where('title', $title)->exists()) {
                    $this->line("  - lewati (sudah ada): {$title}");
                    continue;
                }

                $desc = $b['summaries'][0]
                    ?? ('Subjek: ' . implode('; ', array_slice($b['subjects'] ?? [], 0, 3)));

                $tipeList = self::TIPE_KONTEN[$jenis];

                $row = [
                    'user_id'        => $userId,
                    'title'          => $title,
                    'author'         => $author,
                    'genre'          => $genre,
                    'jenis_buku'     => $jenis,
                    'tipe_konten'    => $tipeList[$count % count($tipeList)],
                    'year'           => $year,
                    'description'    => $desc,
                    'cover_image'    => $b['formats']['image/jpeg'] ?? null,
                    'status'         => $this->option('status'),
                    'is_premium'     => 0,
                    'jumlah_halaman' => (int) $this->option($jenis === 'fiksi' ? 'halaman-fiksi' : 'halaman-nonfiksi'),
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];

                if ($dryRun) {
                    $this->line("  + (dry-run) {$title} — {$author} [{$row['tipe_konten']}]");
                } else {
                    DB::table('books')->insert($row);
                    $this->line("  + {$title} — {$author} [{$row['tipe_konten']}]");
                }
                $count++;
                $imported++;
            }
        }

        $this->info(($dryRun ? '[dry-run] ' : '') . "Selesai. {$imported} buku diproses.");
        return self::SUCCESS;
    }
}