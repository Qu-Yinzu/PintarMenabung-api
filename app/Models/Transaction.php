<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['category_id', 'wallet_id', 'amount', 'date', 'note'];

    public function category() { return $this->belongsTo(Category::class); }
    public function wallet() { return $this->belongsTo(Wallet::class); }
}
