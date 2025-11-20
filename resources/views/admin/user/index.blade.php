@extends('templates.app')

@section('content')
    <div class="container mt-5">
        <h1>Daftar Pengguna</h1>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3">Tambah Staff</a>
        <a href="{{ route('admin.users.export') }}" class="btn btn-primary me-2 mb-3">Export data</a>
        <a href="{{ route('admin.users.trash') }}" class="btn btn-secondary me-2 mb-3">Sampah User</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <table class="table table-bordered" id="usersTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

{{-- mengisi stack dari template --}}
@push('script')
    <script>
        $(function(){
            $('#usersTable').DataTable({
            processing: true,
            // data untuk datatables di proses secara serverside (Controller)
            serverSide: true,
            // routing menuju fungsi yang memproses data untuk datatables
            ajax: '{!! route('admin.users.datatables') !!}',
            // urutan column (td), pastikan sesuai dengan th
            // data : 'nama' -> nama diambil dari rawColmn dika addColumn, atau field dari model fillable
            columns: [
                {data: 'id', name: 'id', orderable: false, searchable: false},
                {data: 'name', name: 'name', orderable: false, searchable: false},
                {data: 'email', name: 'email', orderable: false, searchable: false},
                {data: 'role_badge', name: 'role_badge', orderable: false, searchable: false},
                {data: 'action', name: 'action'},
            ]
              });
        });
    </script>
@endpush
