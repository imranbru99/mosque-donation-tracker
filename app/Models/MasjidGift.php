<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasjidGift extends Model
{
    protected $table = 'masjid_gifts';

    protected $fillable = ['donor_name', 'given_on', 'amount', 'purpose', 'receipt_no', 'receipt_sent', 'note'];

    protected $casts = ['given_on' => 'date', 'amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
