<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\EquipmentInBranch;
use App\Models\Governorate;
use App\Models\Inventory;
use App\Models\MaintenanceRequirement;
use App\Models\Product;
use App\Models\ProductInBranch;
use App\Models\PurchaseOrder;
use App\Models\SupportRequirement;
use App\Models\User;
use App\Models\UserBranch;
use App\Models\Warehouse;
use App\Models\WarehouseUser;
use Illuminate\Http\Request;

class ProjectManagerController extends Controller
{
    public function register(Request $request)
    {

        $request->validate([
            "name" => "required",
            "type" => "required",
            "email" => "required|email|unique:users",
            "password" => "required|confirmed",
            "address" => "required"
        ]);


        $user = new User();

        $user->name = $request->name;
        $user->type = $request->type;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->address = $request->address;

        $user->save();

        if ($request->type == 'Warehouse') {
            $warehouseUser =  new WarehouseUser();
            $warehouseUser->user_id = $user->id;
            $warehouseUser->warehouse_id = $request->warehouse_id;
            $warehouseUser->save();
        } elseif ($request->type == 'Branch') {
            $branchUser =  new UserBranch();
            $branchUser->user_id = $user->id;
            $branchUser->branch_id = $request->branch_id;
            $branchUser->save();
        }


        return response()->json([
            "message" => "user created"
        ], 200);
    }

    public function getWarehouse()
    {

        $warehouses = Warehouse::all();

        return response()->json([
            "warehouses" => $warehouses
        ], 200);
    }

    public function getBranches()
    {

        $Branches = Branch::all();

        return response()->json([
            "Branches" => $Branches
        ], 200);
    }

    public function createWarehouse(Request $request)
    {

        $request->validate([
            "name" => "required",
            "governorate_name" => "required",
            "phone" => "required",
        ]);

        $warehouse = new Warehouse();

        $warehouse->name = $request->name;
        $governorate_name = $request->governorate_name;
        $governorate = Governorate::where('name', $governorate_name)->first();
        $governorate_id = $governorate['id'];
        $warehouse->governorate_id =  $governorate_id;
        $warehouse->phone = $request->phone;
        $warehouse->description = $request->description;
        $warehouse->save();

        $product = Product::all();
        foreach ($product as $product) {

            $inventory = new Inventory();
            $inventory->warehouse_id = $warehouse->id;
            $inventory->product_id =  $product->id;
            $inventory->size = 0;
            $inventory->amount = 0;

            $inventory->save();
        }

        return response()->json([
            "message" => "warehouse created"
        ], 200);
    }

    public function createBranch(Request $request)
    {

        $request->validate([
            "name" => "required",
            "governorate_name" => "required",
            "phone" => "required",
        ]);

        $branch = new Branch();

        $branch->name = $request->name;
        $governorate_name = $request->governorate_name;
        $governorate = Governorate::where('name', $governorate_name)->first();
        $governorate_id = $governorate['id'];
        $branch->governorate_id =  $governorate_id;
        $branch->phone = $request->phone;
        $branch->address = $request->address;

        $branch->date = now();
        $branch->save();

        $product = Product::all();

        foreach ($product as $product) {

            $ProductInBranch = new ProductInBranch();
            $ProductInBranch->branch_id = $branch->id;
            $ProductInBranch->product_id =  $product->id;
            $ProductInBranch->size = 200;
            $ProductInBranch->amount = 0;

            $ProductInBranch->save();
        }


        return response()->json([
            "message" => "branch created"
        ], 200);
    }

    public function nudge(Request $request, $id, $type)
    {

        if ($type == 'Maintenance') {
            $maintenance = MaintenanceRequirement::findOrFail($id);

            $maintenance->nudges()->create([
                'user_id' => auth()->id(),
                'note' => $request->note,
            ]);

            return response()->json([
                "message" => "nudge sent"
            ], 200);
        } elseif ($type == 'Support') {
            $support = SupportRequirement::findOrFail($id);

            $support->nudges()->create([
                'user_id' => auth()->id(),
                'note' => $request->note,
            ]);

            return response()->json([
                "message" => "nudge sent"
            ], 200);
        } else {
            return response()->json([
                "message" => "error type"
            ], 201);
        }
    }

    public function getRequirement($type)
    {

        if ($type == 'Maintenance') {
            $maintenance = MaintenanceRequirement::where('status', false)->get();

            return response()->json([
                "message" => $maintenance,
            ], 200);
        } elseif ($type == 'Support') {
            $support = SupportRequirement::where('status', false)->get();

            return response()->json([
                "message" => $support,
            ], 200);
        } else {
            return response()->json([
                "message" => "error type"
            ], 201);
        }
    }

    public function getPurchaseOrder()
    {
        $orders = PurchaseOrder::with(['branch', 'requestedBy', 'items'])
            ->where('managerConfirm', false)
            ->get();

        return response()->json([
            "order" => $orders
        ], 200);
    }

    public function acceptPurchaseOrder($order_id)
    {
        $order = PurchaseOrder::where('id', $order_id)->first();


        $eqInBranch = EquipmentInBranch::where([
            'equipment_id' => $order->equipment_id,
            'branch_id' => $order->branch_id
        ])->first();
        $amount = $eqInBranch['amount'];
        if ($eqInBranch == null) {
            $eq = new EquipmentInBranch();
            $eq->equipment_id = $order->equipment_id;
            $eq->branch_id = $order->branch_id;
            $eq->amount = $order->amount;
            $eq->save();
        } else {
            $eqInBranch->amount =  $amount + $order->amount;
            $eqInBranch->save();
        }


        $order->managerConfirm = true;
        $order->confirmDate = now();

        $order->save();


        return response()->json([
            "message" => "the order was accepted"
        ], 201);
    }
}
