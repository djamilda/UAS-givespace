<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = \App\Models\Campaign::latest()->get();
        return view('admin.campaign', compact('campaigns'));
    }

    public function create()
    {
        return view('admin.campaign_create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required',
            'deskripsi' => 'nullable',
            'target_donasi' => 'required|numeric',
            'status' => 'required|in:aktif,selesai,draft',
            'image' => 'nullable|url'
        ]);

        \App\Models\Campaign::create($data);
        return redirect()->route('admin.campaign.index')->with('success', 'Campaign berhasil ditambahkan');
    }

    public function edit(\App\Models\Campaign $campaign)
    {
        return view('admin.campaign_edit', compact('campaign'));
    }

    public function update(Request $request, \App\Models\Campaign $campaign)
    {
        $data = $request->validate([
            'judul' => 'required',
            'deskripsi' => 'nullable',
            'target_donasi' => 'required|numeric',
            'status' => 'required|in:aktif,selesai,draft',
            'image' => 'nullable|url'
        ]);

        $campaign->update($data);
        return redirect()->route('admin.campaign.index')->with('success', 'Campaign berhasil diupdate');
    }

    public function destroy(\App\Models\Campaign $campaign)
    {
        $campaign->delete();
        return redirect()->route('admin.campaign.index')->with('success', 'Campaign berhasil dihapus');
    }
}
