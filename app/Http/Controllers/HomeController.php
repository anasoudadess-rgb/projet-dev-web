<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Ticket;

class HomeController extends Controller
{
    public function index()
    {
        return view('index1');
    }

    public function dashboard()
    {
        // Nombre total de projets
        $projetsCount = Project::count();

        // Nombre total de tickets
        $ticketsCount = Ticket::count();

        // Tickets urgents (priorité = HAUTE)
        $urgentCount = Ticket::where('priorite', 'HAUTE')->count();

        // Nombre de membres (statique pour l'instant)
        $membresCount = 8;

        // Activité récente : tickets dont le projet existe encore
        $recentActivity = Ticket::with('projet')
            ->whereHas('projet') // 🔥 évite les tickets orphelins
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'projetsCount',
            'ticketsCount',
            'urgentCount',
            'membresCount',
            'recentActivity'
        ));
    }
}
