<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historico extends Model {
    protected $fillable = [
        'user_id', 
        'moeda_origem', 
        'moeda_destino', 
        'valor_taxa', 
        'data_consulta'
    ];
}