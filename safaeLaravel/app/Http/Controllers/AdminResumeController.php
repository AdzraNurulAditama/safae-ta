<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BookResume;
use Illuminate\Http\Request;

class AdminResumeController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'visibility' => ['nullable', 'in:public,private'],
            'spoiler' => ['nullable', 'in:yes,no'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $search = $request->search;
        $visibility = $request->visibility;
        $spoiler = $request->spoiler;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // Query seluruh resume
        $resumeQuery = BookResume::with(['user', 'book']);

        // Pencarian judul, isi resume, nama pengguna, dan buku
        if ($search) {
            $resumeQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('nama_depan', 'like', "%{$search}%")
                            ->orWhere('nama_belakang', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('book', function ($bookQuery) use ($search) {
                        $bookQuery->where('title', 'like', "%{$search}%")
                            ->orWhere('author', 'like', "%{$search}%");
                    });
            });
        }

        // Filter publik atau privat
        if ($visibility !== null) {
            $resumeQuery->where(
                'is_public',
                $visibility === 'public'
            );
        }

        // Filter spoiler
        if ($spoiler !== null) {
            $resumeQuery->where(
                'has_spoiler',
                $spoiler === 'yes'
            );
        }

        // Filter tanggal
        if ($startDate) {
            $resumeQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $resumeQuery->whereDate('created_at', '<=', $endDate);
        }

        // Statistik berdasarkan filter yang dipilih
        $totalResume = (clone $resumeQuery)->count();

        $totalPengguna = (clone $resumeQuery)
            ->whereNotNull('user_id')
            ->distinct('user_id')
            ->count('user_id');

        $totalBuku = (clone $resumeQuery)
            ->whereNotNull('book_id')
            ->distinct('book_id')
            ->count('book_id');

        $totalLikes = (clone $resumeQuery)->sum('likes_count');

        // Daftar resume dengan pagination
        $resumes = (clone $resumeQuery)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.resumes.index', compact(
            'resumes',
            'totalResume',
            'totalPengguna',
            'totalBuku',
            'totalLikes',
            'search',
            'visibility',
            'spoiler',
            'startDate',
            'endDate'
        ));
    }
}
