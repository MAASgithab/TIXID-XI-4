@extends('templates.app')

@section('content')
    <div class="container">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.schedule.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">
            data sampah jadwal tayang
        </h3>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Bioskop</th>
                <th>Film</th>
                <th>Aksi</th>
            </tr>
            @foreach ($schedulesTrash as $key => $schedule)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $schedule['cinema'] ? $schedule['cinema']['name'] : 'N/A' }}</td>
                    <td>{{ $schedule['movie'] ? $schedule['movie']['title'] : 'N/A' }}</td>
                    <td class="d-flex align-items-center">
                        <form action="{{ route('staff.schedule.restore', $schedule['id']) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success ms-2">kembalikan</button>
                        </form>
                        <form action="{{ route('staff.schedule.delete_permanent', $schedule['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger ms-2">hapus permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
