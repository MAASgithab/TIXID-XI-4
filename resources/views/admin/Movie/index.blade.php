@extends('templates.app')
@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <div class="container mt-5">
        @if (Session::get('failed'))
            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.movies.export') }}" class="btn btn-primary me-2">Export data</a>
            <a href="{{ route('admin.movies.create') }}" class="btn btn-success">Tambah data</a>
            <a href="{{ route('admin.movies.trash') }}" class="btn btn-secondary ms-2">Sampah Film</a>
        </div>
        <h5 class="mt-3">data film</h5>
        <table class="table table-bordered" id="moviesTable">
            {{-- buat header tabel --}}
            <tr>
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Aksi</th>
            </tr>
            @foreach ($movies as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $item->poster) }}" width="128" alt="">
                    </td>
                    <td>{{ $item->title }}</td>
                    <td class="d-flex justify-content-center">
                        <button class="btn btn-secondary me-2" onclick="showModal({{ $item }})">Detail</button>
                        <a href="{{ route('admin.movies.edit', $item->id) }}" class="btn btn-primary me-2">edit</a>
                        <form action="{{ route('admin.movies.delete', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger me-2"
                                onclick="return confirm('yakin ingin menghapus film ini?');">hapus</button>
                        </form>
                        @if ($item['actived'] == 1)
                            <a href="" class="btn btn-warning me-2">non-aktif</a>
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
        <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Film</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modalDetailBody">
                        ...
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- mengisi stack dari template --}}
@push('script')
    <script>
        function showModal(item) {
            // console.log(item);
            let image = "{{ asset('storage/') }}" + "/" + item.poster;
            // backtip `` : memuat string yang bisa di enter
            let content = `
            <div class="d-block mx-auto my-2">
                <img src="${image}" width="120">
            </div> <ol>
            <li>judul : ${item.title}</li>
            <li>durasi : ${item.duration}</li>
            <li>genre : ${item.genre}</li>
            <li>sutradara : ${item.director}</li>
            <li>rating usia : <span class="badge badge-danger"> ${item.age_rating} + </span></li>
            <li>sinopsis : ${item.description}</li>
            </ol>
            `;
            // memanggil variable pada tanda `` pake ${}
            // memanggil element html yang akan disimpan konten diatas -> document.querySelector
            // innerHTML -> mengisi konten html

            document.querySelector("#modalDetailBody").innerHTML = content;
            // munculin modal
            new bootstrap.Modal(document.querySelector("#modalDetail")).show();
        }
        $(function() {
            $('#moviesTable').DataTable({
                processing: true,
                // data untuk datatables di proses secara serverside (Controller)
                serverSide: true,
                // routing menuju fungsi yang memproses data untuk datatables
                ajax: '{!! route('admin.movies.datatables') !!}',
                // urutan column (td), pastikan sesuai dengan th
                // data : 'nama' -> nama diambil dari rawColmn dika addColumn, atau field dari model fillable
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'poster_img',
                        name: 'poster_img',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'title',
                        name: 'title',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'actived_badge',
                        name: 'actived_badge',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ]
            });
        });
    </script>
@endpush
