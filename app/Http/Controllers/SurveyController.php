<?php

namespace App\Http\Controllers;

use App\Models\Characteristic;
use App\Models\Chakra;
use App\Models\Survey;
use App\Models\SurveyResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SurveyController extends Controller
{
    
//Función para obtener formulario de la SURVEY en función de elección del usuario ('completa' o 'reducida') .
public function startSurvey(Request $request){
        //Obtenemos el tipo de encuesta deseada ('completa' o 'reducida')
        $type = $request->query('surveyType');

        //Almacenamos los datos del tipo de encuesta
        session(['surveyType'=>$type]);

        //Borramos los datos de la sesión relacionados con el proceso de hacer una encuesta
        session()->forget([
            'SurveyPlan',
            'chakras_unbalanced_ordered',
            'chakras_unbalanced_ordered_ids',
            'propuestosChakras',
        ]);
        //Recopilamos si hubiera respuestas anteriores guardadas
        $previous_responses = session('surveyResponses', []);

        

        //Fijamos el número de characteristics a mostrar en función de si es una encuesta 'completa' o 'reducida'
        $num_char_encuesta_reducida=3;  //Número de características mostradas en encuesta 'reducida'
        $limit_char=null;               //Valor inicial del limite a la lista de características obtenidas.

        if($type!=null &&  $type=='larga'){
            $limit_char=null;
        }elseif($type!=null &&  $type=='corta'){
             $limit_char=$num_char_encuesta_reducida;
        }
        
        //Obtenemos LISTA de CHARACTERISTICS
        $characteristics = $this->getSurveyCharacteristics($limit_char);

        
        //Redirigimos a la siguiente página
        return view('selectSurvey', [
            'characteristics_body' => $characteristics['characteristics_body'],
            'characteristics_mind' => $characteristics['characteristics_mind'],
            'previous_responses' => $previous_responses,
        ]);
      } 


//Función para MOSTRAR la SURVEY GUARDADA en el perfil
public function showSurvey(){

    //Usuario actual
    $user = auth()->user();

    // Obtener las respuestas de la survey del usuario
    $survey = Survey::where('user_id', $user->id)->with('responses')->first();

    
    //Convertimos las respuestas en un array [characteristic_id => value] si existe la ENCUESTA
    $previous_responses = [];
    if ($survey) {
        $previous_responses = $survey->responses->pluck('value', 'characteristic_id')->toArray();
    }

    //Obtenemos las characteristics para mostrarlas.
    $characteristics = $this->getSurveyCharacteristics(); // No hay limite, obtendrá todas las characteristics.

    //Redirigimos a la siguiente página
        return view('userShowSurvey', [
            'characteristics_body' => $characteristics['characteristics_body'],
            'characteristics_mind' => $characteristics['characteristics_mind'],
            'previous_responses' => $previous_responses,
            'hasSurvey' => $survey !== null, 
        ]);

}

//Función para VER Y EDITAR SURVEY existente del usuario, para después obtener los CHAKRAS propuestos para el plan de yoga.
public function editSurvey(){
       
    //Usuario actual
    $user = auth()->user();

    // Obtener las respuestas de la survey del usuario
    $survey = Survey::where('user_id', $user->id)->with('responses')->first();

    //Convertimos las respuestas en un array [characteristic_id => value]
    $previous_responses = [];
    if ($survey) {
        $previous_responses = $survey->responses->pluck('value', 'characteristic_id')->toArray();
    }

    //Obtenemos las characteristics para mostrarlas.
    $characteristics = $this->getSurveyCharacteristics(); // No hay limite, obtendrá todas las characteristics.

    //Redirigimos a la siguiente página
        return view('selectSurveyEdit', [
            'characteristics_body' => $characteristics['characteristics_body'],
            'characteristics_mind' => $characteristics['characteristics_mind'],
            'previous_responses' => $previous_responses,
        ]);
 }

//Función para ACTUALIZAR SURVEY existente del usuario con los NUEVOS VALORES, para después obtener los CHAKRAS propuestos para el plan de yoga.
 public function updateSurvey(Request $request){
    //Validamos las respuestas.
    $request->validate([
        'responses' => 'required|array',
        'responses.*' => 'required|in:1,2,3,4'
    ]);
    
    //Obtenemos la encuesta del usuario para comprobar que existe
    $userId = auth()->id();
    $survey = Survey::where('user_id', $userId)->first();

    //Si no tiene ninguna encuesta
    if (!$survey) {
        return redirect()->back()->withErrors(['error' => __('profile.errorNoSavedSurvey')]);
    
    //Si tuviera alguna encuesta
    }else{

        
        //Obtenemos el valor de ACTUALIZAR o NO ACTUALIZAR la encuesta en la base de datos por el usuario.
        $actualizar = $request->input('save') === '1';
        
        //ACTUALIZAMOS la SURVEY si el usuario lo ha confirmado.
        if ($actualizar && auth()->check()) {
            $ok = $this->actualizarSurvey($request, $survey);
        
            if (!$ok) {
                return redirect()->back()->withErrors(['error' => __('profile.errorSurveyUpdateFailed')]);
            }
        }


        //El usuario está EDITANDO SU ENCUESTA en el PERFIL o está EDITANDO ENCUESTA en la CREACIÓN DEL PLAN.
        if( $request->has('userEditingSurveyProfile')){
            //EDITANDO ENCUESTA EN PERFIL
            return redirect ()->route('mySurvey')->with('success', __('toast.SuccessSurveyUpdateMessage'));

            //EDITANDO en la CREACIÓN DEL PLAN 
        }else{
                //Recogemos los valores recogidos de la puntuación para cada característica [characteristic_id => value]
                $responses = $request->input('responses'); 
                session()->put('surveyResponses', $responses); 

                //CALCULAMOS LOS CHAKRAS desequilibrados propuestos al usuario
                
                $chakras_unbalanced_ordered=$this->calcularChakras($responses);
                //dd($chakras_unbalanced_ordered);
                // Verificamos si se obtuvieron chakras
                if ($chakras_unbalanced_ordered->isEmpty()) {
                    $propuestosChakras = Chakra::all()->sortByDesc('id');
                
                    return view('selectSurveySummary', [
                        'chakras_unbalanced_ordered' => $chakras_unbalanced_ordered,
                        'propuestosChakras' => $propuestosChakras,
                    ]);
                }else{
                    // Redirigimos a la siguiente página enviando los chakras desequilibrados si se han encontrado.
                    return view('selectSurveySummary', compact(
                        'chakras_unbalanced_ordered')
  
                    );
                }
        }
                  

     

    }

    
}


//Función para ENVIAR los resultados de la SURVEY: OBTIENE los CHAKRAS propuestos y GUARDA la SURVEY si asi lo ha elegido el usuario.
public function sendSurvey(Request $request){
        //Obtenemos el valor de GUARDAR o NO GUARDAR la encuesta por el usuario.
        $guardar = $request->has('save');

        //GUARDAMOS la SURVEY si el usuario lo ha confirmado.
        if ($guardar && auth()->check()) {
                $userId = auth()->id();
                $this->guardarSurvey( $request, $userId);
        }

        //Recogemos los valores recogidos de la puntuación para cada característica [characteristic_id => value] y los guardamos
        $responses = $request->input('responses');
        session()->put('surveyResponses', $responses); 

        
        //CALCULAMOS LOS CHAKRAS desequilibrados propuestos al usuario
        $chakras_unbalanced_ordered=$this->calcularChakras($responses);

        // Guardamos los chakras en sesión para usar en el backRoute
        session()->put('chakras_unbalanced_ordered_ids', $chakras_unbalanced_ordered->pluck('id')->toArray());
        session()->put('SurveyPlan', true); 
        
        // Verificamos si se obtuvieron chakras
        if ($chakras_unbalanced_ordered->isEmpty()) {
            
            //Enviamos todos los chakras como propuesta al no identificar los chakras más desequilibrados.
            $propuestosChakras= Chakra::all()->sortByDesc('id');
            
            //Recordaremos los chackras propuestos para usar en el backRoute.
            session()->put('propuestosChakras', $propuestosChakras);

            return view('selectSurveySummary', [
                'chakras_unbalanced_ordered' => $chakras_unbalanced_ordered,
                'propuestosChakras' => $propuestosChakras
            ]);
        }else{

            ///Recordaremos los chackras propuestos para usar en el backRoute.
            session()->put('propuestosChakras', $chakras_unbalanced_ordered);
                
            // Redirigimos a la siguiente página enviando los chakras desequilibrados si se han encontrado.
            return view('selectSurveySummary', [
                                'chakras_unbalanced_ordered' => $chakras_unbalanced_ordered
                            ]);

        }
}


public function showSurveySummary()
{
    $ids = session('chakras_unbalanced_ordered_ids', []);
    $chakras_unbalanced_ordered = Chakra::whereIn('id', $ids)->orderByDesc('id')->get();

    if ($chakras_unbalanced_ordered->isEmpty()) {
        $propuestosChakras = session('propuestosChakras', collect());
        return view('selectSurveySummary', compact('chakras_unbalanced_ordered', 'propuestosChakras'));
    }

    return view('selectSurveySummary', compact('chakras_unbalanced_ordered'));
}




//Función para obtener las CHARACTERISTICS  mostrar en la SURVEY
private function getSurveyCharacteristics($limit_char = null): array
{
    //Obtenemos la lista de characteristics 'larga' o 'corta' (relacionadas con el chakra) en función de lo elegido
        
        //Creamos array para almacenar los ID's de characteristics ya incluidos en la lista.
            $used_ids_body = [];
            $used_ids_mind = [];

        //Obtenemos TODA la lista o una lista REDUCIDA de "characteristics" (relacionadas con los chakras) para mostrarlas en la survey.
            $characteristics_body = [];
            $characteristics_mind = [];
            $chakra_list=Chakra::all();

            foreach ($chakra_list as $chakra) {
              //Characteristics BODY
                $queryBody = Characteristic::where('type', 'physical')
                    ->where('chakra_state', 'unbalanced')
                    ->whereHas('chakras', function ($query) use ($chakra) {  //Que contenga el chakra
                        $query->where('chakras.id', $chakra->id);
                    })
                    ->whereNotIn('id', $used_ids_body) // Que no se haya incluido ya en la lista de characteristics
                    ->inRandomOrder();
                
                //Si es reducida, limitamos el número
                if ($limit_char) {      
                    $queryBody->limit($limit_char);
                }
                //Obtenemos la lista de characteristics_body
                $body = $queryBody->get();
                $characteristics_body[$chakra->id] = $body;
            
                // Almacenamos los IDs usados
                $used_ids_body = array_merge($used_ids_body, $body->pluck('id')->toArray()); //'pluck'->obtiene solo los 'id'
            
            
              //Characteristics MIND
                $queryMind = Characteristic::where('type', 'psychological')
                    ->where('chakra_state', 'unbalanced')
                    ->whereHas('chakras', function ($query) use ($chakra) { //Que contenga el chakra
                        $query->where('chakras.id', $chakra->id);
                    })
                    ->whereNotIn('id', $used_ids_mind) // Que no se haya incluido ya en la lista de characteristics
                    ->inRandomOrder();
                
                //Si es reducida, limitamos el número
                if ($limit_char) {
                    $queryMind->limit($limit_char);
                }
            
                //Obtenemos la lista de characteristics_mind
                $mind = $queryMind->get();
                $characteristics_mind[$chakra->id] = $mind;
                
                // Almacenamos los IDs usados
                $used_ids_mind = array_merge($used_ids_mind, $mind->pluck('id')->toArray());
            }

    return [
        'characteristics_body' => $characteristics_body,
        'characteristics_mind' => $characteristics_mind,
    ];

}


//Función que CALCULA los CHAKRAS a proponer
//Recibe los valores $responses enviados con la estructura [characteristic_id => value]
public function calcularChakras($responses){

        // Agrupamos las puntuaciones por chakra
        $scoresByChakra = [];

        foreach ($responses as $charId => $value) {
            $char = Characteristic::find($charId);
            //Añadimos a cada chakra que influye la característica la puntuación
            //Cada chakra tendrá un array de puntuaciones
            foreach ($char->chakras as $chakra) { 
                $scoresByChakra[$chakra->id][] = $value;
            }
        }

        // Calculamos la media de la puntuación de cada chakra y seleccionamos los que tengan puntuación >=3 (desequilibrados)
        $unbalancedChakras = [];

        foreach ($scoresByChakra as $chakraId => $scores) {
            $avg = array_sum($scores) / count($scores);

            if ($avg >= 2.0) {
                $chakra = Chakra::find($chakraId);
                if ($chakra) {
                    $chakra->score = $avg; // Agregamos propiedad dinámica al objeto "score"
                    $unbalancedChakras[] = $chakra;
                }
            }
            }
        // Ordenar de mayor a menor puntuación los chakras
            $chakras_unbalanced_ordered = collect($unbalancedChakras)->sortByDesc('id');
            //dd($chakras_unbalanced_ordered);
            /*dd([
    'responses' => $responses,
    'scoresByChakra' => $scoresByChakra,
    'unbalancedChakras' => $unbalancedChakras,
]);*/
        return $chakras_unbalanced_ordered;

}

//Función que GUARDA la ENCUESTA y las RESPUESTAS-ENCUESTA en la base de datos   
private function guardarSurvey(Request $request, int $userId): void
{
    
    //Validamos los valores recibidos en el formulario.
    $request->validate([
            'responses' => 'required|array',
            'responses.*' => 'required|in:1,2,3,4'
    ]);

    //Recogemos los valores recogidos de la puntuación para cada característica [characteristic_id => value]
        $responses = $request->input('responses'); 

    //Obtenemos o creamos la SURVEY para el usuario (user_id es único, un Usuario tendrá sólo una Encuesta)
    $survey = Survey::firstOrCreate(['user_id' => $userId]);

    //Guardamos cada respuesta
    foreach ($responses as $characteristicId => $value) {
        SurveyResponse::updateOrCreate(
            [
                'survey_id' => $survey->id,
                'characteristic_id' => $characteristicId
            ],
            [
                'value' => $value,
                
            ]
        );
    }


}

//Función que ACTUALIZAR la ENCUESTA y las RESPUESTAS-ENCUESTA en la base de datos   
private function actualizarSurvey(Request $request, Survey $survey): bool
{
    try {
        // Recogemos las respuestas actualizadas
        $responses = $request->input('responses');

        // Actualizamos en la encuesta
        foreach ($responses as $characteristic_id => $value) {
            SurveyResponse::updateOrCreate(
                [
                    'survey_id' => $survey->id,
                    'characteristic_id' => $characteristic_id,
                ],
                [
                    'value' => $value,
                ]
            );
        }

        return true;

    } catch (\Throwable $e) {
        Log::error('Error actualizando encuesta: ' . $e->getMessage());
        return false;
    }
}

}


