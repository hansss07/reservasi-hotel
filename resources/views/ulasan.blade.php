@extends('layouts.utama')

@section('container')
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
                            <th>Pesan</th>
                            <th>Tanggapan</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($pesan as $p)
                        <tr>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->pesan }}</td>
                            <td>
                                @if ($p->tanggapan)
                                    {{ $p->tanggapan }}
                                @else
                                    <span class="text-muted">Belum ada Tanggapan</span>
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

@endsection
