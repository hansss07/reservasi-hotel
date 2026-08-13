@extends('customer.index')

@section('content')

<!-- Content awal -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Daftar Pembayaran</h5>
                <div class="table-responsive">
                    @if($pembayaran->isEmpty())
                        <p>Anda belum memiliki pembayaran yang tercatat.</p>
                    @else
                        <table id="zero_config" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Nomor Reservasi</th>
                                    <th>Nomor Kamar</th>
                                    <th>Metode Pembayaran</th>
                                    <th>Jumlah Pembayaran</th>
                                    <th>Tanggal Pembayaran</th>
                                    <th>Status Pembayaran</th>
                                    <th>Bukti Pembayaran</th>
                                </tr>
                            </thead>
                             <tbody>
                                @foreach($pembayaran as $data)
                                    <tr>
                                        <td>{{ $data->reservasi->id }}</td>
                                        <td>{{ $data->reservasi->kamar->nomor_kamar }}</td>
                                        <td>{{ ucfirst($data->metode_pembayaran) }}</td>
                                        <td>Rp {{ number_format($data->jumlah_pembayaran, 0, ',', '.') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($data->tgl_pembayaran)->format('d-m-Y') }}</td>
                                        <td>
                                            @if($data->status_pembayaran == 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @elseif($data->status_pembayaran == 'berhasil')
                                                <span class="badge bg-success">Berhasil</span>
                                            @elseif($data->status_pembayaran == 'gagal')
                                                <span class="badge bg-danger">Gagal</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($data->bukti_pembayaran)
                                                <!-- Thumbnail bukti pembayaran -->
                                                <a href="{{ asset('storage/' . $data->bukti_pembayaran) }}" target="_blank">
                                                    <img src="{{ asset('storage/' . $data->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="img-thumbnail" width="100">
                                                </a>
                                            @else
                                                <span class="text-muted">Tidak ada bukti</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Content akhir -->

@endsection
