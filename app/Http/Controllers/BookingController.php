<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Menampilkan semua daftar pesanan di halaman admin
    public function index()
    {
        $bookings = \App\Models\Booking::latest()->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    // Fungsi untuk mengubah status pesanan
    public function updateStatus(Request $request, $id)
    {
        // Validasi input agar hanya menerima kata yang diizinkan
        $request->validate([
            'status' => 'required|in:Pending,Selesai,Batal',
        ]);

        $booking = \App\Models\Booking::findOrFail($id);

        // Gunakan ucfirst untuk memastikan huruf pertama kapital (Pending, Selesai, Batal)
        $booking->update([
            'status' => ucfirst($request->status),
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $booking = \App\Models\Booking::findOrFail($id);
        $booking->delete();

        return redirect()->back()->with('success', 'Data pesanan berhasil dihapus.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'package_name' => 'required',
            'price' => 'required|numeric',
            'booking_date' => 'required|date',
        ]);

        $data = $request->all();
        if (! isset($data['status'])) {
            $data['status'] = 'Pending';
        }

        $booking = Booking::create($data);

        // PERBAIKAN: Kirim variabel $booking ke view menggunakan compact()
        return redirect()->route('user.checkout', $booking->id);
    }

    public function order($package)
    {
        $packageData = [
            'foto-wedding' => ['name' => 'FOTO WEDDING', 'price' => 2500000],
            'paket-lite' => ['name' => 'PAKET LITE', 'price' => 3500000],
            'paket-silver' => ['name' => 'PAKET SILVER', 'price' => 5500000],
            'paket-gold' => ['name' => 'PAKET GOLD', 'price' => 7000000],
            'paket-diamond' => ['name' => 'PAKET DIAMOND', 'price' => 10000000],
        ];

        $selected = $packageData[$package] ?? ['name' => 'FOTO WEDDING', 'price' => 2500000];

        return view('layouts.booking.booking', [
            'packageName' => $selected['name'],
            'packagePrice' => $selected['price'],
        ]);
    }

    public function myHistory()
    {
        // Mengambil pesanan milik user yang sedang login (berdasarkan email)
        $bookings = \App\Models\Booking::where('email', auth()->user()->email)
            ->latest()
            ->get();

        return view('user.history', compact('bookings'));
    }

    public function checkout($id)
    {
        $booking = \App\Models\Booking::findOrFail($id);

        return view('user.checkout', compact('booking'));
    }

    public function storePayment(Request $request, $id)
    {
        $request->validate([
            'proof_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $booking = Booking::findOrFail($id);

        // Simpan file ke folder storage/app/public/payments
        if ($request->file('proof_image')) {
            $path = $request->file('proof_image')->store('payments', 'public');

            // Update data booking: simpan path gambar dan ubah status
            $booking->update([
                'proof_image' => $path,
                'status' => 'Menunggu Verifikasi', // Status berubah setelah upload
            ]);
        }

        return redirect()->route('user.history')->with('success', 'Bukti pembayaran berhasil diunggah. Mohon tunggu verifikasi admin.');
    }

    public function verifyPayment($id)
    {
        $booking = Booking::findOrFail($id);

        // Admin mengubah status menjadi 'Selesai' atau 'Lunas'
        $booking->update(['status' => 'Selesai']);

        return redirect()->back()->with('success', 'Pesanan #ORD-'.$id.' telah diverifikasi.');
    }

    public function showInvoice($id)
    {
        $booking = \App\Models\Booking::findOrFail($id);

        return view('user.invoice', compact('booking'));
    }
}
