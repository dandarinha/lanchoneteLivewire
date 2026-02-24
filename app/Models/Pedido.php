<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;
    protected $fillable = [
        'produto_id',
        'data_hora',
        'cliente_id',
        'valor_total',
        'quantidade',
        'status',
        'valor_desconto',
        'forma_pagamento',
    ];
}
