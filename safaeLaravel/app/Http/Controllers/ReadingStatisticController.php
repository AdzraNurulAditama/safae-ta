<?php

namespace App\Http\Controllers;

use App\Models\ReadingHistory;
use App\Models\BookResume;
use App\Models\ReadingProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReadingStatisticController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $now = Carbon::now();

        /*
        |--------------------------------------------------------------------------
        | 1. RINGKASAN STATISTIK
        |--------------------------------------------------------------------------
        */

        $histories = ReadingHistory::with('book')
            ->where('user_id', $userId)
            ->get();

        // Jumlah buku yang pernah dibaca
        $totalDibaca = $histories
            ->pluck('book_id')
            ->unique()
            ->count();

        // Jumlah buku yang sudah selesai dibaca
        $totalSelesai = $histories
            ->where('status', 'Selesai Dibaca')
            ->pluck('book_id')
            ->unique()
            ->count();

        // Total durasi membaca dari reading_progress (dalam detik)
        $totalSeconds = ReadingProgress::where('user_id', $userId)
            ->sum('duration');

        // Konversi detik ke jam dan menit
        $totalMinutes = floor($totalSeconds / 60);

        $jam = floor($totalMinutes / 60);
        $menit = $totalMinutes % 60;

        $waktuMembacaFormatted = $jam . ' jam ' . $menit . ' menit';

        // Jumlah resume yang dibuat
        $totalResume = BookResume::where('user_id', $userId)
            ->count();


        /*
        |--------------------------------------------------------------------------
        | 2. KALENDER MEMBACA
        |--------------------------------------------------------------------------
        */

        $namaBulanTahun = $now->isoFormat('MMMM YYYY');

        // Mengambil tanggal terakhir membaca dari ReadingHistory
        $datesRead = $histories
            ->filter(fn ($history) => !empty($history->last_read_at))
            ->filter(function ($history) use ($now) {
                $tanggal = Carbon::parse($history->last_read_at);

                return $tanggal->year === $now->year
                    && $tanggal->month === $now->month;
            })
            ->map(fn ($history) =>
                Carbon::parse($history->last_read_at)->format('Y-m-d')
            )
            ->unique()
            ->values()
            ->toArray();

        // Tanggal pembuatan resume
        $datesResume = BookResume::where('user_id', $userId)
            ->whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->selectRaw('DATE(created_at) as resume_date')
            ->distinct()
            ->pluck('resume_date')
            ->toArray();


        /*
        |--------------------------------------------------------------------------
        | 3. KONSISTENSI MEMBACA MINGGUAN
        |--------------------------------------------------------------------------
        */

        $startOfWeek = $now->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = $now->copy()->endOfWeek(Carbon::SUNDAY);

        // Mengambil aktivitas membaca berdasarkan last_read_at
        $weeklyHistories = ReadingHistory::where('user_id', $userId)
            ->whereNotNull('last_read_at')
            ->whereBetween('last_read_at', [
                $startOfWeek->copy()->startOfDay(),
                $endOfWeek->copy()->endOfDay()
            ])
            ->get();

        $last7DaysLabels = [];
        $last7DaysData = [];
        $activeDaysThisWeek = 0;

        for ($i = 0; $i < 7; $i++) {

            $date = $startOfWeek->copy()->addDays($i);
            $dateStr = $date->toDateString();

            // Menghitung buku yang terakhir dibaca pada tanggal tersebut
            $bookCount = $weeklyHistories
                ->filter(fn ($history) =>
                    Carbon::parse($history->last_read_at)
                        ->toDateString() === $dateStr
                )
                ->count();

            $last7DaysLabels[] = $date->isoFormat('dd');
            $last7DaysData[] = $bookCount;

            if ($bookCount > 0) {
                $activeDaysThisWeek++;
            }
        }

        // Target hari membaca mingguan sementara
        $targetHariMingguan = 5;

        $persenKonsistensi = min(
            100,
            round(
                ($activeDaysThisWeek / max($targetHariMingguan, 1)) * 100
            )
        );

        $konsistensiSkor = "{$activeDaysThisWeek}/{$targetHariMingguan}";


        /*
        |--------------------------------------------------------------------------
        | 4. PERKEMBANGAN LITERASI
        |--------------------------------------------------------------------------
        */

        // Skor belum dihitung karena belum ada metode penilaian refleksi resume
        $pemahamanSkor = null;
        $kualitasResumeSkor = null;

        $literasiInfo =
            'Berdasarkan penilaian refleksi resume dan statistik sesi membaca mingguan.';


        /*
        |--------------------------------------------------------------------------
        | 5. AKTIVITAS TERBARU
        |--------------------------------------------------------------------------
        */

        $recentActivities = ReadingHistory::with('book')
            ->where('user_id', $userId)
            ->orderByDesc('last_read_at')
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | 6. TARGET MEMBACA BULANAN
        |--------------------------------------------------------------------------
        */

        // Target buku yang diatur pengguna
        $targetBuku = (int) session(
            'target_buku_' . $userId,
            5
        );

        // Jumlah buku selesai dibandingkan target
        $progressTarget = min($totalSelesai, $targetBuku);

        $persenTarget = round(
            ($progressTarget / max($targetBuku, 1)) * 100
        );

        $sisaHari = $now->daysInMonth - $now->day;


        /*
        |--------------------------------------------------------------------------
        | 7. TAMPILAN STATISTIK
        |--------------------------------------------------------------------------
        */

        return view('readingstats.index', compact(
            'totalDibaca',
            'totalSelesai',
            'waktuMembacaFormatted',
            'totalResume',
            'namaBulanTahun',
            'datesRead',
            'datesResume',
            'last7DaysLabels',
            'last7DaysData',
            'activeDaysThisWeek',
            'targetHariMingguan',
            'persenKonsistensi',
            'konsistensiSkor',
            'pemahamanSkor',
            'kualitasResumeSkor',
            'literasiInfo',
            'recentActivities',
            'targetBuku',
            'progressTarget',
            'persenTarget',
            'sisaHari'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | 8. UPDATE TARGET MEMBACA BULANAN
    |--------------------------------------------------------------------------
    */

    public function updateTarget(Request $request)
    {
        $validated = $request->validate([
            'target_buku' => 'required|integer|min:1|max:100',
        ]);

        session([
            'target_buku_' . Auth::id() => $validated['target_buku']
        ]);

        return redirect()->back()->with(
            'success',
            'Target membaca bulanan berhasil diperbarui!'
        );
    }
}
