@extends('admin.index')

@section('content')


<!-- contentAwal -->
<div class = "row">
    <div class="col-12">
    <a href="{{ route('admin.kamar.tambah') }}">
            <button type="button" class="btn btn-primary mb-2"><i class="fas fa-plus"></i>Tambah Kamar</button>
    </a>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"> {{ $title }} </h5>
                <div class="table-responsive">
                    <table id="zero_config" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Kamar</th>
                                <th>Type Kamar</th>
                                <th>Foto Kamar</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Deskripsi Kamar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($kamar as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->nomor_kamar }}</td>
                                <td>{{ ucfirst($data->type_kamar) }}</td>
                                <td>
                                     @if ($data->foto)
                                     <img src="{{ asset('storage/' . $data->foto) }}" alt="Foto Kamar" class="img-thumbnail mt-2" width="700">
                                    @else
                                    Tidak Ada Foto
                                    @endif
                                </td>
                                <td> Rp. {{ number_format($data->harga, 0, ',', '.') }} </td> 
                                <td>{{ ucfirst($data->status) }}</td>
                                <td>{{ $data->deskripsi }}</td>
                                    <td> 
                                        <a href="{{ route('kamar.edit', $data->id) }}" title="Ubah Data">
                                            <button type="button" class="btn btn-cyan btn-sm"><i class="far fa-edit"></i>Ubah</button>
                                        </a><br>
                                        <form method="POST" action="{{ route('kamar.destroy', $data) }}" 
                                            style="display:inline-block;"> 
                                        @method('delete') 
                                        @csrf 
                                        <button type="submit" class="btn btn-danger btn-sm show_confirm" 
                                            data-konf-delete="{{ $data->nomor_kamar }}" title='Hapus Data'> 
                                         <i class="fas fa-trash"></i> Hapus</button> 
                                        </form> 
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