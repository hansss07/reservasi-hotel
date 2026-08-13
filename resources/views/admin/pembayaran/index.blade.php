@extends('admin.index')

@section('content')


<!-- contentAwal -->
<div class = "row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"> {{ $title }} </h5>
                <div class="table-responsive">
                    <table id="zero_config" class="table table-striped table-bordered">
                        <thead>
                        <tr>
                            <th>No </th>
                            <th>Nama Customer</th>
                            <th>Nomor Kamar</th>
                            <th>Metode Pembayaran</th>
                            <th>Jumlah Pembayaran</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Status Pembayaran</th>
                            <th>Bukti Pembayaran</th> 
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($pembayaran as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $data->reservasi->user->nama }}</td> <!-- Nama customer -->
                            <td>{{ $data->reservasi->kamar->nomor_kamar }}</td> <!-- Nomor kamar -->
                            <td>{{ ucfirst($data->metode_pembayaran) }}</td> <!-- Metode pembayaran -->
                            <td>Rp {{ number_format($data->jumlah_pembayaran, 0, ',', '.') }}</td> <!-- Jumlah pembayaran -->
                            <td>{{ \Carbon\Carbon::parse($data->tgl_pembayaran)->format('d M Y') }}</td> <!-- Tanggal pembayaran -->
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
                            <td>
                                 @if($data->status_pembayaran == 'pending')
                                    <!-- Tombol konfirmasi pembayaran -->
                                    <form action="{{ route('admin.pembayaran.konfirmasi', $data->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success btn-sm">
                                            Konfirmasi
                                        </button>
                                    </form>
                                
                                    <!-- Tombol batalkan pembayaran -->
                                    <form action="{{ route('admin.pembayaran.batal', $data->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Batalkan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">Tidak Ada Aksi</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>  
                </div>    
            </div>
         </div>
    </div>         
</div>
<!-- contentAkhir -->
@endsection