<?php

namespace App\Http\Controllers;

use App\Models\PaketRental;
use Illuminate\Http\Request;

class PaketRentalController extends Controller
{
    public function index()
    {
        $paketRentals = PaketRental::latest()->get();

        return view('rental.index', compact('paketRentals'));
    }

    public function create()
    {
        return view('rental.tambah');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_paket'   => 'required|string|max:255',
            'jenis_paket'  => 'required|string|max:255',
            'durasi_paket' => 'required|string|max:255',
            'harga'        => 'required|integer|min:0',
            'ketentuan'    => 'nullable|string',
        ]);

        PaketRental::create($validated);

        return redirect()->route('paket-rentals.index')
            ->with('success', 'Paket rental berhasil ditambahkan.');
    }

    public function show(PaketRental $paketRental)
    {
        return view('rental.show', compact('paketRental'));
    }

    public function edit(PaketRental $paketRental)
    {
        return view('rental.edit', compact('paketRental'));
    }

    public function update(Request $request, PaketRental $paketRental)
    {
        $validated = $request->validate([
            'nama_paket'   => 'required|string|max:255',
            'jenis_paket'  => 'required|string|max:255',
            'durasi_paket' => 'required|string|max:255',
            'harga'        => 'required|integer|min:0',
            'ketentuan'    => 'nullable|string',
        ]);

        $paketRental->update($validated);

        return redirect()->route('paket-rentals.index')
            ->with('success', 'Paket rental berhasil diperbarui.');
    }

    public function destroy(PaketRental $paketRental)
    {
        $paketRental->delete();

        return redirect()->route('paket-rentals.index')
            ->with('success', 'Paket rental berhasil dihapus.');
    }
}