<?php
// Lokasi file: app/Http/Controllers/Admin/BookingController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua data booking dari database, diurutkan dari yang terbaru
        $bookings = Booking::latest()->paginate(15);

        // Kirim data ke view
        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        // Kirim data booking spesifik ke view detail
        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        // Validasi input status
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        // Update status booking di database
        $booking->update($validated);

        // Redirect kembali ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Status booking berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        // Hapus data booking dari database
        $booking->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.bookings.index')->with('success', 'Data booking berhasil dihapus.');
    }

    // ====================================================================
    // Metode di bawah ini tidak kita gunakan untuk modul Booking di Admin Panel
    // ====================================================================

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Tidak digunakan
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Tidak digunakan
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        // Tidak digunakan
        abort(404);
    }
}

