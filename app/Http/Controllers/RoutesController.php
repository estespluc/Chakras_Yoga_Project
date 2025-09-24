<?php

namespace App\Http\Controllers;


use App\Models\Chakra;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoutesController extends Controller
{
    //Method for show Home page
    public function home(Request $request){
        
        //Remove session info
        $request->session()->forget(['creatingPlanStart', 'selectedChackras']);

        if(Auth::check() && Auth::user()->role=="admin"){
          return redirect()->route('admin.dashboard');
        }else{
          $chakras_list=Chakra::all()->sortByDesc('id');
          return view('home', ['chakras_list'=>$chakras_list]);
        }
        


    }

    //Method for show "Create Routine" page
    public function creatingPlanStart(){
            //Almacenamos los datos en la sesión de Laravel
            session(['creatingPlanStart'=>true]);
            //Borramos los datos de la sesión relacionados con el proceso de hacer una encuesta
            session()->forget([
                'SurveyPlan',
                'chakras_unbalanced_ordered',
                'chakras_unbalanced_ordered_ids',
                'propuestosChakras',
                'surveyResponses'
            ]);
            //Redirigimos a la página
            return view('selectInitial');
    }

    //Method for send/store "Select Chackra" data
    public function selectChackras(Request $request)
    {
        // Validar que al menos un chakra haya sido seleccionado
        $request->validate([
            'chakras' => 'required|array|min:1',
        ], [
            'chakras.required' => __('validation.custom.chakras.required'),
            'chakras.min' => __('validation.custom.chakras.min'),
        ]);
      
        // Limpiar y guardar en sesión
        $request->session()->forget('selectedChackras');
        $request->session()->put('selectedChackras', $request->chakras);
      
        // Redirigir a la siguiente vista
        return redirect()->route('createroutine.select.plan');
    }

      
    //Method for select  "Select Survey" data
    public function selectSurvey(Request $request){
        //Limpiamos y Almacenamos los datos en la sesión de Laravel
        $request->session()->forget('selectedChackras');
        $request->session()->forget('surveyResponses');
        
        //Redirigimos a la siguiente página
        return redirect()->route('createroutine.select.survey');
      }  




    //Method for send  "Select Plan" data
    public function selectPlan(Request $request){
        //Limpiamos y Almacenamos los datos en la sesión de Laravel
        session()->forget('selectedPlan');
        session(['selectedPlan'=>$request->input('planType')]);
        

        //Redirigimos a la siguiente página dependiendo de la seleccion
        if($request->input('planType')==="Day"){
            //Limpiamos y Almacenamos los datos en la sesión de Laravel
            session()->forget('selectedDays');
            session(['selectedDays'=>'1']);
            return redirect()->route('createroutine.select.duration');
        }else {
            return redirect()->route('createroutine.select.days');

        }


      }

    //Method for send  "Select Days" data
    public function selectDays(Request $request){
        //Limpiamos y Almacenamos los datos en la sesión de Laravel
        session()->forget('selectedDays');
        session(['selectedDays'=>$request->input('daysSelect')]);
        //Redirigimos a la siguiente página
        return redirect()->route('createroutine.select.duration');
      }
      
    //Method for send  "Select Duration" data
    public function selectDuration(Request $request){
        //Limpiamos y Almacenamos los datos en la sesión de Laravel
        session()->forget('selectedDuration');
        session(['selectedDuration'=>$request->input('duration')]);
        //Redirigimos a la siguiente página
        return redirect()->route('createroutine.select.summary');
      }
      

    
    //Method for show Plan created in a view
    public function showPlan(Plan $plan, $routines_num){
      
      // Nos aseguramos de cargar relaciones necesarias si las vas a mostrar en la vista
      $plan->load('chakras', 'routines');
      

      //Redirigimos a la siguiente página
      return view('plan',[
        'planCreated' => $plan,
        'routines_num' => $routines_num,
    ]);

    }


}
