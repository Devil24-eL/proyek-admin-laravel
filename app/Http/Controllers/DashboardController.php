<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Data dummy agar GUI tetap tampil
        $totalDosen = 12;
        $totalMateri = 34;
        $totalJurusan = 5;
        $totalProdi = 8;
        $totalMatakuliah = 20;

        $aktivitasTerbaru = [
            [
                'judul' => 'Materi Algoritma',
                'oleh' => 'Admin Prodi',
                'prodi' => 'Informatika',
                'waktu' => '2024-06-01 10:00'
            ],
            [
                'judul' => 'Materi Basis Data',
                'oleh' => 'Admin Prodi',
                'prodi' => 'Sistem Informasi',
                'waktu' => '2024-06-01 09:30'
            ]
        ];

        return view('dashboard', compact(
            'totalDosen',
            'totalMateri',
            'totalJurusan',
            'totalProdi',
            'totalMatakuliah',
            'aktivitasTerbaru'
        ));
    }
}




