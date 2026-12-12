<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class HotelController extends Controller
{
    public function index()
    {
        $hotels = Hotel::latest()->get();

        return view('admin.hotels.index', compact('hotels'));
    }

    public function create()
    {
        return view('admin.hotels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tipe_kamar' => 'required|string|max:255',
            'harga_per_malam' => 'required|numeric|min:0',
            'fasilitas' => 'required|string',
            'status' => 'required|in:Tersedia,Tidak Tersedia',
            'kapasitas_orang' => 'required|integer|min:1',
        ]);

        $validated['gambar'] = $request->file('gambar')
            ->store('hotels', 'public');

        Hotel::create($validated);

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function show(Hotel $hotel)
    {
        return view('admin.hotels.show', compact('hotel'));
    }

    public function edit(Hotel $hotel)
    {
        return view('admin.hotels.edit', compact('hotel'));
    }

    public function update(Request $request, Hotel $hotel)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tipe_kamar' => 'required|string|max:255',
            'harga_per_malam' => 'required|numeric|min:0',
            'fasilitas' => 'required|string',
            'status' => 'required|in:Tersedia,Tidak Tersedia',
            'kapasitas_orang' => 'required|integer|min:1',
        ]);

        if ($request->hasFile('gambar')) {
            if ($hotel->gambar) {
                Storage::disk('public')->delete($hotel->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('hotels', 'public');
        }

        $hotel->update($validated);

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Hotel $hotel)
    {
        if ($hotel->gambar) {
            Storage::disk('public')->delete($hotel->gambar);
        }

        $hotel->delete();

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }

    // Export Data Kamar ke PDF
    public function exportPdf()
    {
        $hotels = Hotel::latest()->get();

        $pdf = Pdf::loadView('admin.hotels.pdf', compact('hotels'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('data-kamar-hotel.pdf');
    }
}
