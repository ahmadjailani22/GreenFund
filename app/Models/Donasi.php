<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Tree;

class Donasi extends Model
{
    use HasFactory;

    protected $table = 'donasis'; // nama tabel sesuai migration

    protected $fillable = [
        'user_id',
        'project_id',
        'donor_name',
        'donor_email',
        'donor_phone',
        'amount',
        'method',
        'message',
        'payment_proof',
        'tree_type',
        'status',
    ];

    // Relasi ke trees
    public function trees()
    {
        return $this->hasMany(Tree::class);
    }

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
