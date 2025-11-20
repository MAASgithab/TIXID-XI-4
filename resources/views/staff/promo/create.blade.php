{{-- Extends the main application template to inherit layout and styles --}}
@extends('templates.app')

{{-- Defines the content section that will be injected into the template --}}
@section('content')
    {{-- Container for centering the form with margin top --}}
    <div class="mt-5 w-75 d-block m-auto">
        {{-- Check if there's a failed session message and display error alert --}}
        @if (Session::get('failed'))
            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
        @endif

        {{-- Card container for the form with padding and auto margins --}}
        <div class="card w-75 mx-auto my-5 p-4">
            {{-- Heading for the create promo form --}}
            <h5 class="text-center my-3">Buat Promo Baru</h5>
            {{-- Form to submit promo data, action points to store route, method POST, includes CSRF token for security --}}
            <form action="{{ route('staff.promos.store') }}" method="post">
                {{-- CSRF token to prevent cross-site request forgery attacks --}}
                @csrf
                {{-- Row for promo code and discount fields --}}
                <div class="row mb-3">
                    <div class="col-6">
                        {{-- Label for promo code input --}}
                        <label for="promo_code" class="form-label">Kode Promo</label>
                        {{-- Text input for promo code, with error class if validation fails --}}
                        <input type="text" class="form-control @error('promo_code') is-invalid @enderror" id="promo_code"
                            name="promo_code" placeholder="Masukkan kode promo">
                        {{-- Display validation error for promo_code if any --}}
                        @error('promo_code')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-6">
                        {{-- Label for discount input --}}
                        <label for="discount" class="form-label">Diskon</label>
                        {{-- Number input for discount amount, with error class if validation fails --}}
                        <input type="number" class="form-control @error('discount') is-invalid @enderror" id="discount"
                            name="discount" placeholder="Masukkan jumlah diskon" min="0">
                        {{-- Display validation error for discount if any --}}
                        @error('discount')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                {{-- Row for type and valid_until fields --}}
                <div class="row mb-3">
                    <div class="col-6">
                        {{-- Label for type select --}}
                        <label for="type" class="form-label">Jenis Diskon</label>
                        {{-- Select dropdown for discount type (percentage or fixed), with error class if validation fails --}}
                        <select class="form-control @error('type') is-invalid @enderror" id="type" name="type">
                            <option value="">Pilih jenis diskon</option>
                            <option value="percent">Persentase (%)</option>
                        </select>
                        {{-- Display validation error for type if any --}}
                        @error('type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-6">
                        {{-- Label for valid_until date input --}}
                        <label for="valid_until" class="form-label">Berlaku Sampai</label>
                        {{-- Date input for promo expiration date, with error class if validation fails --}}
                        <input type="date" class="form-control @error('valid_until') is-invalid @enderror"
                            id="valid_until" name="valid_until">
                        {{-- Display validation error for valid_until if any --}}
                        @error('valid_until')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                {{-- Submit button to create the promo --}}
                <button type="submit" class="btn btn-primary">Buat Promo</button>
            </form>
        </div>
    </div>
@endsection
