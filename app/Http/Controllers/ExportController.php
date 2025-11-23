<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Event;
use App\Models\Contribution;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MembersExport;
use App\Exports\EventsExport;
use App\Exports\ContributionsExport;
use App\Exports\ActivitiesExport;

class ExportController extends Controller
{
    public function index(): View
    {
        return view('exports.index');
    }
    
    public function membersPdf()
    {
        $members = Member::all();
        $pdf = Pdf::loadView('exports.members-pdf', compact('members'));
        return $pdf->download('membres.pdf');
    }
    
    public function membersExcel()
    {
        return Excel::download(new MembersExport, 'membres.xlsx');
    }
    
    public function eventsPdf()
    {
        $events = Event::all();
        $pdf = Pdf::loadView('exports.events-pdf', compact('events'));
        return $pdf->download('evenements.pdf');
    }
    
    public function eventsExcel()
    {
        return Excel::download(new EventsExport, 'evenements.xlsx');
    }
    
    public function contributionsPdf()
    {
        $contributions = Contribution::with('member')->get();
        $pdf = Pdf::loadView('exports.contributions-pdf', compact('contributions'));
        return $pdf->download('cotisations.pdf');
    }
    
    public function contributionsExcel()
    {
        return Excel::download(new ContributionsExport, 'cotisations.xlsx');
    }
    
    public function activitiesPdf()
    {
        $activities = Activity::with('responsibleMember')->get();
        $pdf = Pdf::loadView('exports.activities-pdf', compact('activities'));
        return $pdf->download('activites.pdf');
    }
    
    public function activitiesExcel()
    {
        return Excel::download(new ActivitiesExport, 'activites.xlsx');
    }
}