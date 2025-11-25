@extends('template.app')

@section('content')
    <div class="container my-3">
        <div class="d-flex justify-content-end">
           <a href = "{{ route('admin.movies.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    <h3 class="my-3">Data Sampah Film</h3>
    @if (Session::get('success'))
    <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <table class="table table-bordered">
        <tr>
          <th>#</th>
          <th>Poster</th>
          <th>Judul Film</th>
          <th>Aksi</th>
        </tr>
         @foreach ($movieTrash as $key => $movie)
                <tr class="text-center">
                    <th>{{ $key + 1 }}</th>
                    {{-- Asset() : Memanggil folder public --}}
                    <th>
                        <img src="{{ asset('storage/' . $movie['poster']) }}" width="120" alt="">
                    </th>
                    <th>{{ $movie->title }}</th>
                    <td class="d-flex justify-content-center">
                        <form action="{{ route('admin.movies.restore', $movie->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger">Kembalikan</button>
                        </form>
                         <form action="{{ route('admin.movies.delete_permanent', $movie->id) }}" method="POST">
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
