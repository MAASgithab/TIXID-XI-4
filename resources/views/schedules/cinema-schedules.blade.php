@extends('templates.app')

@section('content')
    <div class="container pt-5">
        <div class="card-body">
            <i class="fa-solid fa-location-dot me-3"></i>{{ $schedules[0]['cinema']['location'] }}
            {{-- Poster + Detail film --}}
            <hr>
            @foreach ($schedules as $schedule)
                <div class="my-2">
                    <div class="d-flex">
                        <div style=" width: 200px; height: 300px; overflow: hidden; position: absolute;">
                            <img src="{{ asset('storage/' . $schedule['movie']['poster']) }}" class="w-100" alt="">
                        </div>
                        <div class="mt-4" style="margin-left: 20rem;">
                            <h5 class="fw-bold">{{ $schedule['movie']['title'] }}</h5>
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <td><b class="text-secondary">Genre</b></td>
                                    <td class="ps-3">{{ $schedule['movie']['genre'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secondary">Durasi</b></td>
                                    <td class="ps-3">{{ $schedule['movie']['duration'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secondary">Sutradara</b></td>
                                    <td class="ps-3">{{ $schedule['movie']['director'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secondary">Minimal Usia</b></td>
                                    <td class="ps-3"><span
                                            class="badge bg-danger">{{ $schedule['movie']['age_rating'] }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><b class="text-secondary">Deskripsi</b></td>
                                    <td class="ps-3">{{ $schedule['movie']['description'] }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="w-100 my-3">
                        <div class="d-flex justify-content-end">
                            <div>
                                <b>
                                    Rp. {{ number_format($schedule['price'], 0, ',', '.') }}
                                </b>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap">
                            @foreach ($schedule['hours'] as $index => $hours)
                                <button class="btn btn-outline-secondary me-2" {{-- this : untuk mengirim element ke html ke js untuk di manipulasi --}}
                                    onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}' , this)">{{ $hours }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach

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
            let url = "{{ route('schedules.seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}"
                .replace(":scheduleId", scheduleId).replace(":hourId", hourId);

            // replace untuk mengganti ":" jadi data asli dari variable js (parameter fungsi). mengisi path dinamis web.php
            // simpan di url href
            wrapTiket.href = url;
        }
    </script>
@endpush
