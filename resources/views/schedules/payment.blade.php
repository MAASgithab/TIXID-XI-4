@extends('templates.app')

@section('content')
<div class="card w-50 d-block mx-auto my-5 p-4">
    <div class="card-body">
        <h5>selesaikkan pembayaran </h5>
        <img src="{{ asset('storage/' . $ticket['ticketPayment']['barcode']) }}" class="d-block mx-auto" alt="">
        <div class="d-flex justify-content-between">
            <p>{{$ticket['quantity']}} tiket</p>
        </div>
        <div class="d-flex justify-content-between">
            <p>Harga Tiket</p>
            <p><b>Rp. {{number_format($ticket['schedule']['price'], 0, ',', '.')}} <span class="text-secondary">X{{$ticket['quamtity']}}</span></b></p>
        </div>
        <div class="d-flex justify-content-between">
            <p>biaya layanan</p>
            <p><b>Rp. 4.000 <span class="text-secondary">X{{$ticket['quantity']}}</span></b></p>
        </div>
        <div class="d-flex justify-content-between">
            <p>promo</p>
            @if ($ticket['promo_id'] != NULL)
                <p><b>{{$ticket['promo']['type']== 'percent' ? $ticket['promo']['discount'] . '%' : 'Rp.' .
                    number_format($ticket['promo']['discount'], 0, ',', '.') }}</b></p>

            @else()
            <p><b>-</b></p>
            @endif
        </div>
        <hr>
        @php
            $price = $ticket['total_price'] + (4000 * $ticket['quantity']);
        @endphp
        <div class="d-flex justify-content-end">
            <p><b>Rp. {{ number_format($price, 0, ',' , '.') }}</b></p>
        </div>
        <form action="{{ route('tickets.payment.proof' , $ticket['id']) }}" method="POST">
            @csrf
            @method('PATCH')
            <button class="btn btn-primary btn-lg btn-black">sudah dibayar</button>
        </form>

    </div>
</div>
@endsection
