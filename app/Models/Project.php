<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // Pastikan Laravel tahu kita masih menggunakan tabel 'products'
    protected $table = 'products';

    protected $fillable = [
        'name',
        'status',
        'image',
    ];
    // Tambahkan di dalam class Project
public function workflows()
{
    return $this->hasMany(Workflow::class)->orderBy('created_at', 'asc');
}

public function documents()
{
    return $this->hasMany(Document::class);
}
}
