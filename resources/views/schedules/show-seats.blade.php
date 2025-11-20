@extends('templates.app')

@section('content')
    <div class="container card my-5 p-4" style="margin-bottom: 10% !important">
        <div class="card-body">
            <b>{{ $schedule['cinema']['name'] }}</b>
            {{-- now() : mengambil data waktu hari ini --}}
            <b>{{ now()->format('d F, Y') }} || {{ $hour }}</b>

            <div class="alert my-4 alert-secondary">
                <i class="fa-solid fa-info text-danger me-3"></i>anak berusia 2 tahuun keatas wajib membeli tiket.
            </div>
            <div class="d-flex justify-content-center">
                <div class="row w-75">
                    <div class="col-4 d-flex">
                        <div class="" style="width: 20px; height: 20px; background: #112646"></div>kursi Tersedia
                    </div>
                    <div class="col-4 d-flex">
                        <div class="" style="width: 20px; height: 20px; background: #aeaeae"></div>kursi Terjual
                    </div>
                    <div class="col-4 d-flex">
                        <div class="" style="width: 20px; height: 20px; background: blue"></div>kursi dipilih
                    </div>
                </div>
            </div>
            @php
                //  membuat data A-H
                $row = range('A', 'H');

                $col = range(1,18);
            @endphp
            @foreach ($row as $baris)
                <div class="d-flex justify-content-center">
                    {{-- looping angka kursi --}}
                    @foreach ($col as $nomorKursi)
                    {{-- jika kursi nomor 7 kasi space untuk jalan kursi --}}
                        @if ($nomorKursi == 7)
                            <div style="width:55px;"></div>
                        @endif
                        @php
                            $seats = $baris . "-" . $nomorKursi;
                        @endphp
                        @if (in_array($seats, $seatsFormat))
                        <div class="" style="background: #eaeaea; color: rgb(0, 0, 0); text-align:center;
                        padding-top:10px; width:45px; height:45px;
                        border-radius:10px; margin:10px 3px; cursor: pointer;">
                            {{ $baris }}-{{ $nomorKursi }}
                        </div>
                        @else
                        <div class="" style="background: #112646; color: white; text-align:center;
                        padding-top:10px; width:45px; height:45px;
                        border-radius:10px; margin:10px 3px; cursor: pointer;" onclick="selectedSeats('{{ $schedule->price }}', '{{ $baris }}', '{{ $nomorKursi }}',
                        this)">
                            {{ $baris }}-{{ $nomorKursi }}
                        </div>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
    <div class="fixed-bottom w-100 bg-light p-4">
        <b class="text-cent">LAYAR BIOSKOP</b>
        <div class="row" style="border: 1px solid #eaeaea">
            <div class="col-6 text-center"style="border: 1px solid #eaeaea">
                <h5>Total Harga</h5>
                <h5 id="totalPrice">Rp. -</h5>
            </div>
            <div class="col-6 text-center" style="border: 1px solid #eaeaea">
                <h5>Tempat duduk</h5>
                <h5 id="seats">belum dipilih</h5>
            </div>
        </div>

        {{--  --}}
        <input type="hidden" name="user_id" id="user_id" value="{{ Auth::user()->id }}">
        <input type="hidden" name="schedule_id" id="schedule_id" value="{{ $schedule->id }}">
        <input type="hidden" name="hours" id="hours" value="{{ $hour }}">

        <div class="text-center p-2 w-100" style="cursor: pointer" id="btnOrder">RINGKASAN ORDER</div>
    </div>
@endsection
@push('script')
<script>
    // menyimpan data kursi yg dipilih
    let seats = [];
    let totalPrice = 0;
    function selectedSeats(price, baris, nomorKursi, element){
        // buat A-1
        let seat = baris + "-" + nomorKursi;
        // cek apakah kursi ini sudah diplih sebelumnya, cek
        // apakah ada di array seats diatas atau tidak jika ada kembalikan indexnya
        let indexSeat = seats.indexOf(seat);
        //
        if (indexSeat == -1) {
            // beri
            element.style.background = "blue";
            seats.push(seat);
        }else {
            // jika ada, berarti ini klik kedua kali untuk mengembalikan warna biru dan hapus item dari array
            element.style.background = "#112646"
            seats.splice(indexSeat, 1);
        }

        let totalPriceElement = document.querySelector("#totalPrice");
        let seatsElement = document.querySelector("#seats");
        //parameter price dikali jumlah kursi
        totalPrice = price * (seats.length)
        // simpann harga
        totalPriceElement.innerText="Rp. " + totalPrice;
        // join(', '): ubah array jadi string dengan tanda tertentu
        seatsElement.innerText = seats.join(', ');

        let btnOrder = document.querySelector("#btnOrder")
        if (seats.length >= 1) {
            btnOrder.style.background = '#112646';
            btnOrder.style.color = 'white';
            // ketika tombol di klik mengarah ke proses createTicket
            btnOrder.onclick = createTicket;
        } else{
            btnOrder.style.background = '';
            btnOrder.style.color = '';
            btnOrder.onclick = null;

        }
    }

    function createTicket() {
        // ajax(asyncronus javasript and XML) : proses mengambil/menambahkan data dari / ke database. hanya bisa digunakan melaalui JQuery (library penulisan js modern, gaya nulis yang singkat, $())
        $.ajax({
            url: "{{ route('tickets.store') }}",
            method: "post",
            data: {
                // data yang mau dikirim ke route (di html, input form)
                _token: "{{ csrf_token() }}",
                user_id: $("#user_id").val(),//value="" dr input id="user_id"
                schedule_id: $("#schedule_id").val(),
                hours: $("#hours").val(),
                quantity: seats.length,//jumlah item array seats
                total_price: totalPrice,
                rows_of_seats:seats,
                // fillable :value
            },
            success: function(response) {
                console.log(response)
                // rediredct js :
                let ticketId = response.data.id;
                window.location.href = `/tickets/${ticketId}/order`;
            },
            error: function(message){
                alert("terjadi kesalahan");
            }
         })
    }
</script>
@endpush
