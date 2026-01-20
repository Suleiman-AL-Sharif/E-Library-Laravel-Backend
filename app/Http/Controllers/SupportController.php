<?php

namespace App\Http\Controllers;

use App\Models\SupportRequirement;
use Illuminate\Http\Request;

class SupportController extends Controller
{

   public function SupportRequirementWithNudges()
{
    $requests = SupportRequirement::with('nudges')->withCount('nudges')
        ->whereHas('nudges')
        ->get();

    return response()->json([
        'requests' => $requests,
    ]);
}




}
