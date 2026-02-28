<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\SmokingLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Bảo đảm user tồn tại — nếu không, redirect về login (đỡ lỗi phía sau)
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login'); // hoặc abort(403);
        }

        $today = Carbon::today();

        // Today's log
        $todayLog = SmokingLog::where('user_id', $user->id)
            ->where('date', $today->toDateString())
            ->first();

        $todayCigarettes = $todayLog ? (int) $todayLog->cigarettes_count : 0;

        // Weekly total (last 7 days)
        $weeklyTotal = SmokingLog::where('user_id', $user->id)
            ->whereBetween('date', [$today->copy()->subDays(6)->toDateString(), $today->toDateString()])
            ->sum('cigarettes_count');

        // Money saved calculation — lấy setting an toàn (optional)
        $setting = $user->setting ?? null;

        // Nếu setting là array/hàm trả về array trong một số trường hợp, chuẩn hóa sang object
        // (nếu bạn lưu setting là model relation thì giữ nguyên)
        // Lấy defaults an toàn:
        $pricePerPack = $setting && isset($setting->price_per_pack) ? (float) $setting->price_per_pack : 10.00;
        $cigarettesPerPack = $setting && isset($setting->cigarettes_per_pack) ? (int) $setting->cigarettes_per_pack : 20;
        $pricePerCigarette = $cigarettesPerPack > 0 ? $pricePerPack / $cigarettesPerPack : 0.50;

        // Baseline is first day's plan target or default 14
        $plans = Plan::where('user_id', $user->id)->orderBy('day_number')->get();
        $baseline = $plans->isNotEmpty() ? (int) $plans->first()->target_cigarettes : 14;

        // Days since start (use earliest log)
        $firstLog = SmokingLog::where('user_id', $user->id)->orderBy('date')->first();
        $daysSinceStart = $firstLog ? Carbon::parse($firstLog->date)->diffInDays($today) + 1 : 0;

        // Total cigarettes smoked vs what would have been smoked at baseline
        $totalSmoked = SmokingLog::where('user_id', $user->id)->sum('cigarettes_count');
        $wouldHaveSmoked = $baseline * $daysSinceStart;
        $cigarettesSaved = max(0, $wouldHaveSmoked - $totalSmoked);
        $moneySaved = round($cigarettesSaved * $pricePerCigarette, 2);

        // Progress percentage (based on plan completion)
        $totalPlanDays = $plans->count();
        $progressPercentage = 0;
        if ($totalPlanDays > 0 && $baseline > 0) {
            $reduction = max(0, $baseline - $todayCigarettes);
            $progressPercentage = min(100, round(($reduction / $baseline) * 100));
        }

        // Last 7 days data for chart
        $chartLabels = [];
        $chartActual = [];
        $chartPlan = [];

        // Nếu firstLog null thì dayNum sẽ null => planEntry null => chartPlan null OK
        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $chartLabels[] = $date->format('M d');

            $log = SmokingLog::where('user_id', $user->id)
                ->where('date', $date->toDateString())
                ->first();

            // Dùng 0 thay vì null giúp chart hiển thị ổn hơn; nếu bạn muốn null giữ như trước
            $chartActual[] = $log ? (int) $log->cigarettes_count : 0;

            // Calculate day number relative to first log.
            // Use CarbonInterface::DIFF_RELATIVE_TO_OTHER to get a signed integer:
            // positive when $date >= $firstLog->date, negative otherwise.
            // A negative $dayNum simply won't match any plan entry (which is correct).
            if ($firstLog) {
                $firstDate = Carbon::parse($firstLog->date)->startOfDay();
                $dayNum    = (int) $firstDate->diffInDays($date->copy()->startOfDay(), false) + 1;
            } else {
                $dayNum = null;
            }

            $planEntry    = ($dayNum !== null && $dayNum > 0) ? $plans->firstWhere('day_number', $dayNum) : null;
            $chartPlan[] = $planEntry ? (int) $planEntry->target_cigarettes : null;
        }

        // Debug nhẹ (bỏ comment khi không cần)
        // \Log::debug('dashboard debug', [
        //     'user_id' => $user->id,
        //     'setting' => $setting,
        //     'todayLog' => $todayLog,
        // ]);

        return view('dashboard.index', compact(
            'todayCigarettes',
            'weeklyTotal',
            'moneySaved',
            'progressPercentage',
            'chartLabels',
            'chartActual',
            'chartPlan',
            'todayLog',
            'setting'
        ));
    }
}