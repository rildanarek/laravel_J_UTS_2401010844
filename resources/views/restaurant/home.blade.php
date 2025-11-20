@extends('layouts.app')

@section('content')
<h1>Selamat Datang di Restoran Kami</h1>
<p>Masakan terbaik dengan bahan segar setiap hari.</p>

<a href="{{ route('menu') }}" class="btn">Lihat Menu</a>
@endsection