@extends('customer.index')

@section('content')
<div class="container">
    <h1>Daftar Kamar Tersedia</h1>

    <!-- Filter Type Kamar -->
    <form action="{{ route('customer.kamar.index') }}" method="GET" class="mb-4">
        <div class="form-group">
            <label for="type_kamar">Filter Berdasarkan Tipe Kamar:</label>
            <select name="type_kamar" id="type_kamar" class="form-control">
                <option value="">Semua Tipe</option>
                @foreach ($types as $type)
                    <option value="{{ $type }}" {{ request('type_kamar') == $type ? 'selected' : '' }}>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    <!-- Daftar Kamar -->
    <div class="row">
        @forelse ($kamarTersedia as $kamar)
            <div class="col-md-4">
                <div class="card mb-4">
                    @if ($kamar->foto)
                        <img src="{{ asset('storage/' . $kamar->foto) }}" class="card-img-top" alt="Foto Kamar">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">Kamar No: {{ $kamar->nomor_kamar }}</h5>
                        <p class="card-text">Type Kamar :{{ $kamar->type_kamar }}</p>
                        <p class="card-text">Harga Kamar : Rp{{ number_format($kamar->harga, 0, ',', '.') }}</p>
                        <p class="card-text">{{ $kamar->deskripsi }}</p>
                        <form action="{{ route('customer.reservasi.create', ['id_kamar' => $kamar->id]) }}" method="GET">
                            @csrf
                            <input type="hidden" name="kamar_id" value="{{ $kamar->id }}">
                            <button type="submit" class="btn btn-primary">Pesan Kamar</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">Tidak ada kamar yang tersedia untuk tipe yang dipilih.</p>
        @endforelse
    </div>
</div>
@endsection