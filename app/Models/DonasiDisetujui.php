<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonasiDisetujui extends Model
{
    use HasFactory;

    protected $table = 'donasi_disetujui';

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
        'approved_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
