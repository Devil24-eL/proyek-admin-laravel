@extends('app')

@section('title', 'Jurusan')

@section('content')
    <h1 class="h3 mb-4">Jurusan</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <p>Daftar jurusan akan tampil di sini.</p>
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Jurusan</th>
                        <th>Kode</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Teknik Informatika</td>
                        <td>TI</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Sistem Informasi</td>
                        <td>SI</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
