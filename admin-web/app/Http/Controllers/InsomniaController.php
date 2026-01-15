<?php

namespace App\Http\Controllers;

use App\Models\InsomniaAlert;
use App\Models\User;
use App\Models\SleepJournal;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InsomniaController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'daily');
        $date = $request->get('date', Carbon::now()->format('Y-m-d'));
        
        $totalUsers = User::count();
        $insomniaCases = InsomniaAlert::where('is_resolved', false)->count();
        
        // Calculate average time to sleep (in minutes)
        $avgTimeToSleep = SleepJournal::avg('duration_minutes') ?? 90;
        $avgSleepTime = SleepJournal::avg('duration_minutes') ?? 312; // 5.2 hours in minutes
        
        $avgTimeToSleepFormatted = round($avgTimeToSleep) . ' min';
        $avgSleepTimeFormatted = round($avgSleepTime / 60, 1) . ' h';
        
        // Get latest alerts
        $alerts = InsomniaAlert::with('user')
            ->orderBy('alerted_at', 'desc')
            ->limit(10)
            ->get();
        
        // Format alerts
        $formattedAlerts = $alerts->map(function($alert) {
            $hours = floor($alert->avg_duration_minutes / 60);
            $minutes = $alert->avg_duration_minutes % 60;
            $durationFormatted = $hours > 0 ? "{$hours} Jam {$minutes} Menit" : "{$minutes} Menit";
            
            $timeAgo = $this->getTimeAgo($alert->alerted_at);
            
            return [
                'id' => $alert->id,
                'date' => $alert->alerted_at->format('d F Y'),
                'time_ago' => $timeAgo,
                'user_id' => $alert->user_id,
                'duration' => $durationFormatted,
                'hours_without_sleep' => $alert->hours_without_sleep,
            ];
        });
        
        // Chart data
        $chartData = $this->getChartData($type, $date);
        
        return view('insomnia', compact(
            'totalUsers',
            'insomniaCases',
            'avgTimeToSleepFormatted',
            'avgSleepTimeFormatted',
            'formattedAlerts',
            'type',
            'date',
            'chartData'
        ));
    }

    private function getTimeAgo($datetime)
    {
        $now = Carbon::now();
        $diff = $now->diffInMinutes($datetime);
        
        if ($diff < 60) {
            return "{$diff} menit yang lalu";
        } elseif ($diff < 1440) {
            $hours = floor($diff / 60);
            return "{$hours} jam yang lalu";
        } else {
            $days = floor($diff / 1440);
            return "{$days} hari yang lalu";
        }
    }

    private function getChartData($type, $date)
    {
        $data = [];
        
        if ($type === 'daily') {
            $times = ['22:00', '23:00', '00:00', '01:00', '02:00', '03:00'];
            foreach ($times as $time) {
                $data[] = rand(100, 2500);
            }
        } elseif ($type === 'weekly') {
            for ($i = 0; $i < 7; $i++) {
                $data[] = rand(1000, 2500);
            }
        } elseif ($type === 'monthly') {
            $carbonDate = Carbon::parse($date);
            $daysInMonth = $carbonDate->daysInMonth;
            for ($i = 0; $i < $daysInMonth; $i++) {
                $data[] = rand(1500, 2500);
            }
        }
        
        return $data;
    }
}
