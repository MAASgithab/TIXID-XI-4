{{-- memanggil file template --}}
@extends('templates.app')

{{-- mengisi yield --}}
@section('content')
    {{-- {{ Auth ::user()->name }} : untuk menampilkan username --}}
    {{-- Formatnya : {{ auth::user()->column_di_fillable }} --}}
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }} <b>Selamat Datang {{ Auth::user()->name }}</b></div>
    @endif
    @if (Session::get('logout'))
        <div class="alert alert-warning w-100">{{ Session::get('logout') }}</div>
    @endif
    <div class="dropdown">
        <button class="btn btn-light dropdown-toggle w-100 d-flex align-items-center" type="button" id="dropdownMenuButton"
            data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
            <i class="fa-solid fa-location-dot me-2"></i>Bogor
        </button>

        <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
        </ul>
    </div>

    <div id="carouselExampleIndicators" class="carousel slide" data-mdb-ride="carousel" data-mdb-carousel-init>
        <div class="carousel-indicators">
            <button type="button" data-mdb-target="#carouselExampleIndicators" data-mdb-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-mdb-target="#carouselExampleIndicators" data-mdb-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-mdb-target="#carouselExampleIndicators" data-mdb-slide-to="2"
                aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner mx-auto" style="width:80%;">
            <div class="carousel-item active">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTdBcgmgkPMqI9qFkrX5zXUJ2BYYzZF4FDj3g&s"
                    class="d-block mx-auto" style=" height: 400px;" alt="Wild Landscape" />
            </div>
            <div class="carousel-item">
                <img src="https://www.withashleyandco.com/wp-content/uploads/2021/04/luca-poster-scaled.jpeg" class="d-block mx-auto" style=" height: 400px;"
                    alt="Camera" />
            </div>
            <div class="carousel-item">
                <img src="https://tse1.mm.bing.net/th/id/OIP.M1qVOA1XSAPeLqvp4WTO4AHaKG?rs=1&pid=ImgDetMain&o=7&rm=3" class="d-block mx-auto" style=" height: 400px;"
                    alt="Exotic Fruits" />
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-mdb-target="#carouselExampleIndicators"
            data-mdb-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-mdb-target="#carouselExampleIndicators"
            data-mdb-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="d-flex justify-content-between container mt-4">
        <div class = "d-flex align-items-center gap-2">
            <i class="fa-solid fa-clapperboard"></i>
            <h5 class="mt-2">sedang tayang</h5>
        </div>
        <div>
            <a href="{{ route('home_movies') }}" class="btn btn-warning rounded-pill">semua <i class="fa-solid fa-angle-right"></i></a>
        </div>
    </div>

    <div class="d-flex gap-2 container">
        <button type="button" class="btn btn-outline-primary btn-rounded" data-mdb-ripple-init>Semua Film</button>
        <button type="button" class="btn btn-outline-secondary btn-rounded" data-mdb-ripple-init>XXI</button>
        <button type="button" class="btn btn-secondary btn-rounded" data-mdb-ripple-init>Cinepolis</button>
        <button type="button" class="btn btn-secondary btn-rounded" data-mdb-ripple-init>Imax</button>
    </div>

    <div class="mt-3 d-flex justify-content-center container gap-2">
        @foreach ($movies as $movie)
            {{-- card 1 --}}
            <div class="card shadow-sm" style="width: 15rem;">
                <img src="{{ asset('storage/' . $movie->poster) }}" class="card-img-top" alt="{{ $movie->title }}"  />
                <div class="card-body" style="padding:0 !important;">
                    <p class="card-text text-center p-2">
                    <a href="{{ route('schedules.detail' , $movie->id) }}" class=" btn card-text bg-primary text-warning text-center fw-bold w-100 mt-2"><b>Beli</b></a>
                    </p>
                </div>
            </div>
     @endforeach
    </div>


    <footer class="bg-body-tertiary text-center text-lg-start mt-4">
        <!-- Copyright -->
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
            © 2020 Copyright:
            <a class="text-body" href="">LKIndonesia Entertainment</a>
        </div>
        <!-- Copyright -->
    </footer>
@endsection
