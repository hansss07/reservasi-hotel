@extends('customer.index')

@section('content')

<!DOCTYPE html>
<div class="row"> 
    <div class="col-12"> 
        <div class="card"> 
            <div class="card-body border-top"> 
                <h5 class="card-title"> {{$title}}</h5> 
                <div class="alert alert-success" role="alert"> 
                    <h4 class="alert-heading"> Selamat Datang, {{ Auth::user()->nama }}</h4> 
                    Website Reservasi Hotel dengan hak akses yang anda miliki sebagai 
                    <b> 
                        @if (Auth::user()->role == 'admin') 
                        Admin
                        @elseif(Auth::user()->role == 'resepsionis') 
                        @endif 
                    </b> 
                    ini adalah halaman utama dari Website Hotel Kami.  
                    <hr> 
                    <p class="mb-0">Home Sate !!!</p> 
                </div> 
            </div> 
        </div> 
    </div> 
</div> 
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
            <div class="card shadow h-100 py-2">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Kamar Tersedia</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $kamarTersedia }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-bed fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
            <div class="card shadow h-100 py-2">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Reservasi Dikonfirmasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $reservasiDikonfirmasi }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
            <div class="card shadow h-100 py-2">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pembayaran Berhasil</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pembayaranBerhasil }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>



@endsection