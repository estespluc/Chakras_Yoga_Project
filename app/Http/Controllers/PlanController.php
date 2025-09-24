<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Chakra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\RoutineController;

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Actualizamos en la sesión el dato del valor "creatingPlanStart"
        session(['creatingPlanStart'=>false]);

        //Borramos los datos de la sesión relacionados con el proceso de creación del plan
        session()->forget([
            'SurveyPlan',
            'chakras_unbalanced_ordered',
            'chakras_unbalanced_ordered_ids',
            'propuestosChakras',
            'selectedChackras'
        ]);


        //Validación de datos del formulario
        $validated=$request->validate([
            'selectedChackras'=>'required|array',
            'selectedChackras.*'=>'string|in:Root,Sacral,Solar Plexus,Heart,Throat,Third Eye,Crown',
            'typePlan'=>'required|string|in:Day,Weekly,Monthly',
            'days'=>'required|integer|digits:1',
            'duration'=>'required|integer|digits:2',
        ]);
        
        //Datos validados
        $validSelectedChackras=$validated['selectedChackras'];
        $validTypePlan=$validated['typePlan'];
        $validDays=$validated['days'];
        $validDuration=$validated['duration'];

        
         //Obtenemos y guardamos la lista de id  de los chakras en la sesión "session"
         $validSelectedChackrasID= Chakra::whereIn('name_en', $validSelectedChackras)->get(['id', 'name_en'])->pluck('id')->toArray();
         //session(['chakrasId_list' => $validSelectedChackrasID]);

         //Seleccionar y guardar todos los objetos chakras en la session.
         //session(['chakras_list_obj' => Chakra::whereIn('id', session('chakrasId_list'))->get()]);
      
        // Crear el título del plan en base a chakras
          $chakraNames = Chakra::whereIn('id', $validSelectedChackrasID)->get();
          $plan_title = now()->format('Y-m-d');
          foreach ($chakraNames as $chakra) {
              $plan_title .= '-' . $chakra->name;
          }

        //Asignamos valores de TypePlan traduciendolo
        $type_en = __('yoga_plan.' . $validTypePlan, [], 'en'); 
        $type_es = __('yoga_plan.' . $validTypePlan, [], 'es');

        //Crear NUEVO PLAN
        $new_plan= Plan::create([
            'title' => $plan_title,
            'date' => now()->format('Y-m-d'),
            'type_en' => $type_en,
            'type_es' => $type_es,
            'user_id'=>Auth::user()->id,
         ]);


         // Asociar chakras al plan
        $new_plan->chakras()->sync($validSelectedChackrasID);



         //Calculamos el número de rutinas de mi plan.
        $routines_num=0;
          
          if($validTypePlan=='Day'){

            $routines_num=1;
          } elseif($validTypePlan=='Weekly'){

            $routines_num=$validDays;
          } elseif($validated['typePlan']=='Monthly' ){

            $routines_num=$validDays*4;
          } else {$routines_num=3;}

         

        //Creation of all Routines of the Plan  
        $routines_list=app(RoutineController::class)->generateRoutines($new_plan->id,$routines_num,$validDuration);
        


         //Redirect to the route 'createroutine.plan', sending the parameter the "plan" and "routines_list".
        return redirect()->route('createroutine.plan',[
            'routines_num' => $routines_num,
            'plan'=>$new_plan->id,        
            ]);      


    }

    /**
     * Display the specified resource.
     */
    public function show(Plan $plan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Plan $plan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Plan $plan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $plan = Plan::findOrFail($id);

    // Validación adicional para asegurarnos de que el plan pertenece al usuario autenticado
    if ($plan->user_id !== auth()->id()) {
        abort(403); // No autorizado
    }

    $plan->delete();

    return redirect()->back()->with('success', 'Plan borrado correctamente.');
}

/**
     * Actualiza campo de plan "completed".
     */

public function planCompletado(Request $request, Plan $plan)
{
    //Alterna el valor actual del campo "completed"
    $plan->completed = !$plan->completed;
    $plan->save();

    return response()->json(['success' => true, 'completed' => $plan->completed]);
}

}
