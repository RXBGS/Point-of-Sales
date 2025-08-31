<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengeluaranModel;
use App\Models\PesananModel;
use Carbon\Carbon;
use DateTime;

class LaporanController extends Controller
{
    // Menampilkan halaman pemilihan laporan
    public function index()
    {
        return view('laporan.index'); // Sesuaikan dengan path view Anda
    }

    // Menampilkan laporan pemesanan
    // public function pemesanan(Request $request)
    // {
    //     $periode = $request->periode;
    //     $bulan = $request->bulan;
    //     $tahun = $request->tahun;

    //     $query = PesananModel::query();

    //     if ($periode == 'bulan') {
    //         // Filter bulanan
    //         $query->whereMonth('created_at', $bulan)
    //               ->whereYear('created_at', $tahun);
    //         $title = "Laporan Pemesanan Bulan " . DateTime::createFromFormat('!m', $bulan)->format('F') . " $tahun";
    //     } else {
    //         // Filter mingguan
    //         $minggu = $request->minggu;
    //         $startDate = Carbon::createFromDate($tahun, $bulan, 1)
    //             ->startOfWeek()
    //             ->addWeeks($minggu - 1);
    //         $endDate = $startDate->copy()->endOfWeek();

    //         $query->whereBetween('created_at', [$startDate, $endDate]);
    //         $title = "Laporan Pemesanan Minggu ke-$minggu Bulan " . DateTime::createFromFormat('!m', $bulan)->format('F') . " $tahun";
    //     }

    //     $data = $query->get();

    //     return view('laporan.pemesanan', compact('data', 'title'));
    // }

    // Menampilkan laporan pengeluaran
    public function pengeluaran(Request $request)
    {
        $periode = $request->periode;
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $query = PengeluaranModel::query();

        if ($periode == 'bulan') {
            // Filter bulanan
            $query->whereMonth('tanggal', $bulan)
                  ->whereYear('tanggal', $tahun);
            $title = "Laporan Pengeluaran Bulan " . DateTime::createFromFormat('!m', $bulan)->format('F') . " $tahun";
        } else {
            // Filter mingguan
            $minggu = $request->minggu;
            $startDate = Carbon::createFromDate($tahun, $bulan, 1)
                ->startOfWeek()
                ->addWeeks($minggu - 1);
            $endDate = $startDate->copy()->endOfWeek();

            $query->whereBetween('tanggal', [$startDate, $endDate]);
            $title = "Laporan Pengeluaran Minggu ke-$minggu Bulan " . DateTime::createFromFormat('!m', $bulan)->format('F') . " $tahun";
        }

        $data = $query->get();

        return view('laporan.pengeluaran', compact('data', 'title'));
    }
}
