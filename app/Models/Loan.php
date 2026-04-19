<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\LoanDetail;

class Loan extends Model
{
    protected $fillable = ['user_id', 'loan_at', 'return_at'];

public function user()
{
    return $this->belongsTo(User::class);
}

public function loanDetails()
{
    return $this->hasMany(LoanDetail::class);
}
public function return()
{
    return $this->hasOne(Returns::class);
}
}
