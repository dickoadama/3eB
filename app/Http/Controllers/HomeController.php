<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Event;
use App\Models\Activity;
use App\Models\Contribution;

class HomeController extends Controller
{
    public function index()
    {
        $membersCount = Member::count();
        $eventsCount = Event::count();
        $activitiesCount = Activity::count();
        $contributionsSum = Contribution::sum('amount');
        
        $recentMembers = Member::orderBy('created_at', 'desc')->limit(5)->get();
        $upcomingEvents = Event::where('start_date', '>=', now())->orderBy('start_date')->limit(5)->get();
        
        // Statistiques avancées
        $activeMembersCount = Member::where('is_active', true)->count();
        $pendingContributions = Contribution::where('is_paid', false)->count();
        $completedActivities = Activity::where('status', 'completed')->count();
        
        // Données pour les graphiques
        $membersByMonth = Member::selectRaw('strftime("%Y-%m", created_at) as month, count(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        return view('home', compact(
            'membersCount', 
            'eventsCount', 
            'activitiesCount', 
            'contributionsSum',
            'recentMembers', 
            'upcomingEvents',
            'activeMembersCount',
            'pendingContributions',
            'completedActivities',
            'membersByMonth'
        ));
    }
}