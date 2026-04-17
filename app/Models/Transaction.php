<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['total_amount', 'paid_amount', 'change_amount', 'transaction_date'];

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
}