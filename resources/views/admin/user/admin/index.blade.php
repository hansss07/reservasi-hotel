@extends('admin.index')

@section('content')


<!-- contentAwal -->
<div class = "row">
    <div class="col-12">
    <a href="{{ route('admin.user.admin.create') }}">
            <button type="button" class="btn btn-primary mb-2"><i class="fas fa-plus"></i>Tambah Admin</button>
    </a>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"> {{ $title }} </h5>
                <div class="table-responsive">
                    <table id="zero_config" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No HP</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($admin as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->nama }}</td>
                                <td>{{ $data->email }}</td>
                                <td>{{ $data->hp }}</td>
                                <td>{{ $data->role }}</td>
                                <td> 
                                        <a href="{{ route('admin.user.admin.edit', $data->id) }}" title="Ubah Data">
                                            <button type="button" class="btn btn-cyan btn-sm"><i class="far fa-edit"></i>Ubah</button>
                                        </a><br>
                                        <form method="POST" action="{{ route('admin.user.admin.destroy', $data) }}" 
                                            style="display:inline-block;"> 
                                        @method('delete') 
                                        @csrf 
                                        <button type="submit" class="btn btn-danger btn-sm show_confirm" 
                                            data-konf-delete="{{ $data->nama }}" title='Hapus Data'> 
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