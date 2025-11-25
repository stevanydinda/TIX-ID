@extends('template.app')

@section('content')
    <div class="container my-3">
        <div class="d-flex justify-content-end">
           <a href = "{{ route('admin.cinemas.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    <h3 class="my-3">Data Sampah Bioskop</h3>
    @if (Session::get('success'))
    <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <table class="table table-bordered">
        <tr>
          <th>#</th>
          <th>Nama Bioskop</th>
          <th>Lokasi</th>
          <th>Aksi</th>
        </tr>
         @foreach ($cinemaTrash as $key => $cinema)
                <tr>
                    {{-- $key -> index array dari 0 --}}
                    <td>{{ $key+1 }}</td>
                    {{-- name dan location dari fillable --}}
                    <td>{{ $cinema['name'] }}</td>
                    <td>{{ $cinema['location'] }}</td>
                    <td class="d-flex justify-content-center">
                        <form action="{{ route('admin.cinemas.restore', $cinema->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger">Kembalikan</button>
                        </form>
                         <form action="{{ route('admin.cinemas.delete_permanent', $cinema->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Permanent</button>
                        </form>
                    </td>
                </tr>
            @endforeach
    </table>
</div>
@endsection
