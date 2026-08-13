@extends('customer.index')

@section('content')
<div class="container">
    <h1>Reservasi Kamar</h1>
    <form action="{{ route('reservasi.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id_kamar" value="{{ $kamar->id }}">

        <div class="form-group">
            <label for="nomor_kamar" class="form-label">Nomor Kamar</label>
            <input type="text" id="nomor_kamar" class="form-control" value="{{ $kamar->nomor_kamar }}" disabled>
        </div>

        <div class="form-group">
            <label for="type_kamar" class="form-label">Tipe Kamar</label>
            <input type="text" id="type_kamar" class="form-control" value="{{ $kamar->type_kamar }}" disabled>
        </div>

        <div class="form-group">
            <label for="harga" class="form-label">Harga Kamar</label>
            <input type="text" id="harga" class="form-control" value="Rp {{ number_format($kamar->harga, 0, ',', '.') }}" disabled>
        </div>

        <div class="form-group">
            <label for="tgl_check_in" class="form-label">Tanggal Check-in</label>
            <input type="date" id="tgl_check_in" name="tgl_check_in" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="tgl_check_out" class="form-label">Tanggal Check-out</label>
            <input type="date" id="tgl_check_out" name="tgl_check_out" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success mt-3">Konfirmasi Reservasi</button>
        <a href="{{ route('customer.kamar.index') }}">
            <button type="button" class="btn btn-secondary mt-3">Kembali</button>
        </a>
    </form>
</div>>
@endsection