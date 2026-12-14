<?php

namespace App\Http\Controllers;

use App\Models\Farm;
use App\Models\Report;
use App\Models\Strategy;
use App\Services\NasaPowerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\DecisionEngineService;

class FarmController extends Controller
{
protected $nasaService;
protected $decisionEngine;

public function __construct(NasaPowerService $nasaService, DecisionEngineService $decisionEngine)
{
    $this->nasaService = $nasaService;
    $this->decisionEngine = $decisionEngine;
}

    public function analyze(Request $request)
    {
        $validated = $request->validate([
            'session_uuid'    => 'required|string', 
            'latitude'        => 'required|numeric',
            'longitude'       => 'required|numeric',
            'area'            => 'required|numeric',
            'irrigation_type' => 'required|in:flood,drip,sprinkler,rainfed',
            'current_crop_id' => 'nullable|exists:crops,id',
            'priorities'      => 'required|array', 
            'priorities.*'    => 'exists:priorities,id',
        ]);

        return DB::transaction(function () use ($validated) {
            
            $farm = Farm::create([
                'session_uuid'    => $validated['session_uuid'],
                'latitude'        => $validated['latitude'],
                'longitude'       => $validated['longitude'],
                'area'            => $validated['area'],
                'irrigation_type' => $validated['irrigation_type'],
                'current_crop_id' => $validated['current_crop_id'] ?? null,
            ]);

            $farm->priorities()->attach($validated['priorities']);

            $climateData = $this->nasaService->getClimateReport($farm->latitude, $farm->longitude);

            if (!$climateData) {
                return response()->json(['error' => 'تعذر الاتصال بخوادم NASA POWER حالياً'], 500);
            }

            $report = Report::create(array_merge(
                ['farm_id' => $farm->id],
                $climateData
            ));

            $strategies = $this->decisionEngine->generate($farm, $report);
            $fullStrategies = Strategy::with('crops')->where('report_id', $report->id)->get();
            return response()->json([
                'status'     => 'success',
                'farm_id'    => $farm->id,
                'report'     => $report,
                'strategies' => $fullStrategies
            ]);
        });
    }
}