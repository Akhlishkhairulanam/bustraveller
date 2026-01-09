<?php

namespace App\Http\Controllers;

use App\Models\TravelInfo;
use Illuminate\Http\Request;

class TravelInfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $travels = TravelInfo::all();
        return view('travel.index', compact('travels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('travel.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_travel' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'no_wa' => 'required|string|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Simpan gambar jika ada
        if ($request->hasFile('foto')) {
            $filename = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads'), $filename);
        } else {
            $filename = null;
        }

        TravelInfo::create([
            'nama_travel' => $request->nama_travel,
            'deskripsi' => $request->deskripsi,
            'no_wa' => $request->no_wa,
            'foto' => $filename
        ]);

        return redirect()->route('travel.index')->with('success', 'Data berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(TravelInfo $travelInfo)
    {
        return view('travel.show', compact('travelInfo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TravelInfo $travelInfo)
    {
        return view('travel.edit', compact('travelInfo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TravelInfo $travelInfo)
    {
        $request->validate([
            'nama_travel' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'no_wa' => 'required|string|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tentang_kami' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $filename = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads'), $filename);
            $travelInfo->foto = $filename;
        }

        $travelInfo->update([
            'nama_travel' => $request->nama_travel,
            'deskripsi' => $request->deskripsi,
            'no_wa' => $request->no_wa,
            'foto' => $travelInfo->foto,
        ]);

        return redirect()->route('travel.index')->with('success', 'Data berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TravelInfo $travelInfo)
    {
        if ($travelInfo->foto) {
            $path = public_path('uploads/' . $travelInfo->foto);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $travelInfo->delete();

        return redirect()->route('travel.index')->with('success', 'Data berhasil dihapus!');
    }
}
