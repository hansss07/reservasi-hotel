@extends('admin.index')

@section('content')
<div class="container">
    <h1>Pembayaran Kamar</h1>
    <form action="{{ route('admin.pesan.tanggapan', ['id' => $pesan->id]) }}" method="post">
        @csrf

        <div class="form-group">
            <label for="nama">Nama Customer</label>
            <input type="text" class="form-control" id="nama" value="{{ $pesan->nama }}" readonly>
        </div>

        <div class="form-group">
            <label for="email">Email Customer</label>
            <input type="text" class="form-control" id="email" value="{{ $pesan->email }}" readonly>
        </div>
        <div class="form-group">
            <label for="pesan">Isi Pesan</label>
            <textarea class="form-control" id="pesan" readonly>{{ $pesan->pesan }}</textarea>
        </div>

        <div class="form-group">
            <label>Tanggapan</label>
            <textarea name="tanggapan" class="form-control @error('tanggapan') is-invalid @enderror" placeholder="Masukkan Tanggapan">{{ old('tanggapan') }}</textarea>
            @error('tanggapan')
            <span class="invalid-feedback alert-danger" role="alert">
                {{ $message }}
            </span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary mt-3">Kirim Tanggapan</button>
        <a href="{{ route('admin.pesan.index') }}">
            <button type="button" class="btn btn-secondary mt-3">Kembali</button>
        </a>
    </form>
</div>
@endsection