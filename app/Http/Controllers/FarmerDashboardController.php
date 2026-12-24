<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FarmerDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // စိုက်ခင်းအရေအတွက်
        $totalFarms = $user->farms()->count();

        // စိုက်ခင်းဧရိယာ စုစုပေါင်း
        $totalLandArea = $user->farms()->sum('area_acres');

        // လက်ရှိ စိုက်ပျိုးဆဲ သီးနှံအရေအတွက်
        $activeCrops = Crop::query()
            ->whereHas('farm', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('status', 'growing')
            ->count();

        return view('pages.dashboard.farmer', compact(
            'totalFarms',
            'totalLandArea',
            'activeCrops'
        ));
    }
}
