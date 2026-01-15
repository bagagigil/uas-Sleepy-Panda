<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SleepJournal;
use App\Models\InsomniaAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $femaleUsers = User::where('gender', 'female')->count();
        $maleUsers = User::where('gender', 'male')->count();
        $activeUsers = User::where('status', 'active')->count();
        $inactiveUsers = User::where('status', 'inactive')->count();
        $newUsers = User::where('created_at', '>=', Carbon::now()->subDays(30))->count();
        
        // Average sleep time calculation
        $avgSleepTime = SleepJournal::avg('duration_minutes') ?? 0;
        $avgSleepTimeHours = round($avgSleepTime / 60, 2);

        // Daily Report Data
        $dailyData = $this->getDailyReportData();
        
        // Weekly Report Data
        $weeklyData = $this->getWeeklyReportData();
        
        // Monthly Report Data
        $monthlyData = $this->getMonthlyReportData();
        
        // Average Users Sleep Time (Line Chart)
        $sleepTimeData = $this->getSleepTimeData();

        return view('dashboard', compact(
            'totalUsers',
            'femaleUsers',
            'maleUsers',
            'activeUsers',
            'inactiveUsers',
            'newUsers',
            'avgSleepTimeHours',
            'dailyData',
            'weeklyData',
            'monthlyData',
            'sleepTimeData'
        ));
    }

    private function getDailyReportData()
    {
        $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $data = [];
        
        foreach ($days as $day) {
            $data[$day] = [
                'female' => rand(1500, 2300),
                'male' => rand(1600, 2500),
            ];
        }
        
        return $data;
    }

    private function getWeeklyReportData()
    {
        $weeks = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
        $data = [];
        
        foreach ($weeks as $week) {
            $data[$week] = [
                'female' => rand(1800, 2200),
                'male' => rand(1900, 2400),
            ];
        }
        
        return $data;
    }

    private function getMonthlyReportData()
    {
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt'];
        $data = [];
        
        foreach ($months as $month) {
            $data[$month] = [
                'female' => rand(1700, 2100),
                'male' => rand(1800, 2500),
            ];
        }
        
        return $data;
    }

    private function getSleepTimeData()
    {
        $data = [];
        for ($i = 1; $i <= 30; $i++) {
            $data[] = [
                'day' => $i,
                'female' => rand(6, 10),
                'male' => rand(5, 9),
            ];
        }
        
        return $data;
    }
}
