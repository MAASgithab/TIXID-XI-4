@extends('templates.app')

@section('content')
@if (Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show alert-top-right" role="alert">
        {{ Session::get('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
    <div class="container mt-3">
        @if (Session::get('failed'))
            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
        @endif
        <div class="d-flex justify-content-end mb-3 mt-4">
            <a href="{{ route('admin.cinemas.create') }}" class="btn btn-success">tambah data</a>
            <a href="{{ route('admin.cinemas.export') }}" class="btn btn-primary me-2">Export data</a>
            <a href="{{ route('admin.cinemas.trash') }}" class="btn btn-secondary me-2">Sampah Bioskop</a>
        </div>
        <h5>data bioskop</h5>
        <table class="table my-3 table-bordered" id="cinemasTable">
            <thead>
                <tr>
                    <th></th>
                    <th class="text-center">Nama Bioskop</th>
                    <th class="text-center">Lokasi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

{{-- mengisi stack dari template --}}
@push('script')
    <script>
        $(function(){
            $('#cinemasTable').DataTable({
            processing: true,
            // data untuk datatables di proses secara serverside (Controller)
            serverSide: true,
            // routing menuju fungsi yang memproses data untuk datatables
            ajax: '{!! route('admin.cinemas.datatables') !!}',
            // urutan column (td), pastikan sesuai dengan th
            // data : 'nama' -> nama diambil dari rawColmn dika addColumn, atau field dari model fillable
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'name', name: 'name', orderable: false, searchable: false},
                {data: 'location', name: 'location', orderable: false, searchable: false},
                {data: 'action', name: 'action'},
            ]
              });
        });
    </script>
@endpush
