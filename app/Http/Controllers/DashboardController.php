<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Story;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil data dari SQLite
        $weeklyDonations = Donation::all();
        $stories         = Story::latest()->take(3)->get();

        // Data ringkasan/statistik
        $totalDonasi     = 'Rp 16.760.000';
        $galangDanaAktif = 12;
        $donaturBaru     = '1.480';
        $targetPersen    = 74;
        $targetDonatur   = '12.480';

        return view('dashboard', compact(
            'weeklyDonations',
            'stories',
            'totalDonasi',
            'galangDanaAktif',
            'donaturBaru',
            'targetPersen',
            'targetDonatur'
        ));
    }
}