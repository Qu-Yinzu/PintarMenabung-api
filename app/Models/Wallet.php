<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Wallet extends Model
{
    use SoftDeletes;
    protected $fillable = ['user_id', 'currency_id', 'name'];

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function transaction()
    {
            return $this->hasMany(Transaction::class);
    }

    public function getBalanceAttribute()
    {
        $income = $this->hasMany(Transaction::class)->whereHas('category', function($q) {
            $q->where('type', 'INCOME');
        })->sum('amount');

        $expense = $this->hasMany(Transaction::class)->whereHas('category', function($q) {
            $q->where('type', 'EXPENSE');
        })->sum('amount');

        return $income - $expense;
    }
}
