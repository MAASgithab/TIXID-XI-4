@extends('templates.app')

@section('content')
    <div class="container my-5">
        {{-- action nya kosong untuk diarahkan ke proses sama, get buat ngambil data --}}
        <form action="" method="GET">
            @csrf
            <div class="row">
                <div class="col-10">
                    <input type="text" name="search_movie" placeholder="Cari Film Anda..." class="form-control">
                </div>
                <div class="col-2">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </div>
        </form>
        <div class="mt-3 d-flex justify-content-center container gap-2">
            @foreach ($movies as $movie)
                {{-- card 1 --}}
                <div class="card shadow-sm" style="width: 15rem;">
                    <img src="{{ asset('storage/' . $movie->poster) }}" class="card-img-top" alt="{{ $movie->title }}" />
                    <div class="card-body" style="padding:0 !important;">
                        <p class="card-text text-center p-2">
                            <a href="{{ route('schedules.detail', $movie['id']) }}"
                                class=" btn card-text bg-primary text-warning text-center fw-bold w-100 mt-2"><b>Beli</b></a>
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
