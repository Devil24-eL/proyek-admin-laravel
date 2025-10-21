@extends('app')

@section('title', 'Materi PDF')

@section('content')
    <h1 class="h3 mb-4">Materi PDF</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <p>Daftar materi PDF akan tampil di sini.</p>
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul Materi</th>
                        <th>Matakuliah</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Pengenalan Algoritma</td>
                        <td>Algoritma dan Pemrograman</td>
                        <td><a href="#">materi_algoritma.pdf</a></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Basis Data Lanjut</td>
                        <td>Basis Data</td>
                        <td><a href="#">basisdata_lanjut.pdf</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
