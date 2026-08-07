<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InfoStatsController extends Controller
{
    public function edit()
    {
        $path = storage_path('app/info-stats.json');
        $defaultStats = ['districts'=>64,'upazilas'=>495,'unions'=>4558,'attractions'=>2350];
        $stats = $defaultStats;
        if (file_exists($path)) {
            $stats = json_decode(file_get_contents($path), true) ?? $defaultStats;
        }
        return view('admin.info-stats', ['stats' => $stats]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'districts' => 'required|integer|min:0',
            'upazilas' => 'required|integer|min:0',
            'unions' => 'required|integer|min:0',
            'attractions' => 'required|integer|min:0',
        ]);
        $path = storage_path('app/info-stats.json');
        file_put_contents($path, json_encode($validated, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return redirect()->back()->with('success', 'Statistics updated successfully.');
    }
}
?>
