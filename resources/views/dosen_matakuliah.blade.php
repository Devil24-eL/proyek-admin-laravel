@extends('app')

@section('title', 'Dosen Matakuliah')

@section('content')
    <h1 class="h3 mb-4">Dosen Matakuliah</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <p>ini isinya apa wee lupa aku wkkwkw</p>
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Dosen</th>
                        <th>Matakuliah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Budi Sanjaya</td>
                        <td>Algoritma dan Pemrograman</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Siti Aminah</td>
                        <td>Basis Data</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
