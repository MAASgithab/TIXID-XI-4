@extends('templates.app')

@section('content')
    <div class="mt-5 w-75 d-block m-auto">
        @if (Session::get('failed'))
            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
        @endif

        <div class="card w-75 mx-auto my-5 p-4">
            <h5 class="text-center my-3">Edit Promo</h5>
            <form action="{{ route('staff.promos.update', ['id' => $promo->id]) }}" method="post">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="promo_code" class="form-label">Kode Promo</label>
                        <input type="text" class="form-control @error('promo_code') is-invalid @enderror"
                            value="{{ old('promo_code', $promo->promo_code) }}" id="promo_code" name="promo_code">
                        @error('promo_code')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-6">
                        <label for="discount" class="form-label">Diskon</label>
                        <input type="number" class="form-control @error('discount') is-invalid @enderror"
                            value="{{ old('discount', $promo->discount) }}" id="discount" name="discount" min="0">
                        @error('discount')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="type" class="form-label">Jenis Diskon</label>
                        <select class="form-control @error('type') is-invalid @enderror" id="type" name="type">
                            <option value="">Pilih jenis diskon</option>
                            <option value="percent" {{ old('type', $promo->type) == 'percent' ? 'selected' : '' }}>Persentase (%)</option>
                            <option value="fixed" {{ old('type', $promo->type) == 'fixed' ? 'selected' : '' }}>Tetap</option>
                        </select>
                        @error('type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-6">
                        <label for="valid_until" class="form-label">Berlaku Sampai</label>
                        <input type="date" class="form-control @error('valid_until') is-invalid @enderror" id="valid_until"
                            name="valid_until" value="{{ old('valid_until', $promo->valid_until ? \Carbon\Carbon::parse($promo->valid_until)->format('Y-m-d') : '') }}">
                        @error('valid_until')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="actived" class="form-label">Status Aktif</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="actived" name="actived" value="1" {{ old('actived', $promo->actived) ? 'checked' : '' }}>
                            <label class="form-check-label" for="actived">
                                Aktif
                            </label>
                        </div>
                        @error('actived')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update Promo</button>
            </form>
        </div>
    </div>
@endsection
