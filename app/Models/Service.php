<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    // Tambahkan baris ini
    protected $fillable = ['title', 'description', 'icon'];
}