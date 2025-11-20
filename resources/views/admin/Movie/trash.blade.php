@extends('templates.app')

@section('content')
<div class="container">
    @if (Session::get('success'))
    <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <div class="d-flex justify-content-end">
        <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
    <h3 class="my-3">
        Data Sampah Film
    </h3>
    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Poster</th>
            <th>Judul Film</th>
            <th>Genre</th>
            <th>Sutradara</th>
            <th>Durasi</th>
            <th>Aksi</th>
        </tr>
        @foreach ($moviesTrash as $key => $movie)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>
                    <img src="{{ asset('storage/' . $movie->poster) }}" width="128" alt="Poster">
                </td>
                <td>{{ $movie->title }}</td>
                <td>{{ $movie->genre }}</td>
                <td>{{ $movie->director }}</td>
                <td>{{ $movie->duration }}</td>
                <td class="d-flex align-items-center">
                    <form action="{{ route('admin.movies.restore', $movie->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success ms-2">Kembalikan</button>
                    </form>
                    <form action="{{ route('admin.movies.delete_permanent', $movie->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger ms-2">Hapus Permanen</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</div>
@endsection
