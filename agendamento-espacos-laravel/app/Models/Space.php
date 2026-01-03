<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Space extends Model {
    protected $fillable = ['nome','cidade','capacidade','descricao','preco_base','status','user_id'];
}
