@extends('admin.index')

@section('content')

<!-- contentAwal -->

   <div class="row">
      <div class="col-12">
         <div class="card">
            <form class="form-horizontal" action="{{ route('admin.laporan.pesan.cetakpesan') }}" method="post" target="_blank"> 
                @csrf 
                <div class="card-body"> 
                 <h4 class="card-title"> {{$title}} </h4> 
                  <div class="form-group">
                    <label for="pesan"> Cetak Data Ulasan </label>
                        <select name="pesan" id="pesan" class="form-control">
                            <option value="pesan">Data Ulasan</option>
                        </select>
                  </div>
                  <button type="submit" class="btn btn-primary">Cetak</button>
                </div>
            </form>
         </div>
      </div>
   </div>

 

@endsection

