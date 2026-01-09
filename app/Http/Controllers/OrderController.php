<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\TravelInfo;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $order = Order::create($request->all());

        $no_wa = TravelInfo::first()->no_wa;

        $pesan = "Halo! Saya ingin memesan travel:\n"
            . "Nama: {$request->nama_lengkap}\n"
            . "Tujuan: {$request->tujuan}\n"
            . "Tanggal: {$request->tanggal} Jam: {$request->jam}\n"
            . "Catatan: {$request->catatan}";

        $pesan = urlencode($pesan);

        return redirect("https://wa.me/{$no_wa}?text={$pesan}");
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
