<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $armadas = Car::latest()->get();
        return view('armada.index', compact('armadas'));
    }

    public function create()
    {
        return view('armada.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit'      => 'required|string|max:255',
            'nopol'     => 'required|string|max:20|unique:cars,nopol',
            'merk'      => 'required|string|max:255',
            'tahun'     => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'transmisi' => 'required|in:Manual,Automatic',
        ]);

        Car::create($validated);

        return redirect()->route('armada.index')
                         ->with('success', 'Data armada berhasil ditambahkan.');
    }

    public function edit(Car $armada)
    {
        return view('armada.edit', compact('armada'));
    }

    public function update(Request $request, Car $armada)
    {
        $validated = $request->validate([
            'unit'      => 'required|string|max:255',
            'nopol'     => 'required|string|max:20|unique:cars,nopol,' . $armada->id,
            'merk'      => 'required|string|max:255',
            'tahun'     => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'transmisi' => 'required|in:Manual,Automatic',
        ]);

        $armada->update($validated);

        return redirect()->route('armada.index')
                         ->with('success', 'Data armada berhasil diperbarui.');
    }

    public function destroy(Car $armada)
    {
        $armada->delete();

        return redirect()->route('armada.index')
                         ->with('success', 'Data armada berhasil dihapus.');
    }
}