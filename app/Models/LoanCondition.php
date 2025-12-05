<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanCondition extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'conditioned_amount',
        'reason',
        'requirements',
        'created_by',
    ];

    protected $casts = [
        'conditioned_amount' => 'decimal:2',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
