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
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Pesan</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($pesan as $p)
                        <tr>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->email }}</td>
                            <td>{{ $p->pesan }}</td>
                            <td>
                                <a href="{{ route('admin.pesan.show', $p->id) }}" class="btn btn-success">Tanggapi</a>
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