<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Plan;


class BBDDController extends Controller
{
    //Method for send/store  "Select Chackra" data
    public function createPlan(Request $request){
        //Actualizamos en la sesión el dato del valor "creatingPlanStart"
        session(['creatingPlanStart'=>false]);

        //Validación de datos del formulario
        
        $validated=$request->validate([
            'selectedChackras'=>'required|array',
            'selectedChackras.*'=>'string|in:Root,Sacral,Solar Plexus,Heart,Throat,Third Eye,Crown',
            'typePlan'=>'required|string|in:One Day,Weekly,Monthly',
            'days'=>'required|integer|digits:1',
            'duration'=>'required|integer|digits:2',
        ]);

        $routines_num=0;

        //Datos validados
        $validSelectedChackras=$validated['selectedChackras'];
        $validTypePlan=$validated['typePlan'];
        $validDays=$validated['days'];
        $validDuration=$validated['duration'];


        if($validated){

          //Calculamos el número de rutinas de mi plan.
          //$days_week=session('selectedDays');
          
          if($validTypePlan=='One Day'){
            // if(session('selectedPlan')=='One Day'){
            $routines_num=1;
          } elseif($validTypePlan=='Weekly'){
            //} elseif(session('selectedPlan')=='Weekly'){
            $routines_num=$validDays;
          } elseif($validated['typePlan']=='Monthly' ){
            //} elseif(session('selectedPlan')=='Monthly' ){
            $routines_num=$validDays*4;
          } else {$routines_num=3;}

          //Redirigimos a la siguiente página
          return redirect()->route('createroutine.plan',['routines_num' => $routines_num]);
          //return redirect()->route('home');
        } else{

          return redirect()->route('home');

        }   
        


      }

      public function showPlans (){

        $user=Auth::user();

        //Cargamos los planes del usuario así como las rutinas asociadas y sus posturas y chakras.
        $plans_user = $user->plans()->orderBy('created_at', 'desc')->get();

        //dd($plans_user);

        $chakras_obj = collect();
        if (!$plans_user->isEmpty()) {
          //Obtenemos la lista de chakras involucrados en el plan.
          $chakras = collect();
          foreach ($plans_user as $plan) {
            
          
            foreach ($plan->routines as $routine) {
                foreach ($routine->postures as $posture) {
                    foreach ($posture->chakras as $chakra) {
                        $chakras->push($chakra); 
                    }
                }
            }
                
          }
        

        // Eliminar chakras duplicados por ID
        $chakras_obj = $chakras->unique('id')->values();
        
        }
        //dd($chakras_obj);  
        return view("userPlans", compact('user', 'plans_user', 'chakras_obj'));

      }





}
