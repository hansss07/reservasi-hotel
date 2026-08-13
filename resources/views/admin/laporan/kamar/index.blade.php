@extends('admin.index')

@section('content')

<!-- contentAwal -->

   <div class="row">
      <div class="col-12">
         <div class="card">
            <form class="form-horizontal" action="{{ route('admin.laporan.kamar.cetakkamar') }}" method="post" target="_blank"> 
                @csrf 
                <div class="card-body"> 
                 <h4 class="card-title"> {{$title}} </h4> 
                  <div class="form-group">
                     <label for="status"> Cetak Data Kamar --</label>
                     <select name="status" id="status" class="form-control" required>
                        <option value="">-- Pilih Status Kamar --</option>
                        <option value="all">Semua Status Kamar</option>
                        <option value="tersedia">Status Kamar Tersedia</option>
                        <option value="sudah dipesan">Status Kamar Sudah dipesan</option>
                        <option value="perbaikan">Status Kamar Perbaikan</option>
                     </select>
                  </div>
                  <button type="submit" class="btn btn-primary">Cetak</button>
                </div>
            </form>
         </div>
      </div>
   </div>

 

@endsection

