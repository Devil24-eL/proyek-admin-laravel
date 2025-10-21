@extends('app')

@section('title', 'Dosen')

@section('content')
    <h1 class="h3 mb-4">Dosen</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <p>Daftar dosen akan tampil di sini.</p>
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Dosen</th>
                        <th>NIP</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Budi Sanjaya</td>
                        <td>123456789</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Siti Aminah</td>
                        <td>987654321</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
