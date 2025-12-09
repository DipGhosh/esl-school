<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tokenPlan()
    {
        return $this->belongsTo(UserCreditToken::class,'user_credit_token_id');
    }

    public function getStartDateAttribute($value)
    {
        return date('Y-m-d',strtotime($value));
    }

    public function getEndDateAttribute($value)
    {
       return date('Y-m-d',strtotime($value));
    }

}
