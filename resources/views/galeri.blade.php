@extends('layouts.utama')

@section('container')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Foto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        header {
            background-color:rgb(21, 189, 235);
            color: white;
            text-align: center;
            padding: 20px 0;
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
        }
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .gallery img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .gallery img:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        footer {
            text-align: center;
            margin: 20px 0;
            color: #666;
        }
    </style>
</head>
<body>

    <header>
        <h1>Galeri Foto</h1>
        <p>Temukan keindahan hotel kami melalui galeri foto ini</p>
    </header>

    <div class="container">
        <div class="gallery">
            <img src="{{ asset('backend/images/k1.jpg') }}" alt="Foto 1">
            <img src="{{ asset('backend/images/k2.jpg') }}">
            <img src="{{ asset('backend/images/k3.jpg') }}" alt="Foto 3">
            <img src="{{ asset('backend/images/k4.jpg') }}" alt="Foto 4">
            <img src="{{ asset('backend/images/hotel.jpg') }}" alt="Foto 5">
            <img src="{{ asset('backend/images/k5.jpg') }}" alt="Foto 6">
        </div>
    </div>
@endsection