@extends('templates.app')

@section('content')
    <div class="container mt-5">
        <h5>Data Promo</h5>
        <div class="d-flex justify-content-end mb-3">

            <a href="{{ route('staff.promos.create') }}" class="btn btn-success me-2">Tambah Promo</a>
            <a href="{{ route('staff.promos.export') }}" class="btn btn-primary me-2">Export data</a>
            <a href="{{ route('staff.promos.trash') }}" class="btn btn-secondary">Sampah Promo</a>
        </div>

        <table class="table table-bordered" id="promosTable">
            <thead class="table-dark">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Kode Promo</th>
                    <th scope="col">Jenis Promo</th>
                    <th scope="col">Diskon</th>
                    <th scope="col">Berlaku Sampai</th>
                    <th scope="col" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

{{-- mengisi stack dari template --}}
@push('script')
    <script>
        $(function(){
            $('#promosTable').DataTable({
            processing: true,
            // data untuk datatables di proses secara serverside (Controller)
            serverSide: true,
            // routing menuju fungsi yang memproses data untuk datatables
            ajax: '{!! route('staff.promos.datatables') !!}',
            // urutan column (td), pastikan sesuai dengan th
            // data : 'nama' -> nama diambil dari rawColmn dika addColumn, atau field dari model fillable
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'promo_code', name: 'promo_code', orderable: false, searchable: false},
                {data: 'type', name: 'type', orderable: false, searchable: false},
                {data: 'discount', name: 'discount', orderable: false, searchable: false},
                {data: 'valid_until_formatted', name: 'valid_until_formatted', orderable: false, searchable: false},
                {data: 'action', name: 'action'},
            ]
              });
        });
    </script>
@endpush
