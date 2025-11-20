@extends('templates.app')

@section('content')
    <div class="mt-5 w-75 d-block m-auto">
        @if (Session::get('failed'))
            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
        @endif

        <div class="card w-75 mx-auto my-5 p-4">
            <h5 class="text-center my-3">Buat data film</h5>
            <form action="{{ route('admin.movies.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="title" class="form-label">Judul Film</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                            name="title">
                        @error('title')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-6">
                        <label for="genre" class="form-label">Genre</label>
                        <input type="text" class="form-control @error('genre') is-invalid @enderror" id="genre"
                            name="genre" placeholder="Romantis, Comedy">
                        @error('genre')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="row mb-3">
                <div class="col-6">
                    <label for="director" class="form-label">Sutradara</label>
                    <input type="text" class="form-control @error('director') is-invalid @enderror" id="director"
                        name="director">
                    @error('director')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="duration" class="form-label">Durasi</label>
                    <input type="time" class="form-control @error('duration') is-invalid @enderror" id="duration"
                        name="duration">
                    @error('duration')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                </div>
                <div class="row mb-3">
                <div class="col-6">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                        cols="30" rows="5"></textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="poster" class="form-label">Poster</label>
                    <input type="file" class="form-control @error('poster') is-invalid @enderror" id="poster"
                        name="poster">
                    @error('poster')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                </div>
                <div class="row mb-3">
                <div class="col-6">
                    <label for="age_rating" class="form-label">Rating Usia</label>
                    <input type="number" class="form-control @error('age_rating') is-invalid @enderror" id="age_rating"
                        name="age_rating">
                    @error('age_rating')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                </div>
                <div class="row mb-3">
                    <label for="description" class="form-label">Sipnosis</label>
                    <textarea name="description" id="description" rows="10"
                        class="form-control @error('age_rating') is-invalid @enderror"></textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Buat</button>
            </form>
        </div>
    </div>
@endsection
