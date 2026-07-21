<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    public function index()
    {
        $stories = \App\Models\Story::latest()->get();
        return view('admin.cerita', compact('stories'));
    }

    public function create()
    {
        return view('admin.cerita_create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'status' => 'required|in:publish,draft,arsip',
            'image' => 'required|url'
        ]);

        \App\Models\Story::create($data);
        return redirect()->route('admin.cerita.index')->with('success', 'Cerita berhasil ditambahkan');
    }

    public function edit(\App\Models\Story $cerita)
    {
        return view('admin.cerita_edit', compact('cerita'));
    }

    public function update(Request $request, \App\Models\Story $cerita)
    {
        $data = $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'status' => 'required|in:publish,draft,arsip',
            'image' => 'required|url'
        ]);

        $cerita->update($data);
        return redirect()->route('admin.cerita.index')->with('success', 'Cerita berhasil diupdate');
    }

    public function destroy(\App\Models\Story $cerita)
    {
        $cerita->delete();
        return redirect()->route('admin.cerita.index')->with('success', 'Cerita berhasil dihapus');
    }
}
