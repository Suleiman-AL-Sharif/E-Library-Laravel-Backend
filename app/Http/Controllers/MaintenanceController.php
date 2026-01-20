<?php

namespace App\Http\Controllers;

use App\Models\CorruptedEquipment;
use App\Models\MaintenanceRequirement;
use Exception;
use Carbon\Carbon;
use App\Models\MaintenanceSupportEquipment;
use App\Models\PurchaseOrder;
use App\Models\Branch;
use App\Models\EquipmentInBranch;
use App\Models\SupportRequirement;
use App\Models\User;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function getSupportAndMaintenanceRequirement($type)
    {
        if ($type == 'Maintenance') {
            $requirement = MaintenanceRequirement::with('branch:id,name')
                ->get()
                ->map(function ($item) {
                    return [
                        "id" => $item->id,
                        "branch_id" => $item->branch_id,
                        "branchName" => $item->branch->name ?? null,
                        "description" => $item->description,
                        "itemName" => $item->itemName,
                        "priority" => $item->priority,
                        "employeeName" => $item->employeeName,
                        "status" => $item->status,
                        "MNote" => $item->MNote,
                        "FDate" => $item->FDate,
                        "created_at" => $item->created_at,
                    ];
                });
        } elseif ($type == 'Support') {
            $requirement = SupportRequirement::with('branch:id,name')
                ->get()
                ->map(function ($item) {
                    return [
                        "id" => $item->id,
                        "branch_id" => $item->branch_id,
                        "branchName" => $item->branch->name ?? null,
                        "description" => $item->description,
                        "itemName" => $item->itemName,
                        "priority" => $item->priority,
                        "employeeName" => $item->employeeName,
                        "status" => $item->status,
                        "MNote" => $item->MNote,
                        "FDate" => $item->FDate,
                        "created_at" => $item->created_at,
                    ];
                });
        }

        return response()->json([
            "requirement" => $requirement
        ], 200);
    }



    public function getRequestsWithNudges($type)
    {
        if ($type === 'Maintenance') {
            $requests = MaintenanceRequirement::with(['nudges', 'branch'])->get();
        } elseif ($type === 'Support') {
            $requests = SupportRequirement::with(['nudges', 'branch'])->get();
        } else {
            return response()->json(['error' => 'Invalid type'], 400);
        }

        $result = [];

        foreach ($requests as $req) {
            foreach ($req->nudges as $nudge) {
                $result[] = [
                    'id'              => $req->id,
                    'branchName'      => $req->branch?->name ?? '',   // ← اسم الفرع من العلاقة
                    'employeeName'    => $req->employeeName ?? '',
                    'itemName'        => $req->itemName ?? '',
                    'issueDescription' => $req->description ?? '',
                    'priority'        => $req->priority ?? '',
                    'status'          => $req->status ?? '',
                    'requestDate'     => $req->created_at,
                    'finishDate'      => $req->FDate ?? null,
                    'date'            => $nudge->created_at->format('d/m/Y'),
                    'managerNote'     => $nudge->note ?? '',
                ];
            }
        }

        return response()->json($result);
    }

    public function createEquipment(Request $request)
    {
        $equipment = new maintenanceSupportEquipment();

        $equipment->user_id = auth()->user()->id;
        $equipment->name = $request->name;
        if (isset($request->description)) {
            $equipment->description =  $request->description;
        }
        if (auth()->user()->type == 'Maintenance') {
            $equipment->type = 'Maintenance';
        } elseif (auth()->user()->type == 'Support') {
            $equipment->type = 'Support';
        } else {
            return response()->json([
                'message' => 'Type Error',
            ], 422);
        }
        $equipment->save();

         $branch = Branch::all();

        foreach($branch as $branch){

             $EquipmentInBranch = new EquipmentInBranch();
             $EquipmentInBranch->branch_id =$branch->id;
             $EquipmentInBranch->equipment_id =  $equipment->id;
             $EquipmentInBranch->amount = 0;

               $EquipmentInBranch->save();
        }

        return response()->json([
            'message' => 'Equipment Created Successfully',
        ], 200);
    }

    public function createPurchaseOrder(Request $request)
    {
        try {
            $request->validate([
                "branch_name" => "required",
                "value" => "required",
                "orders" => "required|array",
                "orders.*.equipment_id" => "required",
                "orders.*.amount" => "required",
            ]);
        } catch (Exception $exc) {
            return $exc->getMessage();
        }
        $value =  $request->value;
        $branch_name =  $request->branch_name;
        $branch_id = Branch::where('name', $branch_name)->first()->value('id');

        $orders = $request->orders;
        foreach ($orders as $order) {
            $PurchaseOrder = new PurchaseOrder();

            $PurchaseOrder->branch_id = $branch_id;
            $PurchaseOrder->equipment_id = $order['equipment_id'];
            $PurchaseOrder->value = $value;
            $PurchaseOrder->amount = $order['amount'];

            if (isset($request->details)) {
                $PurchaseOrder->details =  $request->details;
            }
            $PurchaseOrder->save();
        }

        return response()->json([
            'message' => 'the order was created',
        ], 200);
    }

  public function corruptedEquipment(Request $request)
    {

        try {
            $request->validate([
               "date" => "required",
                "branch_name" => "required",
                "cause" => "required|string",
                "corrupteds" => "required|array",
                "corrupteds.*.equipment_id" => "required",
                "corrupteds.*.amount" => "required",
            ]);
        } catch (Exception $exc) {
            return $exc->getMessage();
        }

        $myList = collect();
        $branch_name = $request->branch_name;
         $branch_id = Branch::where('name',$branch_name)->first()->value('id');
        $datestr =  $request->date;
        $date =  Carbon::parse($datestr)->format('Y-m-d');
        $cause =  $request->cause;

        $corrupteds = $request->corrupteds;
        foreach ($corrupteds as $corrupteds) {

            $equipment_id =  $corrupteds['equipment_id'];
            $corruptedamount =  $corrupteds['amount'];


            $eqInBranch = EquipmentInBranch::where([
                'equipment_id' => $equipment_id,
                'branch_id' => $branch_id
            ])->first();
            if ($eqInBranch == null) {
                return response()->json([

                    "message" => "this product was not found ",

                ], 202);
            }
            $amount =  $eqInBranch['amount'];
            $equipment = MaintenanceSupportEquipment::where('id', $equipment_id)->first();


            if ($corruptedamount <=  $amount) {

                $CorruptedEquipment = new CorruptedEquipment();

            $CorruptedEquipment->branch_id = $branch_id;
            $CorruptedEquipment->equipment_id =  $corrupteds['equipment_id'];
            $CorruptedEquipment->amount =  $corrupteds['amount'];
            $CorruptedEquipment->date = $date;
             $CorruptedEquipment->cause =  $cause;

            if (isset($request->details)) {
                $CorruptedEquipment->details =  $request->details;
            }
            $CorruptedEquipment->save();

                $eqInBranch->update(['amount' => $amount -  $corruptedamount]);
                $eqInBranch->save();
                if ($eqInBranch->amount < 200) {
                    //  Notification::send($user, new lowStockNotification($inventory->product));
                }
            } else {

                $myObject = (object) [
                    'name' => $equipment->name,
                    'message' =>  $amount
                ];

                $myList->push($myObject);
            }
        }
        return response()->json([
            "without" =>  $myList
        ], 200);
    }

