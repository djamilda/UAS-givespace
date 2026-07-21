<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = \App\Models\Transaction::with(['user', 'campaign'])->latest()->get();
        return view('admin.donasi', compact('transactions'));
    }

    public function show(\App\Models\Transaction $donasi)
    {
        $donasi->load(['user', 'campaign']);
        return view('admin.donasi_show', compact('donasi'));
    }

    public function edit(\App\Models\Transaction $donasi)
    {
        $donasi->load(['user', 'campaign']);
        return view('admin.donasi_edit', compact('donasi'));
    }

    public function update(Request $request, \App\Models\Transaction $donasi)
    {
        $data = $request->validate([
            'status' => 'required|in:berhasil,pending,gagal',
        ]);

        $oldStatus = $donasi->status;
        $donasi->update($data);

        // Update dana_terkumpul di campaign jika status berubah
        if ($donasi->campaign) {
            if ($oldStatus !== 'berhasil' && $data['status'] === 'berhasil') {
                // Status berubah ke berhasil -> tambah dana
                $donasi->campaign->increment('dana_terkumpul', $donasi->nominal);
            } elseif ($oldStatus === 'berhasil' && $data['status'] !== 'berhasil') {
                // Status berubah dari berhasil -> kurangi dana
                $donasi->campaign->decrement('dana_terkumpul', $donasi->nominal);
            }
        }

        return redirect()->route('admin.donasi.index')->with('success', 'Status transaksi berhasil diupdate');
    }

    public function destroy(\App\Models\Transaction $donasi)
    {
        $donasi->delete();
        return redirect()->route('admin.donasi.index')->with('success', 'Transaksi berhasil dihapus');
    }
}
