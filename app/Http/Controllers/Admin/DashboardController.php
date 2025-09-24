<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Plan;
use App\Models\Posture;


class DashboardController extends Controller
{
    //
    public function index(){
        {
        // Estadísticas simples iniciales
        $totalUsuarios = User::count();
        $totalPlanes = Plan::count();
        $totalPostures = Posture::count();

        // Lista de planes
        $planesConDetalle = Plan::orderBy('date')->paginate(10);

        // Lista de usuarios
        $users = User::orderBy('name')->paginate(10);

        // Lista de posturas
        $posturasConDetalle = Posture::with('chakras')->orderBy('order')->paginate(10);

        return view('adminDashboard', compact(
            'totalUsuarios',
            'totalPlanes',
            'totalPostures',
            'planesConDetalle',
            'posturasConDetalle',
            'users'
        ));
    }
    }
}
