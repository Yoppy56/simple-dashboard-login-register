@extends('layouts.guest')

@section('content')
<div class="container mt-5 text-center">
    <h1>Selamat Datang di Simple Dashboard</h1>
    <p>Silakan <a href="{{ route('login') }}">Login</a> atau <a href="{{ route('register') }}">Register</a></p>
</div>
@endsection