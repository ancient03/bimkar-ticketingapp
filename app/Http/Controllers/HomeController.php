<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the ticketing landing page with optional category and search filters.
     */
    public function index(Request $request): View
    {
        $categories = Kategori::orderBy('nama')->get();

        $events = Event::with(['kategori', 'tikets'])
            ->when($request->filled('kategori'), function ($query) use ($request) {
                $query->where('kategori_id', $request->kategori);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%");
                });
            })
            ->latest('tanggal_waktu')
            ->get();

        return view('welcome', compact('events', 'categories'));
    }
}
