<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequirement;
use App\Models\SupportRequirement;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function SupportRequirement(Request $request)
    {

        $request->validate([
            "employeeName" => "required",
            "branch_id" => "required",
            "faultType" => "required",
            "RDate" => "required"
        ]);


        $support = new SupportRequirement();

        $support->employeeName = $request->employeeName;
        $support->user_id = auth()->user()->id;
        $support->branch_id = $request->branch_id;
        $support->faultType = $request->faultType;
        $support->description = $request->description;
        $support->faultType = $request->faultType;
        $datestr =  $request->RDate;
        $Rdate =  Carbon::parse($datestr)->format('Y-m-d');
        $support->RDate =  $Rdate;
        if ($request->faultType == 'affect the sales process') {
            $support->priority = 'High';
        } elseif ($request->faultType == 'affect work tasks') {
            $support->priority = 'Medium';
        } elseif ($request->faultType == 'Non-urgent') {
            $support->priority = 'Low';
        } else {
            return response()->json([
                "message" => "un correct fault Type"
            ], 201);
        }
        $support->save();
        return response()->json([
            "message" => "requirement created"
        ], 200);
    }

    public function MaintenanceRequirement(Request $request)
    {

        $request->validate([
            "employeeName" => "required",
            "branch_id" => "required",
            "faultType" => "required",
            "RDate" => "required"
        ]);


        $maintenance = new MaintenanceRequirement();

        $maintenance->employeeName = $request->employeeName;
        $maintenance->user_id = auth()->user()->id;
        $maintenance->branch_id = $request->branch_id;
        $maintenance->faultType = $request->faultType;
        $maintenance->description = $request->description;
        $maintenance->faultType = $request->faultType;
        $datestr =  $request->RDate;
        $Rdate =  Carbon::parse($datestr)->format('Y-m-d');
        $maintenance->RDate =  $Rdate;

        if ($request->faultType == 'affect the sales process') {
            $maintenance->priority = 'High';
        } elseif ($request->faultType == 'affect work tasks') {
            $maintenance->priority = 'Medium';
        } elseif ($request->faultType == 'Non-urgent') {
            $maintenance->priority = 'Low';
        } else {
            return response()->json([
                "message" => "un correct fault Type"
            ], 201);
        }

        $maintenance->save();
        return response()->json([
            "message" => "requirement created"
        ], 200);
    }
}
