@extends('layouts.utama')

@section('container')
<style>
    /* General Styling */
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        color: #333;
    }
    h1, h2, h3, h4, h5, h6 {
        font-weight: bold;
        margin-bottom: 10px;
    }
    p {
        margin-bottom: 15px;
        line-height: 1.6;
    }
    .container {
        width: 80%;
        margin: auto;
        padding: 20px;
    }

    /* Header Styling */
    h1, h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    /* Flex Layout */
    .row {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        margin: 30px 0;
    }
    .col {
        flex: 1;
        padding: 20px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
    }

    /* Team Section */
    .team {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 30px;
        margin-top: 30px;
    }
    .team-member {
        text-align: center;
        flex: 1 1 250px;
        max-width: 250px;
    }
    .team-member img {
        border-radius: 50%;
        width: 150px;
        height: 150px;
        object-fit: cover;
        margin-bottom: 10px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .row {
            flex-direction: column;
        }
        .col {
            margin-bottom: 20px;
        }
        .team {
            flex-direction: column;
            align-items: center;
        }
    }
</style>

<div class="container">
    <h1>Tentang Kami</h1>
    <p>
        Kami adalah perusahaan yang berdedikasi untuk memberikan layanan terbaik kepada pelanggan kami. Dengan berbagai pilihan akomodasi dari hotel mewah hingga penginapan yang ramah kantong, kami berkomitmen untuk memenuhi kebutuhan dan preferensi setiap tamu.
    </p>

    <div class="row">
        <div class="col">
            <h2>Sejarah Kami</h2>
            <p>
                Kami didirikan pada tahun 2024 dengan visi untuk menjadi pemimpin dalam industri kami. Sejak saat itu, kami telah berkembang pesat dan melayani ribuan pelanggan.
            </p>
        </div>
        <div class="col">
            <h2>Visi dan Misi</h2>
            <p>
                Visi kami adalah untuk memberikan solusi inovatif yang memenuhi kebutuhan pelanggan. Misi kami adalah menyediakan layanan berkualitas tinggi dengan harga yang kompetitif.
            </p>
        </div>
    </div>

    <h2>Tim Kami</h2>
    <div class="team">
        <div class="team-member">
            <img src="{{ asset('backend/images/han.jpeg') }}" alt="Ahmad Raihan">
            <h4>Ahmad Raihan</h4>
            <p>NIM: 10230054</p>
        </div>
        <div class="team-member">
            <img src="{{ asset('backend/images/profile.png') }}" alt="Maladi">
            <h4>Maladi</h4>
            <p>NIM: 10230006</p>
        </div>
    </div>
</div>
@endsection
