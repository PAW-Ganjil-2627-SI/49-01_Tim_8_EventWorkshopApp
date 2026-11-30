<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'tickets';
    protected $fillable = ['nama_event', 'tipe_tiket', 'Harga', 'Kuota', 'Benefit'];
}