@extends('app')

@section('title', 'Matakuliah')

@section('content')
    <h1 class="h3 mb-4">Matakuliah</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <p>Daftar matakuliah akan tampil di sini.</p>
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Matakuliah</th>
                        <th>Kode</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Algoritma dan Pemrograman</td>
                        <td>AP101</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Basis Data</td>
                        <td>BD102</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
