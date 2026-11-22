<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuthorRoyalty;
use App\Models\AuthorWithdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminRoyaltyController extends Controller
{
    // Daftar penulis yang memiliki transaksi royalti atau penarikan
    public function index()
    {
        $authors = User::where(function ($query) {
            $query->whereIn('id', AuthorRoyalty::select('author_id'))
                ->orWhereIn('id', AuthorWithdrawal::select('author_id'));
        })
        ->select('users.*')
        ->selectSub(function ($query) {
            $query->from('author_royalties')
                ->selectRaw('COALESCE(SUM(nominal_rupiah), 0)')
                ->whereColumn('author_royalties.author_id', 'users.id');
        }, 'total_royalty')
        ->selectSub(function ($query) {
            $query->from('author_royalties')
                ->selectRaw('COALESCE(SUM(royalty_points), 0)')
                ->whereColumn('author_royalties.author_id', 'users.id');
        }, 'total_royalty_points')
        ->selectSub(function ($query) {
            $query->from('author_withdrawals')
                ->selectRaw('COUNT(*)')
                ->whereColumn('author_withdrawals.author_id', 'users.id')
                ->where('status', 'pending');
        }, 'pending_count')
        ->latest('users.created_at')
        ->paginate(10);

        return view('admin.royalty.index', compact('authors'));
    }

    // Detail royalti satu penulis
    public function show($authorId)
    {
        $author = User::findOrFail($authorId);

        $royalties = AuthorRoyalty::where('author_id', $author->id)
            ->with(['buyer', 'book', 'chapter'])
            ->latest()
            ->paginate(10, ['*'], 'royalty_page');

        $withdrawals = AuthorWithdrawal::where('author_id', $author->id)
            ->latest()
            ->paginate(10, ['*'], 'withdrawal_page');

        $totalRoyaltyPoints = AuthorRoyalty::where('author_id', $author->id)
            ->sum('royalty_points');

        $totalRoyaltyRupiah = AuthorRoyalty::where('author_id', $author->id)
            ->sum('nominal_rupiah');

        $withdrawablePoints = AuthorRoyalty::where('author_id', $author->id)
            ->where('is_simulation', false)
            ->sum('royalty_points');

        $pendingPoints = AuthorWithdrawal::where('author_id', $author->id)
            ->where('status', 'pending')
            ->sum('points');

        $paidPoints = AuthorWithdrawal::where('author_id', $author->id)
            ->where('status', 'paid')
            ->sum('points');

        $remainingPoints = max(
            0,
            $withdrawablePoints - $pendingPoints - $paidPoints
        );

        $pendingWithdrawals = AuthorWithdrawal::where('author_id', $author->id)
            ->where('status', 'pending')
            ->count();

        return view('admin.royalty.show', compact(
            'author',
            'royalties',
            'withdrawals',
            'totalRoyaltyPoints',
            'totalRoyaltyRupiah',
            'withdrawablePoints',
            'pendingPoints',
            'paidPoints',
            'remainingPoints',
            'pendingWithdrawals'
        ));
    }

    // Proses penarikan milik penulis yang sedang dibuka
    public function processWithdrawal(Request $request, $authorId, $id)
    {
        $request->validate([
            'status' => 'required|in:paid,rejected',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        if (
            $request->status === 'rejected' &&
            !$request->filled('admin_note')
        ) {
            return back()->withErrors([
                'admin_note' => 'Alasan penolakan harus diisi.'
            ]);
        }

        try {
            DB::transaction(function () use ($request, $authorId, $id) {
                $withdrawal = AuthorWithdrawal::where('id', $id)
                    ->where('author_id', $authorId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($withdrawal->status !== 'pending') {
                    throw new \Exception(
                        'Permintaan penarikan ini sudah pernah diproses.'
                    );
                }

                $withdrawal->status = $request->status;
                $withdrawal->admin_note = $request->admin_note;
                $withdrawal->processed_at = now();
                $withdrawal->save();
            });

            return redirect()
                ->route('admin.royalty.show', $authorId)
                ->with('success', $request->status === 'paid'
                    ? 'Penarikan berhasil ditandai sudah dibayar.'
                    : 'Penarikan ditolak. Saldo penulis tersedia kembali.');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
