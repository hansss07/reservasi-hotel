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
                            <th>Nama Customer</th>
                            <th>Nomor Kamar</th>
                            <th>Tipe Kamar</th>
                            <th>Tanggal Check-in</th>
                            <th>Tanggal Check-out</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($reservasis as $data)
                        <tr>
                            <td>{{ $data->user->nama }}</td>
                            <td>{{ $data->kamar->nomor_kamar }}</td>
                            <td>{{ $data->kamar->type_kamar }}</td>
                            <td>{{ $data->tgl_check_in }}</td>
                            <td>{{ $data->tgl_check_out }}</td>
                            <td>{{ ucfirst($data->status) }}</td>
                            <td>
                                @if($data->status == 'pending')
                                <form action="{{ route('admin.reservasi.konfirmasi', $data->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-success">Konfirmasi</button>
                                </form>
                                <form action="{{ route('admin.reservasi.batal', $data->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-danger">Batalkan</button>
                                </form>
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