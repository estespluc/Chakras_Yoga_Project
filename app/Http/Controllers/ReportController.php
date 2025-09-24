<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Plan;
use Barryvdh\Snappy\Facades\SnappyPdf;

class ReportController extends Controller
{
    
    /*public function generarPdfTest()
    {
        $pdf = app('snappy.pdf.wrapper');
    
        $pdf->loadView('pdf.test');
    
        // No necesitas user-style-sheet
        $pdf->setOption('enable-local-file-access', true);
    
        return $pdf->inline('bootstrap-test.pdf');
    }*/
    



    public function report(Plan $plan){
        
        // Cargamos los chakras y rutinas en una sola consulta
            $plan->load([
                'chakras',
                'routines.postures'
            ]);
        
        //Los almacenamos
            $chakras_obj = $plan->chakras;
            $routines = $plan->routines;
        
                
        $pdf=SnappyPdf::loadView('pdf.routineReport',compact('chakras_obj', 'routines', 'plan'));

        $pdf->setOption('enable-local-file-access', true);  //Debe estar para que funcione
        $pdf->setOption('user-style-sheet', public_path('bootstrap/css/bootstrap.min.css')); //Asignamos estilos de bootstrap

        return $pdf->inline('"Plan_{$plan->id}.pdf"');

        
    }

    
}
