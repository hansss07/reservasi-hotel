@extends('layouts.utama')

@section('container')

   <style>
    header {
    color: white;
    padding: 20px 0;
    text-align: center;
}

header h1 {
    margin: 0;
    font-size: 2.5rem;
}

p {
    font-size: 1rem;
    margin: 10px 0;
}
.data{
    width: 1130px;
    max-width: 95%;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-around;
 }

 .biodata{
    display: flex;
    width: 100%;
    padding: 100px 0;
    
 }

    .data img{
    height: auto;
    width: 500px;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
 }

   </style>

    <header class="hero">
        <div class="hero-content">
            <h1>Selamat Datang di <span>Website Hotel Kami</span></h1>
            <p>Pesan hotel dengan mudah, cepat, dan aman.</p>
        </div>
    </header>
        <section class="biodata" id="biodata ms-auto" >
            <div class="data">
                <img src="image/hotel.png">
            </div>
        </section>
@endsection
    
