<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Midtrans\Config;
use Midtrans\Snap;

class BookingController extends Controller
{
    public function index()
    {
        $courts = ['Lapangan 1','Lapangan 2','Lapangan 3','Lapangan 4','Lapangan 5'];
        return view('booking', compact('courts'));
    }

    public function pay(Request $request)
    {
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $orderId = 'ORDER-' . uniqid();

        // VALIDASI
        if(!$request->name || !$request->email){
            return response()->json(['error' => 'Nama & Email wajib']);
        }

        // SIMPAN DB
        Booking::create([
            'order_id' => $orderId,
            'court' => $request->court,
            'date' => $request->date,
            'time' => $request->time,
            'name' => $request->name,
            'email' => $request->email,
            'amount' => 100000,
            'status' => 'pending'
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => 100000,
            ],
            'customer_details' => [
                'first_name' => $request->name,
                'email' => $request->email,
            ],
            'callbacks' => [
                'finish' => url('/success') // 🔥 FIX REDIRECT
            ]
        ];

        $snapToken = Snap::getSnapToken($params);

        return response()->json(['token' => $snapToken]);
    }

    public function success()
    {
        return view('success');
    }

    public function admin()
    {
        $bookings = Booking::latest()->get();
        return view('admin', compact('bookings'));
    }
}