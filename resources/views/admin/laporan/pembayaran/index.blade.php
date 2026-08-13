@extends('admin.index')

@section('content')

<!-- contentAwal -->

   <div class="row">
      <div class="col-12">
         <div class="card">
            <form class="form-horizontal" action="{{ route('admin.laporan.pembayaran.cetakbayar') }}" method="post" target="_blank"> 
                @csrf 
                <div class="card-body"> 
                 <h4 class="card-title"> {{$title}} </h4> 
                  <div class="form-group">
                    <label for="status_pembayaran"> Cetak Data Pembayaran </label>
                        <select name="status_pembayaran" id="status_pembayaran" class="form-control" required>
                            <option value="">-- Pilih Status Pembayaran --</option>
                            <option value="berhasil">Berhasil</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                  </div>
                  <button type="submit" class="btn btn-primary">Cetak</button>
                </div>
            </form>
         </div>
      </div>
   </div>

 

@endsection

