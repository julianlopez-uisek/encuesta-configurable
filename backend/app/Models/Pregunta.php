<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pregunta extends Model {
    protected $table = 'preguntas';
    protected $fillable = ['texto','activa','obligatoria'];
    protected $casts = ['activa'=>'boolean','obligatoria'=>'boolean'];
    public function respuestas(){ return $this->hasMany(Respuesta::class); }
}
