<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AntenatalVisit;
use App\Models\HealthRecord;
use App\Models\Mother;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'motherCount' => Mother::count(),
            'visitCount' => AntenatalVisit::count(),
            'upcomingCount' => Appointment::where('status', 'scheduled')->where('scheduled_at', '>=', now())->count(),
            'recentRecords' => HealthRecord::with('mother')->latest('recorded_at')->limit(6)->get(),
            'upcomingAppointments' => Appointment::with('mother')->where('status', 'scheduled')->where('scheduled_at', '>=', now())->orderBy('scheduled_at')->limit(5)->get(),
        ]);
    }
}
