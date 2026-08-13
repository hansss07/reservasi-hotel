@extends('customer.index')

@section('content')

<!-- contentAwal -->

 <div class="container-fluid">
   <div class="row">
      <div class="col-12">
         <div class="card">
             <div class="card-body">
               <h4 class="card-title"> {{ $title }} </h4>
               <div class="row">
                  <div class="col-md-8">
                    <div class="form-group mb-3">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" id="nama" value="{{ $user->nama }}" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" value="{{ $user->email }}" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label for="hp">No HP</label>
                        <input type="text" class="form-control" id="hp" value="{{ $user->hp }}" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label for="role">Role</label>
                        <input type="text" class="form-control" id="role" value="{{ $user->role }}" readonly>
                    </div>
                    <div class="text-left mt-4">
                        <a href="{{ route('customer.profil.edit') }}" class="btn btn-primary">Edit Profil</a>
                        <a href="{{ route('customer.dashboard') }}" class="btn btn-dark">Kembali</a>
                    </div>
                  </div>
               </div>   
             </div>
         </div>
      </div>
   </div>
 </div>
 

@endsection

