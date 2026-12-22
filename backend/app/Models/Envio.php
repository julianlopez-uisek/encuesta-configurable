<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Envio extends Model {
    protected $table = 'envios';
    protected $fillable = ['fecha'];
    protected $casts = ['fecha'=>'datetime'];
    public function respuestas(){ return $this->hasMany(Respuesta::class); }
}
