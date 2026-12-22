<?php
namespace App\Http\Controllers;
use App\Models\Pregunta;
use Illuminate\Http\Request;
class PreguntaController extends Controller {
    public function index(){ return Pregunta::where('activa', true)->orderBy('id')->get(); }
    public function store(Request $request){ $data=$request->validate(['texto'=>'required|string|min:8','activa'=>'boolean','obligatoria'=>'boolean']); return response()->json(Pregunta::create($data),201); }
    public function update(Request $request, Pregunta $pregunta){ $data=$request->validate(['texto'=>'sometimes|required|string|min:8','activa'=>'sometimes|boolean','obligatoria'=>'sometimes|boolean']); $pregunta->update($data); return $pregunta->fresh(); }
    public function destroy(Pregunta $pregunta){ $pregunta->update(['activa'=>false]); return response()->noContent(); }
}
