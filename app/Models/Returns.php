<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\LoanDetail;

class Returns extends Model
{
    protected $fillable = ['loan_id', 'charge', 'amount'];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}