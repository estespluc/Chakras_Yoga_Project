<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Routine;
use App\Models\Posture;

class RoutineController extends Controller
{
    //Generate a new Routine
    public function generateRoutines($plan_id,$routines_num,$duration){

        //Creamos todas las rutinas y añadirmos los datos de los campos.
        $routines_list=[];
        for($i = 1; $i <= $routines_num; $i++){

            //Creamos rutina llamando al la función "crearRoutine"
            $routine=$this->crearRoutine($i,$plan_id,$duration);
            
            //Añadimos a la lista de rutinas
            $routines_list[$i]=$routine;

        }
        if(!empty($routines_list)){
            return $routines_list;
        }else {
            $routines_list[0]=33;
            $routines_list[1]=44;
            return collect($routines_list);
        }
        

    }
    
    public function crearRoutine($i,$plan_id,$duration){

        //Creamos el "objeto" rutina
        $routine= Routine::create([
            'name'=>'Routine:'.$i .' (Plan:' .$plan_id .')',
            'duration'=>$duration,
            'plan_id'=>$plan_id,
         ]);

         //Obtenemos la lista de chakras  "chakras_list" del plan
            $plan = Plan::with('chakras')->find($plan_id);
            $chakras_list = $plan ? $plan->chakras : collect();
            $chakrasId_list = $chakras_list->pluck('id');

        //Calculamos y añadimos posturas a la rutina llamando a la función "postures_of_routine"
         $this->add_postures_to_routine($duration,$chakrasId_list,$routine);


         return $routine;
    }

    public function add_postures_to_routine($duration_total,$chakrasId_list,$routine){
        //Añadimos posturas obligatorias de la rutina.
            //1_Consecration
            $consecration=Posture::where('order',0)->first();
            $routine->postures()->attach($consecration);
            //2_Warm-up_ Head_circles
            $head_circles=Posture::where('order',1)->first();
            $routine->postures()->attach($head_circles);
            //3_Warm-up_ Head_Diagonal
            $head_Diagonal=Posture::where('order',2)->first();
            $routine->postures()->attach($head_Diagonal);
            //4_Warm-up_ Head_Lateral
            $head_Lateral=Posture::where('order',3)->first();
            $routine->postures()->attach($head_Lateral);
            //5_Warm-up_ Shoulder_up_down
            $shoulder_up_down=Posture::where('order',4)->first();
            $routine->postures()->attach($shoulder_up_down); 
            //5_Warm-up_ Back_stretch
            $back_stretch=Posture::where('order',5)->first();
            $routine->postures()->attach($back_stretch);
            //6_Warm-up_ Belly_Point
            $belly_Point=Posture::where('order',6)->first();
            $routine->postures()->attach($belly_Point);

            //99_Warm-up_ relaxation
            $relaxation=Posture::where('order',99)->first();
            $routine->postures()->attach($relaxation);
            
            //100_Meditation
            $meditation=Posture::where('order',100)->first();
            $routine->postures()->attach($meditation);
        
            
        //Calculamos tiempo total acumulado y tiempo restante.
            $between_duration=0.5; //Minutes
            $min_duration=$consecration->min_time+$between_duration+
                +$head_circles->min_time+$between_duration+
                +$head_Diagonal->min_time+$between_duration+
                +$shoulder_up_down->min_time+$between_duration+
                +$back_stretch->min_time+$between_duration+
                +$belly_Point->min_time+$between_duration+
                +$relaxation->min_time+$between_duration;

            $rest_duration=$duration_total-$min_duration;
            //dd($rest_duration);

     

        //Seleccionamos la lista de posturas que coinciden con los chakras seleccionados.
            //Con "shuffle" las desordenamos.
            $postures = Posture::whereHas('chakras', function ($q) use ($chakrasId_list) {
                $q->whereIn('chakra_id', $chakrasId_list);
            })->inRandomOrder()->get();
            
            //dd($postures);
            
            //Seleccionamos y añadimos posturas a la routine hasta que el tiempo restante se acabe o no haya más postures.
                while ($rest_duration > 0 && $postures->isNotEmpty()) {
                    
                    //Sacamos la primera del stack con "shift" --simula una queue
                    $posture = $postures->shift(); 
                    
                    //Si aún hay tiempo restante para añadirla, la añadimos
                    if ($rest_duration - ($posture->min_time)-$between_duration >= 0) {
                        
                        //Añadimos la relación de la posture a la routine
                        $routine->postures()->attach($posture->id); 
                        $rest_duration -= $posture->opt_time-$between_duration;

                        }
                }
            
        
            }

}
