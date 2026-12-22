<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Pregunta;
class EncuestaTest extends TestCase {
    use RefreshDatabase;
    public function test_un_envio_valido_se_guarda_correctamente(): void {
        $p=Pregunta::create(['texto'=>'¿Qué problema resolverás?','activa'=>true,'obligatoria'=>true]);
        $this->postJson('/api/envios',['respuestas'=>[['pregunta_id'=>$p->id,'valor'=>'Reducir desperdicios']]])->assertCreated();
        $this->assertDatabaseHas('envios',[]);
        $this->assertDatabaseHas('respuestas',['pregunta_id'=>$p->id,'valor'=>'Reducir desperdicios']);
    }
    public function test_si_falta_una_obligatoria_no_guarda_nada(): void {
        $p=Pregunta::create(['texto'=>'¿Qué problema resolverás?','activa'=>true,'obligatoria'=>true]);
        $this->postJson('/api/envios',['respuestas'=>[['pregunta_id'=>$p->id,'valor'=>'']]])->assertUnprocessable();
        $this->assertDatabaseCount('envios',0);
        $this->assertDatabaseCount('respuestas',0);
    }
    public function test_una_pregunta_inactiva_no_aparece(): void {
        Pregunta::create(['texto'=>'Visible','activa'=>true,'obligatoria'=>false]);
        Pregunta::create(['texto'=>'Oculta','activa'=>false,'obligatoria'=>false]);
        $this->getJson('/api/preguntas')->assertOk()->assertJsonMissing(['texto'=>'Oculta'])->assertJsonFragment(['texto'=>'Visible']);
    }
    public function test_respuesta_mayor_a_500_caracteres_es_rechazada(): void {
        $p=Pregunta::create(['texto'=>'¿Qué problema resolverás?','activa'=>true,'obligatoria'=>true]);
        $this->postJson('/api/envios',['respuestas'=>[['pregunta_id'=>$p->id,'valor'=>str_repeat('x',501)]]])->assertUnprocessable();
    }
}
