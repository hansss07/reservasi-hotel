@extends('customer.index')

@section('content')


<!-- contentAwal -->
<div class = "row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"> {{ $title }} </h5>
                <div class="table-responsive">
                  @if($reservasis->isEmpty())
                  <p>Anda belum memiliki reservasi.</p>
                  @else
                  <table id="zero_config" class="table table-striped table-bordered">
                     <thead>
                        <tr>
                           <th>Nomor Kamar</th>
                           <th>Tipe Kamar</th>
                           <th>Harga Per-Hari</th>
                           <th>Tanggal Check-in</th>
                           <th>Tanggal Check-out</th>
                           <th>Total Harga</th>
                           <th>Status</th>
                           <th>Aksi</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach($reservasis as $data)
                        <tr>
                           <td>{{ $data->kamar->nomor_kamar }}</td>
                           <td>{{ $data->kamar->type_kamar }}</td>
                           <td>Rp {{ number_format($data->kamar->harga, 0, ',', '.') }}</td>
                           <td>{{ $data->tgl_check_in }}</td>
                           <td>{{ $data->tgl_check_out }}</td>
                           <td>Rp {{ number_format($data->total_harga, 0, ',', '.') }}</td>
                           <td>
                              @if($data->status == 'pending')
                                 <span class="badge bg-warning text-dark">Pending</span>
                              @elseif($data->status == 'dikonfirmasi')
                                 <span class="badge bg-info text-white">Dikonfirmasi</span>
                              @elseif($data->status == 'selesai')
                                 <span class="badge bg-success">Selesai</span>
                              @elseif($data->status == 'dibatalkan')
                                 <span class="badge bg-danger">Dibatalkan</span>
                              @endif
                           </td>
                           <td>
                              @if ($data->status == 'pending')
                                 <!-- Tombol untuk aksi bayar dan batal jika status masih pending -->
                                 <a href="{{ route('pembayaran.bayar', $data->id) }}" class="btn btn-success">Bayar</a><br>
                                 <form method="POST" action="{{ route('reservasi.batalreservasi', $data->id) }}" 
                                    style="display:inline-block;"> 
                                    @method('delete') 
                                    @csrf 
                                    <button type="submit" class="btn btn-danger btn-sm show_confirm" 
                                    data-konf-delete="{{ $data->kamar->nomor_kamar }}" title='Hapus Data'> 
                                    <i class="fas fa-trash"></i> Batal</button> 
                                 </form>
                              @elseif ($data->status == 'dibatalkan')
                                 <form method="POST" action="{{ route('customer.reservasi.destroy', $data->id) }}" style="display:inline-block;"> 
                                    @method('delete') 
                                       @csrf 
                                    <button type="submit" class="btn btn-danger btn-sm show_confirm" 
                                       data-konf-delete="{{ $data->kamar->nomor_kamar }}" title='Hapus Data'> 
                                    <i class="fas fa-trash"></i> Hapus</button> 
                                 </form>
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
<!-- contentAkhir -->
@endsection