@extends('admin.index')

@section('content')

<!-- contentAwal -->

   <div class="row">
      <div class="col-12">
         <div class="card">
            <form class="form-horizontal" action="{{ route('admin.laporan.user.cetakuser') }}" method="post" target="_blank"> 
                @csrf 
                <div class="card-body"> 
                 <h4 class="card-title"> {{$title}} </h4> 
                  <div class="form-group">
                     <label for="jenis_user">Cetak Data User</label>
                     <select name="jenis_user" id="jenis_user" class="form-control" required>
                        <option value="">-- Pilih Data User --</option>
                        <option value="all">Semua User</option>
                        <option value="admin">Data Admin</option>
                        <option value="customer">Data Customer</option>
                     </select>
                  </div>
                  <button type="submit" class="btn btn-primary">Cetak</button>
                </div>
            </form>
         </div>
      </div>
   </div>

 

@endsection

