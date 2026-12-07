<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class monitoring extends Model{
    protected $table = 'monitoring';
    protected $filltable = ['Lokasi Lahan','Nama Tanaman', 'Kelembapan Tanah', 'Suhu Udara', 'Kelembapan Udara'];
}
