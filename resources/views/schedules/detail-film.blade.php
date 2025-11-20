@extends('templates.app')

@section('content')
    <div class="container pt-5">
        <div class="w-75 d-flex justify-content-start mx-auto">
            {{-- Poster + Detail film --}}
            <div style=" width: 200px; height: 300px; overflow: hidden; position: absolute;">
                <img src="{{ asset('storage/' . $movie['poster']) }}" class="w-100" alt="">
            </div>
            <div class="mt-4" style="margin-left: 20rem;">
                <h5 class="fw-bold">{{ $movie['title'] }}</h5>
                <table class="table table-borderless table-sm">
                    <tr>
                        <td><b class="text-secondary">Genre</b></td>
                        <td class="ps-3">{{ $movie['genre'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Durasi</b></td>
                        <td class="ps-3">{{ $movie['duration'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Sutradara</b></td>
                        <td class="ps-3">{{ $movie['director'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Minimal Usia</b></td>
                        <td class="ps-3"><span class="badge bg-danger">{{ $movie['age_rating'] }}</span></td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Deskripsi</b></td>
                        <td class="ps-3">{{ $movie['description'] }}</td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="d-flex justify-content-center mt-4 flex-column align-items-center">
            {{-- logic untuk tab aktif --}}
            @php
            // ngambil request price, ngambil href = "?"
                if (request()->get('price')) {
                    // kalo ada request price, tab jadwal yg aktif
                    $activeTab = true;
                    // kalo price nya asc, nanti di klik jadi desc
                    if (request()->get('price')=='ASC') {
                        $typePrice = 'DESC';
                        // kalo price nya desc, nanti di klik jadi asc
                    } else {
                        $typePrice = 'ASC';
                    }
                } else {
                    // default tab sipnosis
                    $activeTab = false;
                }
            @endphp
            {{-- tab --}}
            <ul class="nav nav-underline">
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab == false ? 'active' : '' }}" aria-current="page" data-bs-toggle="tab"
                        data-bs-target="#sipnosis-tab-pane">Sipnosis</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab == true ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#jadwal-tab-pane">Jadwal</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">

                {{-- kalo activeTab false muncul tab sipnosis --}}
                <div class="tab-pane fade {{ $activeTab == false ? 'show active' : '' }}" id="sipnosis-tab-pane"
                    role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                    <div>
                        <p class="mt-3 d-block mx-auto" style="width: 600px; text-align: justify;">
                            {{ $movie['description'] }}
                        </p>
                    </div>
                </div>
                <div class="tab-pane fade" id="jadwal-tab-pane" role="tabpanel" aria-labelledby="profile-tab"
                    tabindex="0">
                    <div class="dropdown my-3 w-100">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton"
                            data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                            Sortir
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            {{-- ? href : mengirim data price dengan isi asc ke route --}}
                            <li><a class="dropdown-item" href="?price={{ $typePrice ?? 'asc' }}">Harga</a></li>
                            <li><a class="dropdown-item" href="#">Alphabet</a></li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </div>
                    <div class="w-100 d-flex flex-column">
                        @foreach ($movie['schedules'] as $schedule)
                            <div class="d-flex justify-content-between">
                                <div><i class="fa-solid fa-building"></i> <b>{{ $schedule['cinema']['name'] }}</b></div>
                                <div>Rp.{{ number_format($schedule['price'], 0, ',', '.') }}</div>
                            </div>
                            <small class="ms-3">{{ $schedule['cinema']['location'] }}</small>
                            <br>
                            <div class="d-flex flex-wrap">
                                @foreach ($schedule['hours'] as $index => $hours)
                                    <button class="btn btn-outline-secondary me-2"
                                    {{-- this : untuk mengirim element ke html ke js untuk di manipulasi --}}
                                    onclick="selectedHour('{{$schedule->id }}', '{{ $index }}' , this)">{{ $hours }}</button>
                                @endforeach
                            </div>
                            <br>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="w-100 fixed-bottom bg-light text-center py-2" id="wrapBtn">
        {{-- javascript:void(0) = nonaktif href --}}
        <a href="javascript:void(0)" id="wrapTiket">beli tiket</a>
    </div>
@endsection

@push('script')
    <script>
        let btnBefore = null;
        function selectedHour(scheduleId, hourId, element) {
            // ada btnBefore
            if (btnBefore) {
                // jadi abu abu kalo diklik lagi
                btnBefore.style.background = '';
                btnBefore.style.color = '';
                btnBefore.style.borderColor = '';
            }
            // warna biru kalo baru di klik
            element.style.background = '#112646';
            element.style.color = 'white';
            element.style.borderColor = '#112646';
            // update btn ke element baru
            btnBefore = element;

            let wrapBtn = document.querySelector("#wrapBtn");
            let wrapTiket = document.querySelector("#wrapTiket");

            wrapBtn.style.background = "#112646";
            // hapus bg-light
            wrapBtn.classList.remove("bg-light");
            wrapTiket.style.color = "white";

            // mengarahkan ke  route web.php
            let url = "{{ route('schedules.seats',['scheduleId' => ':scheduleId','hourId' => ':hourId']) }}"
            .replace(":scheduleId", scheduleId).replace(":hourId", hourId);

            // replace untuk mengganti ":" jadi data asli dari variable js (parameter fungsi). mengisi path dinamis web.php
            // simpan di url href
            wrapTiket.href = url;
        }
    </script>
@endpush
