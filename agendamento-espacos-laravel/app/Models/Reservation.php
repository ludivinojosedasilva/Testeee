<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model {
    protected $fillable = ['space_id','cliente_id','data_evento','hora_inicio','hora_fim','valor_total','valor_sinal','status'];
}
