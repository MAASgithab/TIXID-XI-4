@extends('templates.app')

@section('content')
    <div class="container">
        <form method="POST" action="{{ route('staff.schedule.update', $schedule['id']) }}">
            @csrf
            @method('PATCH')
            <div class="modal-body">
                <div class="mb-3">
                    <label for="cinema_id" class="col-form-label">Bioskop</label>
                    <input name="cinema_id" type="text" value="{{ $schedule['cinema']['name'] }}" id="cinema_id"
                        class="form-control" disabled>
                </div>
                <div class="mb-3">
                    <label for="movie_id" class="col-form-label">film</label>
                    <input name="movie_id" type="text" value="{{ $schedule['movie']['title'] }}" id="movie_id"
                        class="form-control" disabled>
                </div>
                <div class="mb-3">
                    <label for="price" class="col-form-label">Harga Tiket :</label>
                    <input name="price" type="number" class="form-control @error('price') is-invalid @enderror"
                        id="price" value="{{ $schedule['price'] }}">
                    @if ($errors->has('price'))
                        <small class="text-danger">{{ $errors->first('price') }}</small>
                    @endif
                </div>
                <div class="mb-3">
                    <label for="show_time" class="form-label">Jam Tayang :</label>

                        @foreach ($schedule['hours'] as $index => $hour)
                        <div class="d-flex align-items-center hour-item">
                            <input type="time" class="form-control ms-3" name="hours[]" id="hours"
                                value="{{ $hour }}">
                            @if ($index > 0)
                                <i class="fa-solid fa-circle-xmark text-danger" style="font-size: 1.5rem; cursor: pointer"
                                    onclick="this.closest('.hour-item').remove()"></i>
                            @endif
                            </div>
                        @endforeach

                        <div id="additionalInput"></div>
                        <span class="text-primary" style="cursor: pointer" onclick="addInput()">+ Tambah Jam</span>
                        @if ($errors->has('hours.*'))
                            <br>
                            <small class="text-danger">{{ $errors->first('hours.*') }}</small>
                        @endif

                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">kirim</button>
            </div>
        </form>
    </div>
@endsection

@push('script')
    <script>
        function addInput() {
            let content = ` <div class="d-flex align-items-center hour-additional">
                            <input type="time" class="form-control ms-3" name="hours[]" id="hours">
                                <i class="fa-solid fa-circle-xmark text-danger" style="font-size: 1.5rem; cursor: pointer"
                                    onclick="this.closest('.hour-additional').remove()"></i>
                            </div> `;
            document.querySelector("#additionalInput").innerHTML += content;
        };
    </script>
@endpush
