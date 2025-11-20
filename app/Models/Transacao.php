<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transacao extends Model
{
    use HasFactory;
    
    protected $table = 'transacoes';
    
    protected $fillable = [
        'tipo',
        'descricao',
        'categoria',
        'valor',
        'data',
        'observacao'
    ];
    
    protected $casts = [
        'data' => 'date',
        'valor' => 'decimal:2',
    ];
    
    public function getRouteKeyName()
    {
        return 'id';
    }
}
