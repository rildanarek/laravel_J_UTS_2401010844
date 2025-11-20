@extends('layouts.app')

@section('content')

@if(isset($data))
    <h1>Reservasi Berhasil!</h1>

    <div style="padding: 15px; background: #D4EFDF; border: 1px solid #27AE60; border-radius: 8px;">
        <p><strong>Nama Pemesan:</strong> {{ $data['nama'] }}</p>
        <p><strong>No Telepon:</strong> {{ $data['telepon'] }}</p>
        <p><strong>Tanggal:</strong> {{ $data['tanggal'] }}</p>
        <p><strong>Waktu:</strong> {{ $data['waktu'] }}</p>
        <p><strong>Jumlah Orang:</strong> {{ $data['jumlah_orang'] }}</p>
    </div>

    <a href="{{ route('reservation') }}" class="btn" style="margin-top:20px; display:inline-block;">
        Buat Reservasi Baru
    </a>

@else

    <h1>Form Reservasi</h1>

    <form action="{{ route('reservation') }}" method="POST">
        @csrf

        <label>Nama Pemesan:</label><br>
        <input type="text" name="nama"><br><br>

        <label>No Telepon:</label><br>
        <input type="text" name="telepon"><br><br>

        <label>Tanggal:</label><br>
        <input type="date" name="tanggal"><br><br>

        <label>Waktu:</label><br>
        <input type="time" name="waktu"><br><br>

        <label>Jumlah Orang:</label><br>
        <input type="number" name="jumlah_orang"><br><br>

        <button type="submit" class="btn">Kirim Reservasi</button>
    </form>

@endif

@endsection