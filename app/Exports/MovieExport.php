<?php

namespace App\Exports;

use App\Models\Movie;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
// class laravel untuk memanipulasi datetime
use Maatwebsite\Excel\Concerns\WithMapping;

class MovieExport implements FromCollection, WithHeadings, WithMapping
{
    // membuat property untuk urutan no data
    private $key = 0;

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // memanggil data yang bakal dimunculkan diexcel
        return Movie::all();
    }

    public function headings(): array
    {
        // mnentukan header data(th)
        return ['No', 'Judul Film', 'Durasi', 'Genre', 'Sutradara', 'Usia Minimal', 'Poster', 'Sinopsis'];
    }

    public function map($movie): array
    {
        // menentukan isi data(td)
        return [
            // menambahkan sebanyak 1 setiap data dari $key = 0
            ++$this->key,
            $movie->title,
            // format : 01 jam 30 menit, data asal : 01:30:00
            // memanggil data tanggal/ jam yang akan dimanipulasi
            // format(): menentukan format tanggal\jam
            Carbon::parse($movie->duration)->format('H').' Jam '.Carbon::parse($movie->duration)->format('i').' Menit ',
            $movie->genre,
            $movie->director,
            // format usia+ -> 15+
            $movie->age_rating . "+",
            // asset () :link buat lihat gambar
            asset('storage/') . "/" . $movie->poster,
            $movie->description

        ];
    }
}
