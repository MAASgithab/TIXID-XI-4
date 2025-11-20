@extends('templates.app')

@section('content')
<div class="container">
    @if (Session::get('success'))
    <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <div class="d-flex justify-content-end">
        <a href="{{ route('staff.promos.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
    <h3 class="my-3">
        Data Sampah Promo
    </h3>
    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Kode Promo</th>
            <th>Diskon</th>
            <th>Tipe</th>
            <th>Berlaku Sampai</th>
            <th>Aksi</th>
        </tr>
        @foreach ($promosTrash as $key => $promo)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $promo->promo_code }}</td>
                <td>{{ $promo->discount }}</td>
                <td>{{ $promo->type }}</td>
                <td>{{ $promo->valid_until }}</td>
                <td class="d-flex align-items-center">
                    <form action="{{ route('staff.promos.restore', $promo->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success ms-2">Kembalikan</button>
                    </form>
                    <form action="{{ route('staff.promos.delete_permanent', $promo->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger ms-2">Hapus Permanen</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</div>
@endsection
