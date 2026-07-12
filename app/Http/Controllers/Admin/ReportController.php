<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Event;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::select('id', 'title')->get();
        
        // Hanya ambil transaksi yang sukses dibayar
        $query = Transaction::with(['user', 'tickets.event'])->where('status', 'paid');

        // Filter berdasarkan Periode
        if ($request->filled('period')) {
            $now = Carbon::now();
            if ($request->period == 'today') {
                $query->whereDate('created_at', Carbon::today());
            } elseif ($request->period == 'week') {
                $query->whereBetween('created_at', [$now->startOfWeek(), $now->endOfWeek()]);
            } elseif ($request->period == 'month') {
                $query->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year);
            }
        }

        // Filter berdasarkan Event Spesifik
        if ($request->filled('event_id')) {
            $eventId = $request->event_id;
            // Mencari transaksi yang memiliki tiket dengan event_id terkait
            $query->whereHas('tickets', function($q) use ($eventId) {
                $q->where('event_id', $eventId);
            });
        }

        // Hitung Ringkasan (Kloning query agar tidak memengaruhi pagination)
        $totalRevenue = (clone $query)->sum('total_amount');
        $totalTransactions = (clone $query)->count();

        // Ambil data untuk tabel
        $transactions = $query->latest()->paginate(15);

        return view('admin.reports.index', compact(
            'transactions', 'events', 'totalRevenue', 'totalTransactions'
        ));
    }
}