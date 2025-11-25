<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\Rules\ArrayRule;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = ['cinema_id', 'movie_id', 'hours', 'price'];

    // array : [], json : {}/"[]"
    // di miigration shpport json, biar isi data sjsonnya menggunakan format array, tambahkan :
    protected function casts(): Array
    {
        return [
            'hours'=>'array'
        ];
    }

    // karna posisi cinema one, jadi gapake s alias tunggal
    public function cinema(){
        // Karna schedule ada di posisi dua, gunakan belongsto untuk menyambungkan
        return $this->belongsTo(Cinema::class);
    }
     public function movie(){
        // Karna schedule ada di posisi dua, gunakan belongsto untuk menyambungkan
        return $this->belongsTo(Movie::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }


}
