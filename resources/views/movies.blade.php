@extends('template.app')

@section('content')
    <div class="container my-5">
        <h5 class="mb-5">Seluruh Film Sedang Tayang</h5>
        {{-- kalau buat search pake method get --}}
        <form action="" method="GET">
            @csrf
            <div class="row">
                <div class="col-10">
                 <input type="text"  name="search_movie" placeholder="Cari judul film.." class="form-control">
            </div>
            <div class="col-2">
                <button type="submit" class="btn btn-primary">cari</button>
            </div>
         </div>
        </form>
        <div class="d-flex justify-content-center gap-4 my-3">
            @foreach ($movies as $movie)
            <div class="card" style="width: 15rem;">
                <img src="{{ asset('storage/' . $movie->poster)}}" alt="{{ $movie->title }}" class="card-img-top" style="height: 355px; object-fit: cover;">
                <div class="card-body p-2" style="padding: 0 !important" >
                    <p class="card-text text-center py-2 bg-primary">
                        <a href="{{route('schedules.detail', $movie->id) }}" class="text-warning"><b>Beli Tiket</b></a>
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endsection
