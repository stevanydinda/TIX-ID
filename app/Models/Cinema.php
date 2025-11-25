<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    // mendaftarkan softdeletes
    use SoftDeletes;

    // mendaftarkan detail data (column) afar data-data tsb bisa diisi
    protected $fillable = ['name', 'location'];

    // mendefinisikan relasi, karna shedule nya itu many jadi jamak(s)

    public function schedules(){
    // hasMany() : one to many
    // hasOne()  : one to one
    return $this->hasMany(Schedule::class);

    }

}
