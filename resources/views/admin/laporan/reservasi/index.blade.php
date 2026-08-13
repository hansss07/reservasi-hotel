@extends('admin.index')

@section('content')

<!-- contentAwal -->

   <div class="row">
      <div class="col-12">
         <div class="card">
            <form class="form-horizontal" action="{{ route('admin.laporan.reservasi.cetakreservasi') }}" method="post" target="_blank"> 
                @csrf 
                <div class="card-body"> 
                 <h4 class="card-title"> {{$title}} </h4> 
                  <div class="form-group">
                    <label for="status_reservasi">Cetak Data Reservasi</label>
                    <select name="status_reservasi" id="status_reservasi" class="form-control" required>
                        <option value="">-- Pilih Status Reservasi --</option>
                        <option value="all">Semua Status Reservasi</option>
                        <option value="pending">Pending</option>
                        <option value="dikonfirmasi">Dikonfirmasi</option>
                        <option value="dibatalkan">Dibatalkan</option>
                        <option value="selesai">Selesai</option>
                    </select>
                  </div>
                  <button type="submit" class="btn btn-primary">Cetak</button>
                </div>
            </form>
         </div>
      </div>
   </div>

 

@endsection

