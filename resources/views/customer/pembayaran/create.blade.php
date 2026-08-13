@extends('customer.index')

@section('content')
<div class="container">
    <h1>Pembayaran Kamar</h1>
    <form action="{{ route('pembayaran.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id_reservasi" value="{{ $reservasi->id }}">

        <div class="form-group">
            <label for="nama_customer">Nama Customer</label>
            <input type="text" class="form-control" id="nama_customer" value="{{ $reservasi->user->nama }}" readonly>
        </div>

        <div class="form-group">
            <label>Metode Pembayaran</label>
            <select name="metode_pembayaran" class="form-control @error('metode_pembayaran') is-invalid @enderror">
                <option value="" {{ old('metode_pembayaran') == '' ? 'selected' : '' }}> - Pilih Metode Pembayaran - </option>
                <option value="bank" {{ old('metode_pembayaran') == 'bank' ? 'selected' : '' }}> Bank Transfer</option>
                <option value="e-wallet" {{ old('metode_pembayaran') == 'e-wallet' ? 'selected' : '' }}> E-wallet</option>
                <option value="alfamart" {{ old('metode_pembayaran') == 'alfamart' ? 'selected' : '' }}> Alfamart</option>
            </select>
            @error('status')
            <span class="invalid-feedback alert-danger" role="alert">
                {{ $message }}
            </span>
            @enderror
        </div>

        <div class="form-group">
            <label for="jumlah_pembayaran">Jumlah Pembayaran</label>
            <input type="number" class="form-control @error('jumlah_pembayaran') is-invalid @enderror" name="jumlah_pembayaran" id="jumlah_pembayaran"
             value="{{ $reservasi->total_harga }}" min="1" required>
            @error('jumlah_pembayaran')
            <span class="invalid-feedback alert-danger" role="alert">
                {{ $message }}
            </span>
            @enderror
        </div>

        <div class="form-group">
            <label for="tgl_pembayaran">Tanggal Pembayaran</label>
            <input type="date" class="form-control @error('tgl_pembayaran') is-invalid @enderror" name="tgl_pembayaran" id="tgl_pembayaran" required>
            @error('tgl_pembayaran')
            <span class="invalid-feedback alert-danger" role="alert">
                {{ $message }}
            </span>
            @enderror
        </div>

        <div class="form-group">
            <label for="bukti_pembayaran">Bukti Pembayaran</label>
            <input type="file" class="form-control @error('bukti_pembayaran') is-invalid @enderror" name="bukti_pembayaran" id="bukti_pembayaran">
            @error('bukti_pembayaran')
            <span class="invalid-feedback alert-danger" role="alert">
                {{ $message }}
            </span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary mt-3">Kirim Pembayaran</button>
        <a href="{{ route('customer.reservasi.index') }}">
            <button type="button" class="btn btn-secondary mt-3">Kembali</button>
        </a>
    </form>
</div>
@endsection