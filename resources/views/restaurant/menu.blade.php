@extends('layouts.app')

@section('content')
<h1>Menu Restoran</h1>

<table border="1" cellpadding="10" cellspacing="0" 
       style="width:100%; border-collapse: collapse; margin-top:20px;">
    <thead style="background: #D35400; color:white;">
        <tr>
            <th>No</th>
            <th>Nama Menu</th>
            <th>Harga</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($menu as $index => $m)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $m['nama'] }}</td>
            <td>{{ $m['harga'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection