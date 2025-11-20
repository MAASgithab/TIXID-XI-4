@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            {{-- modal add untukk memunculkan modal --}}
            <a href="{{ route('staff.schedule.trash') }}" class="btn btn-secondary me-2">Sampah Jadwal</a>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah Jadwal</button>
        </div>
        <h3 class="my-3">
            jadwal tayang
        </h3>
        <table class="table table-bordered" id="schedulesTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Bioskop</th>
                    <th>Film</th>
                    <th>Harga</th>
                    <th>Jam Tayang</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>

        <div class="modal fade" id="modalAdd" tabindex="-1" aria-labelledby="modalAddLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalAddLabel">Tambah Data Jadwal</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    @if (Session::get('success'))
                        <div class="alert alert-success my-3">
                            {{ Session::get('success') }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('staff.schedule.store') }}">
                        @csrf
                        <div class="modal-body">

                            <div class="mb-3">
                                <label for="cinema_id" class="col-form-label">Bioskop</label>
                                <select name="cinema_id" class="form-select @error('cinema_id') is-invalid @enderror"
                                    id="cinema_id">
                                    <option disabled hidden selected>Plih bioskop</option>
                                    @foreach ($cinemas as $cinema)
                                        <option value="{{ $cinema['id'] }}">{{ $cinema['name'] }}</option>
                                    @endforeach
                                </select>
                                @error('cinema_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="movie_id" class="col-form-label">film</label>
                                <select name="movie_id" class="form-select @error('movie_id') is-invalid @enderror"
                                    id="movie_id">
                                    <option disabled hidden selected>pilih film</option>
                                    @foreach ($movies as $movie)
                                        <option value="{{ $movie['id'] }}">{{ $movie['title'] }}</option>
                                    @endforeach
                                </select>
                                @error('movie_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="price" class="col-form-label">Harga Tiket :</label>
                                <input name="price" type="number"
                                    class="form-control @error('price') is-invalid @enderror" id="price">
                                @if ($errors->has('price'))
                                    <small class="text-danger">{{ $errors->first('price') }}</small>
                                @endif
                            </div>
                            <div class="mb-3">
                                <label for="show_time" class="col-form-label">Jam Tayang :</label>
                                @if ($errors->has('hours.*'))
                                    <br>
                                    <small class="text-danger">{{ $errors->first('hours.*') }}</small>
                                @endif
                                <input type="time" name="hours[]"
                                    class="form-control @if ($errors->has('hours.*') || $errors->has('hours')) is-invalid @endif" id="show_time">
                                {{-- sedia kan tempat konten tambahan --}}
                                <div id="additonalInput"></div>
                                <span class="text-primary mt-3" style="cursor: pointer" onclick="addInput()">+ tambah
                                    jam</span>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('script')
    <script>
        $(function(){
            $('#schedulesTable').DataTable({
            processing: true,
            // data untuk datatables di proses secara serverside (Controller)
            serverSide: true,
            // routing menuju fungsi yang memproses data untuk datatables
            ajax: '{!! route('staff.schedule.datatables') !!}',
            // urutan column (td), pastikan sesuai dengan th
            // data : 'nama' -> nama diambil dari rawColmn dika addColumn, atau field dari model fillable
            columns: [
                // searchable untuk pencarian di kolom tersebut
                // orderable untuk sorting di kolom tersebut
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'cinema_name', name: 'cinema_name', orderable: false, searchable: false},
                {data: 'movie_title', name: 'movie_title', orderable: false, searchable: false},
                {data: 'price', name: 'price', orderable: false, searchable: false},
                {data: 'hours_list', name: 'hours_list', orderable: false, searchable: false},
                {data: 'action', name: 'action'},
            ]
              });
        });

        function addInput() {
            let content = `<input type="time" name="hours[]" class="form-control my-2">`;
            // tempat content akan di tmapahkan
            let wrap = document.querySelector("#additonalInput");
            // gunakan += untuk menambahkan konten
            wrap.innerHTML += content;
        }
    </script>
    @if ($errors->any())
        <script>
            let modalAdd = document.querySelector('#modalAdd');
            return new bootstrap.Modal(modalAdd).show();
            @endif
        </script>
    @endpush
