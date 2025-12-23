<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Enums\socailmediaPlatforms;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $connections = $user->platformConnections()->get();

        return view('dashboard', [
            'user' => $user,
            'connections' => $connections,
            'availablePlatforms' => socailmediaPlatforms::cases(),
        ]);
    }
}