public function getEquipments($type)
{
    $equipments = MaintenanceSupportEquipment::with('accessInfo')
        ->where('type', $type)
        ->get()
        ->map(function ($item) {
            $data = [
                'id' => $item->id,
                'name' => $item->name,
                'description' => $item->description,
                'type' => $item->type,
                'created_at' => $item->created_at,
            ];

            if ($item->type === 'support' && $item->accessInfo) {
                $data['ip'] = $item->accessInfo->ip;
                $data['password'] = $item->accessInfo->password;
            }

            return $data;
        });

    return response()->json([
        'equipments' => $equipments,
    ], 200);
}



    public function addNote(Request $request, $id, $type)
    {
        $note = $request->note;
        if ($type == 'Maintenance') {
            MaintenanceRequirement::where('id', $id)->update(['MNote' => $note]);
        } elseif ($type == 'Support') {
            SupportRequirement::where('id', $id)->update(['SNote' => $note]);
        }

        return response()->json([
            "message" => 'note added'
        ], 200);
    }

    public function completeRequirement($id, $type)
    {


        if ($type == 'Maintenance') {
            $requirement = MaintenanceRequirement::where('id', $id)->update(['status' => true]);
        } elseif ($type == 'Support') {
            $requirement = SupportRequirement::where('id', $id)->update(['status' => true]);
        }

        return response()->json([
            "message" =>  'Requirement accepted '
        ], 200);
    }

    public function equipment($type)
    {
        $equipments = MaintenanceSupportEquipment::where('type', $type)->orderBy('name')->pluck('name')->toArray();

        return response()->json([
            'equipments' => $equipments
        ], 200);
    }


    public function getBranchesByEquipment(Request $request)
    {
        $equipmentName = $request->input('equipmentName');  // مثال: "Forklift"
        if (!$equipmentName) {
            return response()->json(['error' => 'equipmentName is required'], 422);
        }

        $equipment = MaintenanceSupportEquipment::where('name', $equipmentName)->first();
        if (!$equipment) {
            return response()->json(['error' => 'Equipment not found'], 404);
        }

        $equipmentId = $equipment->id;

        $data = Branch::query()
            ->whereHas('equipment', fn($q) => $q->where('maintenance_support_equipment.id', $equipmentId))
            ->with([
                'equipment' => fn($q) => $q->where('maintenance_support_equipment.id', $equipmentId),
            ])
            ->get()
            ->map(function ($branch) {
                $eq = $branch->equipment->first();
                return [
                    'branch_id'        => $branch->id,
                    'branch'           => $branch->name,
                    'equipment_id'     => $eq?->id,
                    'material'         => $eq?->name,
                    'equipment_type'   => $eq?->type,
                    'description'      => $eq?->description,
                    'amount'           => $eq?->pivot->amount,

                ];
            })
            ->values();

        $totalAmount = $data->sum('amount');

        return response()->json([
            'data' => $data,
            'totalAmount' => $totalAmount,  
        ], 200);
    }

    public function getEquipmentByBranch(Request $request)
    {
        $branchName = $request->input('branchName');
        $userId     = auth()->user()->id;

        if (!$branchName) {
            return response()->json(['error' => 'branchName is required'], 422);
        }
        if (!$userId) {
            return response()->json(['error' => 'userId is required'], 422);
        }

        $branch = Branch::where('name', $branchName)->first();
        if (!$branch) {
            return response()->json(['error' => 'Branch not found'], 404);
        }

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $userType = $user->type;  // Maintenance أو Support

        $data = MaintenanceSupportEquipment::where('type', $userType)
            ->whereHas('branches', fn($q) => $q->where('branches.id', $branch->id))
            ->with(['branches' => fn($q) => $q->where('branches.id', $branch->id)])
            ->get()
            ->map(function ($eq) {
                $b = $eq->branches->first();
                return [
                    'equipment_id'    => $eq->id,
                    'material'        => $eq->name,
                    'equipment_type'  => $eq->type,
                    'description'     => $eq->description,
                    'branch_id'       => $b->id,
                    'branch'          => $b->name,
                    'amount'          => $b->pivot->amount,
                ];
            })
            ->values();

        // حساب مجموع الـ amounts
        $totalAmount = $data->sum('amount');

        return response()->json([
            'data' => $data,
            'totalAmount' => $totalAmount,  // القيمة الجديدة
        ], 200);
    }

