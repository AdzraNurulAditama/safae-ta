<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;
use App\Models\ReadingHistory;
use App\Models\ReadingProgress;
use Illuminate\Support\Facades\DB;

class AdminReadingStatsController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $historyQuery = ReadingHistory::query();

        if ($startDate) {
            $historyQuery->whereDate('last_read_at', '>=', $startDate);
        }

        if ($endDate) {
            $historyQuery->whereDate('last_read_at', '<=', $endDate);
        }

        $totalPembaca = (clone $historyQuery)
            ->distinct('user_id')
            ->count('user_id');

        $totalRiwayat = (clone $historyQuery)->count();

        $totalBukuDibaca = (clone $historyQuery)
            ->distinct('book_id')
            ->count('book_id');

        $totalBukuSelesai = (clone $historyQuery)
            ->where('status', 'selesai')
            ->count();

        $bukuPopuler = Book::withCount([
            'readingHistories as reading_histories_count' => function ($query) use ($startDate, $endDate) {
                if ($startDate) {
                    $query->whereDate('last_read_at', '>=', $startDate);
                }

                if ($endDate) {
                    $query->whereDate('last_read_at', '<=', $endDate);
                }
            }
        ])
        ->orderByDesc('reading_histories_count')
        ->take(5)
        ->get();

        $aktivitasMembaca = (clone $historyQuery)
            ->select(
                DB::raw('DATE(last_read_at) as tanggal'),
                DB::raw('COUNT(*) as jumlah')
            )
            ->whereNotNull('last_read_at')
            ->groupBy(DB::raw('DATE(last_read_at)'))
            ->orderBy('tanggal')
            ->get();

        $daftarPembaca = User::whereHas('readingHistories', function ($query) use ($startDate, $endDate) {
            if ($startDate) {
                $query->whereDate('last_read_at', '>=', $startDate);
            }

            if ($endDate) {
                $query->whereDate('last_read_at', '<=', $endDate);
            }
        })
        ->withCount(['readingHistories' => function ($query) use ($startDate, $endDate) {
            if ($startDate) {
                $query->whereDate('last_read_at', '>=', $startDate);
            }

            if ($endDate) {
                $query->whereDate('last_read_at', '<=', $endDate);
            }
        }])
        ->orderByDesc('reading_histories_count')
        ->get();

        // Durasi merupakan akumulasi per pengguna dan buku.
        // Karena ReadingProgress belum memiliki tanggal aktivitas,
        // durasi ditampilkan sebagai total keseluruhan, bukan hasil filter tanggal.
        $totalDurasi = ReadingProgress::sum('duration');

        return view('admin.readingstats.index', compact(
            'totalPembaca',
            'totalRiwayat',
            'totalBukuDibaca',
            'totalBukuSelesai',
            'totalDurasi',
            'bukuPopuler',
            'aktivitasMembaca',
            'daftarPembaca',
            'startDate',
            'endDate'
        ));
    }
}
