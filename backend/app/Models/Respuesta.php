<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Respuesta extends Model {
    protected $table = 'respuestas';
    protected $fillable = ['envio_id','pregunta_id','texto_pregunta_snapshot','valor'];
    public function envio(){ return $this->belongsTo(Envio::class); }
    public function pregunta(){ return $this->belongsTo(Pregunta::class); }
}
