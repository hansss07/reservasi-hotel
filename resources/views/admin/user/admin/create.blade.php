@extends('admin.index')

@section('content')

<!-- contentAwal -->

 <div class="container-fluid">
   <div class="row">
      <div class="col-12">
         <div class="card">
            <form action="{{ route('admin.user.admin.store') }}" method="post" enctype="multipart/form-data">
             @csrf

             <div class="card-body">
               <h4 class="card-title"> {{ $title }} </h4>
               <div class="row">
                  <div class="col-md-8">
                     <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" class="form-control
                        @error('nama') is-invalid @enderror" placeholder="Masukkan Nama" required>
                        @error('nama')
                        <span class="invalid-feedback alert-danger" role="alert">
                           {{ $message }}
                        </span> 
                        @enderror
                     </div>

                     <div class="form-group">
                        <label>Email</label>
                        <input type="text" name="email" value="{{ old('email') }}" class="form-control
                        @error('nama') is-invalid @enderror" placeholder="Masukkan Email" required>
                        @error('nama')
                        <span class="invalid-feedback alert-danger" role="alert">
                           {{ $message }}
                        </span> 
                        @enderror
                     </div>

                     <div class="form-group">     
                        <input type="text" onkeypress="return hanyaAngka(event)" name="hp" value="{{ old('hp') }}" class="form-control
                         @error('hp') is-invalid @enderror" placeholder="Masukkan Nomor HP" required>
                         @error('hp')
                        <span class="invalid-feedback alert-danger" role="alert">
                            {{ $message }}
                        </span> 
                        @enderror
                     </div>

                     <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" value="{{ old('password') }}" class="form-control
                        @error('password') is-invalid @enderror" placeholder="Masukkan Password">
                        @error('password')
                        <span class="invalid-feedback alert-danger" role="alert">
                           {{ $message }}
                        </span> 
                        @enderror
                     </div>

                     <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password">
                     </div>

             <div class="border-top">
               <div class="card-body">
                  <button type="submit" class="btn btn-primary">Simpan</button>
                   <a href="{{ route('admin.user.admin.index') }}">
                  <button type="button" class="btn btn-secondary">Kembali</button>
                  </a>
               </div>
             </div>
            </form> 
         </div>
      </div>
   </div>
 </div>
@endsection

