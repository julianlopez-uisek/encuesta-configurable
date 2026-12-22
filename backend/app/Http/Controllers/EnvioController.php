<?php
namespace App\Http\Controllers;
use App\Models\Envio;
use App\Models\Pregunta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class EnvioController extends Controller {
    public function store(Request $request){
        $payload=$request->validate(['respuestas'=>'required|array','respuestas.*.pregunta_id'=>'required|integer','respuestas.*.valor'=>'nullable|string|max:500']);
        $preguntas=Pregunta::where('activa',true)->get()->keyBy('id');
        foreach($preguntas as $pregunta){
            $answer=collect($payload['respuestas'])->firstWhere('pregunta_id',$pregunta->id);
            if($pregunta->obligatoria && blank($answer['valor'] ?? null)) return response()->json(['message'=>'Falta una respuesta obligatoria.'],422);
        }
        $envio=DB::transaction(function() use($payload,$preguntas){
            $envio=Envio::create(['fecha'=>now()]);
            foreach($payload['respuestas'] as $answer){
                $pregunta=$preguntas->get($answer['pregunta_id']);
                if($pregunta && filled($answer['valor'] ?? null)) $envio->respuestas()->create(['pregunta_id'=>$pregunta->id,'texto_pregunta_snapshot'=>$pregunta->texto,'valor'=>$answer['valor']]);
            }
            return $envio->load('respuestas');
        });
        return response()->json($envio,201);
    }
}
