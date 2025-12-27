<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'match_id' => 'required|string',
            'reason' => 'required|string',
            'probability' => 'nullable|numeric',
        ]);

        // Queue the report for processing
        Queue::push(function ($job) use ($request) {
            Log::info('Report received', [
                'match_id' => $request->match_id,
                'reason' => $request->reason,
                'probability' => $request->probability,
                'user_id' => $request->user()->id ?? 'guest',
                'timestamp' => now(),
            ]);

            // In production, save to database
            // Report::create([...]);

            $job->delete();
        });

        return response()->json(['message' => 'Report submitted successfully']);
    }
}