public function updateEquipment(Request $request, $id)
{
    $equipment = MaintenanceSupportEquipment::with('accessInfo')->find($id);

    if (!$equipment) {
        return response()->json([
            'message' => 'Equipment not found',
        ], 404);
    }

    // تحديث القيم الأساسية
    if ($request->has('name')) {
        $equipment->name = $request->name;
    }
    if ($request->has('description')) {
        $equipment->description = $request->description;
    }

    // إذا كان نوع الأداة دعم فني → تحديث ip و password
    if ($equipment->type === 'support') {
        if ($request->has('ip') || $request->has('password')) {
            if ($equipment->accessInfo) {
                // تحديث السجل الموجود
                $equipment->accessInfo->update([
                    'ip' => $request->input('ip', $equipment->accessInfo->ip),
                    'password' => $request->input('password', $equipment->accessInfo->password),
                ]);
            } else {
                // إنشاء سجل جديد إذا لم يكن موجود
                $equipment->accessInfo()->create([
                    'ip' => $request->input('ip'),
                    'password' => $request->input('password'),
                ]);
            }
        }
    }

    $equipment->save();

    return response()->json([
        'message' => 'The equipment was updated successfully',
        'equipment' => $equipment->load('accessInfo'),
    ], 200);
}

// حذف أداة
public function deleteEquipment($id)
{
    $equipment = maintenanceSupportEquipment::find($id);

    if (!$equipment) {
        return response()->json([
            'message' => 'Equipment not found',
        ], 404);
    }

    $equipment->delete();

    return response()->json([
        'message' => 'the equipment was deleted',
    ], 200);
}
}
