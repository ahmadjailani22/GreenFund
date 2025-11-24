<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonasiDitolak extends Model
{
    use HasFactory;

    protected $table = 'donasi_ditolak';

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
        'rejected_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
