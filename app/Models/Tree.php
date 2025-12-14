<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use SebastianBergmann\CodeCoverage\Report\Xml\Project;

class Tree extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'planted_by',
        'tree_code',
        'lat',
        'lng',
        'sapling_date',
        'species',
        'status',
        'donation_id',
        'tree_type',
        'image',
    ];

    // Relasi ke Project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Relasi ke foto pohon
    public function photos()
    {
        return $this->hasMany(TreePhoto::class);
    }

    // Relasi penanam (user)
    public function planter()
    {
        return $this->belongsTo(User::class, 'planted_by');
    }

    // Relasi ke donasi
    public function donation()
    {
        return $this->belongsTo(Donasi::class, 'donation_id');
    }
}
