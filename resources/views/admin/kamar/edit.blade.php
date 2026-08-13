@extends('admin.index')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <form action="{{ route('kamar.update', $kamar->id) }}" method="post" enctype="multipart/form-data">
                    @method('put')
                    @csrf
                    <div class="card-body">
                        <h4 class="card-title"> {{$title}} </h4>
                        
                        <div class="form-group">
                        <label>Nomor Kamar</label>
                        <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar') }}" class="form-control
                        @error('nomor_kamar') is-invalid @enderror" placeholder="Masukkan Nomor Kamar">
                        @error('nomor_kamar')
                        <span class="invalid-feedback alert-danger" role="alert">
                           {{ $message }}
                        </span> 
                        @enderror
                     </div>

                     <div class="form-group">
                        <label>Type Kamar</label>
                        <select name="type_kamar" class="form-control @error('type_kamar') is-invalid @enderror">
                         <option value="" {{ old('type_kamar') == '' ? 'selected' : '' }}> - Pilih Type Kamar - </option>
                         <option value="single" {{ old('type_kamar') == 'single' ? 'selected' : '' }}> Single</option>
                         <option value="double" {{ old('type_kamar') == 'double' ? 'selected' : '' }}> Double</option>
                         <option value="suite" {{ old('type_kamar') == 'suite' ? 'selected' : '' }}> Suite</option>
                        </select>
                        @error('type_kamar') 
                        <span class="invalid-feedback alert-danger" role="alert">
                           {{ $message }}
                        </span> 
                        @enderror
                     </div>

                     <div class="form-group">
                        <label>Harga</label>
                        <input type="text" onkeypress="return hanyaAngka(event)" name="harga" value="{{ old('harga') }}" class="form-control
                        @error('harga') is-invalid @enderror" placeholder="Masukkan Harga Kamar">
                        @error('harga')
                        <span class="invalid-feedback alert-danger" role="alert">
                           {{ $message }}
                        </span> 
                        @enderror
                     </div>

                     <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror">
                         <option value="" {{ old('status') == '' ? 'selected' : '' }}> - Pilih Status Kamar - </option>
                         <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}> Tersedia</option>
                         <option value="sudah dipesan" {{ old('status') == 'sudah dipesan' ? 'selected' : '' }}> Sudah Dipesan</option>
                         <option value="perbaikan" {{ old('status') == 'perbaikan' ? 'selected' : '' }}> Perbaikan</option>
                        </select>
                        @error('role')
                        <span class="invalid-feedback alert-danger" role="alert">
                            {{ $message }}
                        </span>
                        @enderror
                     </div>

                     <div class="form-group">
                        <label>Deskripsi Kamar</label>
                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Masukkan Deskripsi Kamar">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                        <span class="invalid-feedback alert-danger" role="alert">
                            {{ $message }}
                        </span>
                        @enderror
                     </div>

                     <div class="form-group">
                        <input type="file" name="foto" value="{{ old('foto') }}" class="form-control
                        @error('foto') is-invalid @enderror">
                        @error('foto')
                        <span class="invalid-feedback alert-danger" role="alert">
                           {{ $message }}
                        </span> 
                        @enderror
                        @if ($kamar->foto)
                        <img src="{{ asset('storage/' . $kamar->foto) }}" class="img-thumbnail mt-2" width="150">
                        @endif
                     </div>
                        <div class="border-top mt-4">
                            <div class="card-body">
                                <button type="submit" class="btn btn-primary">Perbaharui</button>
                                <a href="{{ route('admin.kamar.index') }}">
                                    <button type="button" class="btn btn-secondary">Kembali</button>
                                </a>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection