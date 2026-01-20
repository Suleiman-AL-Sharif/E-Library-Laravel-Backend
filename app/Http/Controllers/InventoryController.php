<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Inventory;
use App\Models\Import;
use App\Models\Export;
use App\Models\Lost;
use App\Models\Product;
use App\Models\Category;
use App\Models\Employee;
use App\Models\Governorate;
use App\Models\SupplyPlane;
use Exception;
use App\Models\User;
use App\Notifications\lowStockNotification;
use Illuminate\Support\Facades\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Expr\Cast\String_;

class InventoryController extends Controller
{

    public function getWarehouseByUser($user_id)
    {
        $warehouseId = DB::table('warehouse_users')
            ->where('user_id', $user_id)
            ->value('warehouse_id'); // يرجع قيمة واحدة

        return response()->json([
            'warehouse_id' => $warehouseId
        ]);
    }
    
    public function edit_siz(Request $request)
    {
        try {
            $request->validate([
                "product_id" => "required",
                "warehouse_id" => "required",
                "new_size" => "required"
            ]);
        } catch (Exception $exc) {
            return $exc->getMessage();
        }

        $product_id = $request->product_id;
        $warehouse_id = $request->warehouse_id;
        $size =  $request->new_size;

        $inventory = inventory::where([
            'product_id' => $product_id,
            'warehouse_id' => $warehouse_id,
        ])->first();

        if ($inventory == null) {
            return response()->json([
                "message" => "product was not found",
            ]);
        }
        
        $product = Product::where('id', $product_id)->first();
        $name = $product['name'];

        $inventory->size = $size;
        $inventory->save();

        $n1 =  "size edited successfully";
            $mergedString = implode(" : ", [$name, $n1]);
            return response()->json([
                "message" =>  $mergedString
            ], 200);
    }


    public function review(Request $request, $method)
    {

        $warehouse_id = $request->warehouse_id;
        $result = collect();
        if ($method == "Recent Quantity") {

            $inventory = Inventory::where('warehouse_id', $warehouse_id)->get();
            foreach ($inventory as $inventory) {

                $product_id = $inventory->product_id;
                $product = Product::where('id', $product_id)->first();
                $myObject = (object) [
                    'id' => $inventory['id'],
                    'product_id' =>  $product_id,
                    'name' => $product['name'],
                    'amount' => $inventory['amount'],
                    'price' => $product['price'],
                    'size' =>  $inventory['size'],
                ];
                $result->push($myObject);
            }
            return response()->json([
                "result" =>  $result,
            ], 200);
        } else if ($method == "Import") {

            $datestr1 =  $request->date1;
            $datestr2 =  $request->date2;

            $date1 =  Carbon::parse($datestr1)->format('Y-m-d');
            $date2 =  Carbon::parse($datestr2)->format('Y-m-d');

            $import = Import::where('warehouse_id', $warehouse_id,)
                ->whereBetween('date', [$date1, $date2])->get();



            foreach ($import as $import) {

                $product_id = $import->product_id;
                $product = Product::where('id', $product_id)->first();
                $myObject = (object) [
                    'id' => $import['id'],
                    'product_id' =>  $product_id,
                    'name' => $product['name'],
                    'amount' => $import['amount'],
                    'amountOld' => $import['amountOld'],
                    'date' => $import['date'],
                    'price' => $product['price'],

                ];
                $result->push($myObject);
            }
            return response()->json([
                "result" =>  $result,
            ], 200);
        } else if ($method == "Export") {

            $datestr1 =  $request->date1;
            $datestr2 =  $request->date2;

            $date1 =  Carbon::parse($datestr1)->format('Y-m-d');
            $date2 =  Carbon::parse($datestr2)->format('Y-m-d');

            $export = Export::where('warehouse_id', $warehouse_id,)
                ->whereBetween('date', [$date1, $date2])->get();


            foreach ($export as $export) {

                $product_id = $export->product_id;
                $product = Product::where('id', $product_id)->first();
                $myObject = (object) [
                    'id' => $export['id'],
                    'product_id' =>  $product_id,
                    'name' => $product['name'],
                    'amount' => $export['amount'],
                    'date' => $export['date'],
                    'algorithm' => $export['algorithm'],
                    'price' => $product['price'],
                ];
                $result->push($myObject);
            }
            return response()->json([
                "result" =>  $result,
            ], 200);
        } else if ($method == "Corrupted") {


            $datestr1 =  $request->date1;
            $datestr2 =  $request->date2;

            $date1 =  Carbon::parse($datestr1)->format('Y-m-d');
            $date2 =  Carbon::parse($datestr2)->format('Y-m-d');

            $lost = Lost::where('warehouse_id', $warehouse_id,)
                ->whereBetween('date', [$date1, $date2])->get();


            foreach ($lost as $lost) {

                $product_id = $lost->product_id;
                $product = Product::where('id', $product_id)->first();
                $myObject = (object) [
                    'id' => $lost['id'],
                    'product_id' =>  $product_id,
                    'name' => $product['name'],
                    'amount' => $lost['amount'],
                    'date' => $lost['date'],
                    'cause' => $lost['cause'],
                    'price' => $product['price'],
                ];
                $result->push($myObject);
            }
            return response()->json([
                "result" =>  $result,
            ], 200);
        }
    }

    /*  public function Corrupted(Request $request)
    {
        try {
            $request->validate([
                "lost" => "required|integer",
                "date" => "required|string"
            ]);
        } catch (Exception $exc) {
            return $exc->getMessage();
        }
        $Wid = $request->Wid;
        $product_id =  $request->product_id;
        $lostn =  $request->lost;
        $datestr =  $request->date;
        $date =  Carbon::parse($datestr)->format('Y-m-d');
        $cause =  $request->cause;

        $inventory = Inventory::where([
            'warehouse_id' => $Wid,
            'product_id' => $product_id
        ])->first();
        if ($inventory == null) {
            return response()->json([

                "message" => "this product was not found ",

            ], 202);
        }
        $amount =  $inventory['amount'];
        $product = Product::where('id', $product_id)->first();


        if ($lostn <=  $amount) {

            $lost = new Lost();

            $lost->warehouse_id = $Wid;
            $lost->product_id = $product_id;
            $lost->amount = $lostn;
            $lost->date =  $date;
            $lost->cause =  $cause;
            $lost->save();

            $inventory->update(['amount' => $amount -  $lostn]);
            $inventory->save();
            if ($inventory->amount < 200) {
                //  Notification::send($user, new lowStockNotification($inventory->product));
            }

            $n1 =  "corrupted product extract successfully";
            $mergedString = implode(" : ", [$product->name, $n1]);
            return response()->json([
                "message" =>  $mergedString
            ], 200);
        } else {
            $n1 =  "you dont have enough amount";
            $mergedString = implode(" : ", [$product->name, $n1]);
            return response()->json([
                "message" =>  $mergedString
            ], 201);
        }
    }*/

    /*  public function import(Request $request)
    {

        try {
            $request->validate([
                "product" => "required",
                "import" => "required|integer",
                "date" => "required"
            ]);
        } catch (Exception $exc) {
            return $exc->getMessage();
        }


        $datestr =  $request->date;
        $date =  Carbon::parse($datestr)->format('Y-m-d');
        $Wid = $request->Wid;
        $product_id =  $request->product_id;
        $importn = $request->import;

        $inventory = Inventory::where([
            'warehouse_id' => $Wid,
            'product_id' => $product_id
        ])->first();
        if ($inventory == null) {
            return response()->json([

                "message" => "this product was not found ",

            ], 202);
        }
        $amount =  $inventory['amount'];
        $product = Product::where('id', $product_id)->first();

        $size =  $inventory['size'];

        if ($importn <= $size - $amount) {

            $import = new Import();

            $import->warehouse_id = $Wid;
            $import->product_id = $product_id;
            $import->amount = $importn;
            $import->amountOld = $importn;
            $import->date =  $date;
            $import->save();

            $inventory->update(['amount' => $amount + $importn]);
            $inventory->save();

            $n1 =  "import added successfully";
            $mergedString = implode(" : ", [$product->name, $n1]);
            return response()->json([
                "message" =>  $mergedString
            ], 200);
        } else {
            $message = "you can import only";
            $n =  $size - $amount;
            $n1 = strval($n);
            $mergedString = implode(" : ", [$product->name, $message, $n1]);

            return response()->json([
                "message" => $mergedString,
            ], 201);
        }
    }
  */


    /*  public function export(Request $request, $method)
    {
        try {
            $request->validate([

                "product" => "required",
                "export" => "required|integer",
                "date" => "required"
            ]);
        } catch (Exception $exc) {
            return $exc->getMessage();
        }



        $datestr =  $request->date;
        $date =  Carbon::parse($datestr)->format('Y-m-d');
        $product_id = $request->product_id;
        $Wid = $request->Wid;
        $exportn = $request->export;


        $inventory = Inventory::where([
            'warehouse_id' => $Wid,
            'product_id' => $product_id
        ])->first();
        if ($inventory == null) {
            return response()->json([

                "message" => "this product was not found ",

            ], 202);
        }
        $amount =  $inventory['amount'];
        $product = Product::where('id', $product_id)->first();


        if ($exportn <=  $amount) {

            $export = new export();

            $export->warehouse_id = $Wid;
            $export->product_id = $product_id;
            $export->amount = $exportn;
            $export->date =  $date;
            $export->save();

            $inventory->update(['amount' => $amount -  $exportn]);
            $inventory->save();

            if ($inventory->amount < 200) {
                // Notification::send($user, new lowStockNotification($inventory->product));
            }

            while ($exportn != 0) {

                if ($method == "(FIFO) First In First Out") {
                    $old = Import::where([
                        'warehouse_id' => $Wid,
                        'product_id' => $product_id
                    ])->where('amountOld', '!=', 0)->orderBy('date', 'asc')->first();
                } elseif ($method == "(LIFO) Last In First Out") {
                    $old = Import::where([
                        'warehouse_id' => $Wid,
                        'product_id' => $product_id
                    ])->where('amountOld', '!=', 0)->orderBy('date', 'desc')->first();
                } elseif ($method == "Random") {
                    $old = Import::where([
                        'warehouse_id' => $Wid,
                        'product_id' => $product_id
                    ])->where('amountOld', '!=', 0)->inRandomOrder()->first();
                }
                $amountOld =  $old['amountOld'];

                if ($amountOld >= $exportn) {

                    $old->update(['amountOld' => $amountOld -  $exportn]);
                    $old->save();
                    $exportn = 0;
                } else {

                    $old->update(['amountOld' => 0]);
                    $old->save();
                    $exportn = $exportn - $amountOld;
                }
            }


            $n1 =  "Export added successfully";
            $mergedString = implode(" : ", [$product->name, $n1]);
            return response()->json([
                "message" =>  $mergedString
            ], 200);
        } else {

            $message = "you can export only";
            $n = $amount;
            $n1 = strval($n);
            $mergedString = implode(" : ", [$product->name, $message, $n1]);

            return response()->json([
                "message" => $mergedString,
            ], 201);
        }
    }
  */

    /* public function inventory(Request $request)
    {
        try {
            $request->validate([
                "inventory" => "required|integer"
            ]);
        } catch (Exception $exc) {
            $exc->getMessage();
        }
        $product_id =  $request->product_id;
        $Wid =  $request->Wid;
        $env =  $request->inventory;

        $inventory = Inventory::where([
            'warehouse_id' => $Wid,
            'product_id' => $product_id
        ])->first();
        if ($inventory == null) {
            return response()->json([

                "message" => "this product was not found ",

            ], 202);
        }
        $amount =  $inventory['amount'];
        $product = Product::where('id', $product_id)->first();

        if ($amount == $env) {
            $n1 =  "there is no differencess";
            $mergedString = implode(" : ", [$product->name, $n1]);
            return response()->json([
                "message" =>  $mergedString
            ], 200);
        } elseif ($amount < $env) {

            $message = "you have an increase";
            $n = $env - $amount;
            $n1 = strval($n);
            $mergedString = implode(" : ", [$product->name, $message, $n1]);


            return response()->json([
                "message" => $mergedString,
            ], 201);
        } else {
            $message = "you have an decrease";
            $n =  $amount - $env;
            $n1 = strval($n);
            $mergedString = implode(" : ", [$product->name, $message, $n1]);

            return response()->json([
                "message" => $mergedString,
            ], 202);
        }
    }
    */

    /*  public function cost(Request $request)
    {

        $product_id = $request->product_id;
        $Wid = $request->Wid;
        $price = $request->price;


        $inventory = Inventory::where([
            'warehouse_id' => $Wid,
            'product_id' => $product_id
        ])->first();

        $amount =  $inventory['amount'];
        $cost =  $amount * $price;

        $message = "Product's total price is";
        $n1 = strval($cost);
        $product = Product::where('id', $product_id)->first();

        $mergedString = implode(" : ", [$product->name, $message, $n1]);



        return response()->json([
            "message" => $mergedString,
            "Price" => $cost
        ], 200);
    }
        */

    public function product_count($warehouse_id)
    {

        $count = Inventory::where('warehouse_id', $warehouse_id)->count();

        return response()->json([
            "num_products" =>  $count
        ], 200);
    }


   public function product($warehouse_id)
{
    // كل المنتجات مع التصنيف
    $products = Product::with('category')->get();

    // تنسيق + جلب الـ inventory لكل منتج
    $formatted = $products->map(function ($product) use ($warehouse_id) {
        $inventory = Inventory::where([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse_id,
        ])->first();

        return [
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'color' => $product->color,
            'price' => $product->price,
            'path' => $product->path,
            'category_id' => $product->category_id,
            'category' => $product->category ? $product->category->type : null,
            'size' => $inventory ? $inventory->size : null,                 
            'amount' => $inventory ? $inventory->amount : 0 
        ];
    });

    return response()->json([
            "products" => $formatted
        ], 200);
}

    public function create_backup()
    {
        Artisan::call('command:dbbackup');
        return response()->json([
            "status" => 200,
            "message" => "backup was successful"
        ]);
    }
    public function restore_database()
    {
        Artisan::call('command:restoredb');
        return response()->json([
            "status" => 200,
            "message" => "restore was successful"
        ]);
    }

public function checkExpiredProducts(Request $request)
{
    try {
        $today = now()->startOfDay();

        // إذا تم تمرير warehouse_id كـ فلتر اختياري
        $warehouseId = $request->input('warehouse_id');

        $importsQuery = DB::table('imports')
            ->join('products', 'imports.product_id', '=', 'products.id')
            ->select(
                'products.id as product_id',
                'products.name as product_name',
                'products.expiry_duration',
                'imports.production_date',
                'imports.warehouse_id',
                DB::raw('SUM(imports.amount) as total_quantity')
            )
            ->groupBy(
                'products.id',
                'products.name',
                'products.expiry_duration',
                'imports.production_date',
                'imports.warehouse_id'
            )
            ->orderBy('imports.production_date', 'desc');

        if ($warehouseId !== null) {
            $importsQuery->where('imports.warehouse_id', $warehouseId);
        }

        $imports = $importsQuery->get();

        if ($imports->isEmpty()) {
            return response()->json([
                'status' => 'success',
                'message' => 'No imported products found',
                'data' => []
            ], 200);
        }

        // تجهيز النتائج
        $results = $imports->map(function ($item) use ($today) {
            $expiryDate = \Carbon\Carbon::parse($item->production_date)
                ->addDays($item->expiry_duration ?? 0)
                ->endOfDay();

            $daysRemaining = $expiryDate->diffInDays($today, false); // عدد الأيام المتبقية

            return [
                'product_id'      => $item->product_id,
                'product_name'    => $item->product_name,
                'warehouse_id'    => $item->warehouse_id,
                'production_date' => $item->production_date,
                'quantity'        => (int) $item->total_quantity,
                'expired'         => $expiryDate->lt($today) ? true : false,
                'expiry_date'     => $expiryDate->toDateString(),
                'days_remaining'  => $daysRemaining,
            ];
        });

        return response()->json([
            'status' => 'success',
            'count'  => $results->count(),
            'data'   => $results
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong',
            'error' => $e->getMessage(),
        ], 500);
    }
}


public function export1(Request $request, $method)
{
    $user = auth()->user();
    try {
        $request->validate([
            "date" => "required",
            "warehouse_id" => "required",
            "exports" => "required|array",
            "exports.*.product_id" => "required",
            "exports.*.export" => "required|integer",
        ]);
    } catch (Exception $exc) {
        return $exc->getMessage();
    }

    $myList = collect();

    $datestr =  $request->date;
    $warehouse_id =  $request->warehouse_id;

    $date =  Carbon::parse($datestr)->format('Y-m-d');
    $exports = $request->exports;

    // المرحلة الأولى: فحص كل القيم بدون تنفيذ أي تصدير
    foreach ($exports as $exportItem) {
        $product_id =  $exportItem['product_id'];
        $exportn =  $exportItem['export'];

        $inventory = Inventory::where([
            'warehouse_id' => $warehouse_id,
            'product_id' => $product_id
        ])->first();

        if ($inventory == null) {
            return response()->json([
                "status" => 200,
                "message" => "this product was not found ",
            ], 201);
        }

        $amount =  $inventory['amount'];
        $product = Product::where('id', $product_id)->first();
        $name = $product['name'];

        if ($exportn > $amount) {
            $myObject = (object) [
                'name' => $name,
                'message' =>  $amount,
            ];
            $myList->push($myObject);
        }
    }

    // إذا وجدنا أي منتج غير صالح → لا نقوم بأي تصدير
    if ($myList->isNotEmpty()) {
        return response()->json([
            "without" => $myList
        ], 200);
    }

    // المرحلة الثانية: تنفيذ التصدير بعد التأكد أن جميع القيم صحيحة
    foreach ($exports as $exportItem) {
        $product_id =  $exportItem['product_id'];
        $exportn =  $exportItem['export'];

        $inventory = Inventory::where([
            'warehouse_id' => $warehouse_id,
            'product_id' => $product_id
        ])->first();

        $amount =  $inventory['amount'];

        $export = new Export();
        $export->warehouse_id = $warehouse_id;
        $export->product_id = $product_id;
        $export->algorithm = $method;
        $export->amount = $exportn;
        $export->date =  $date;
        $export->save();

        $inventory->update(['amount' => $amount -  $exportn]);
        $inventory->save();

        if ($inventory->amount < 200) {
            // Notification::send($user, new lowStockNotification($inventory->product));
        }

        while ($exportn != 0) {
            if ($method == "(FIFO) First In First Out") {
                $old = Import::where([
                    'warehouse_id' => $warehouse_id,
                    'product_id' => $product_id
                ])->where('amountOld', '!=', 0)->orderBy('date', 'asc')->first();
            } elseif ($method == "(LIFO) Last In First Out") {
                $old = Import::where([
                    'warehouse_id' => $warehouse_id,
                    'product_id' => $product_id
                ])->where('amountOld', '!=', 0)->orderBy('date', 'desc')->first();
            } elseif ($method == "Random") {
                $old = Import::where([
                    'warehouse_id' => $warehouse_id,
                    'product_id' => $product_id
                ])->where('amountOld', '!=', 0)->inRandomOrder()->first();
            }

            $amountOld =  $old['amountOld'];

            if ($amountOld >= $exportn) {
                $old->update(['amountOld' => $amountOld -  $exportn]);
                $old->save();
                $exportn = 0;
            } else {
                $old->update(['amountOld' => 0]);
                $old->save();
                $exportn = $exportn - $amountOld;
            }
        }
    }

    return response()->json([
        "without" => $myList 
    ], 200);
}



public function import1(Request $request)
{
    // مصفوفة لاحتواء المنتجات التي لم يتم توريدها
    $myList = collect();

    try {
        $request->validate([
            "date" => "required",
            "warehouse_id" => "required",
            "production_date" => "required",
            "imports" => "required|array",
            "imports.*.product_id" => "required",
            "imports.*.import" => "required|integer",
        ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
        // ترجع JSON موحد حتى لو حدث خطأ في Validation
        return response()->json([
            "without" => [],
            "error" => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            "without" => [],
            "error" => $e->getMessage()
        ], 500);
    }

    $warehouse_id = $request->warehouse_id;
    $datestr = $request->date;
    $production_date = $request->production_date;
    $date = Carbon::parse($datestr)->format('Y-m-d');
    $production_date1 = Carbon::parse($production_date)->format('Y-m-d');
    $imports = $request->imports;

    // المرحلة الأولى: فحص القيم
    foreach ($imports as $importItem) {
        $product_id = $importItem['product_id'];
        $importn = $importItem['import'];

        $inventory = Inventory::where([
            'warehouse_id' => $warehouse_id,
            'product_id' => $product_id
        ])->first();

        if ($inventory == null) {
            // إذا المنتج غير موجود، أضفه لقائمة without
            $myList->push((object)[
                'name' => "Product ID: $product_id not found",
                'message' => 0
            ]);
            continue;
        }

        $amount = $inventory->amount;
        $size = $inventory->size;

        $product = Product::where('id', $product_id)->first();
        $name = $product ? $product->name : "Unknown Product";

        if ($importn > $size - $amount) {
            $myList->push((object)[
                'name' => $name,
                'message' => $size - $amount,
            ]);
        }
    }

    // إذا وجدنا أخطاء → لا نقوم بالتوريد
    if ($myList->isNotEmpty()) {
        return response()->json([
            "without" => $myList
        ], 200);
    }

    // المرحلة الثانية: تنفيذ التوريد فعليًا
    foreach ($imports as $importItem) {
        $product_id = $importItem['product_id'];
        $importn = $importItem['import'];

        $inventory = Inventory::where([
            'warehouse_id' => $warehouse_id,
            'product_id' => $product_id
        ])->first();

        if ($inventory == null) continue; // أمان إضافي

        $amount = $inventory->amount;

        $import = new Import();
        $import->warehouse_id = $warehouse_id;
        $import->product_id = $product_id;
        $import->amount = $importn;
        $import->amountOld = $importn;
        $import->date = $date;
        $import->production_date = $production_date1;
        $import->save();

        $inventory->update(['amount' => $amount + $importn]);
        $inventory->save();
    }

    // دائمًا نرجع without، حتى لو فارغة
    return response()->json([
        "without" => $myList
    ], 200);
}


public function corrupted1(Request $request)
{
    try {
        $request->validate([
            "date" => "required",
            "warehouse_id" => "required",
            "corrupteds" => "required|array",
            "corrupteds.*.product_id" => "required",
            "corrupteds.*.corrupted" => "required|integer",
        ]);
    } catch (Exception $exc) {
        return $exc->getMessage();
    }

    $myList = collect();
    $warehouse_id = $request->warehouse_id;
    $datestr =  $request->date;
    $date =  Carbon::parse($datestr)->format('Y-m-d');
    $cause =  $request->cause;
    $corrupteds = $request->corrupteds;

    // المرحلة الأولى: فحص كل القيم بدون تعديل أي مخزون
    foreach ($corrupteds as $corruptedItem) {
        $product_id =  $corruptedItem['product_id'];
        $corruptedIn =  $corruptedItem['corrupted'];

        $inventory = Inventory::where([
            'warehouse_id' => $warehouse_id,
            'product_id' => $product_id
        ])->first();

        if ($inventory == null) {
            return response()->json([
                "message" => "this product was not found ",
            ], 202);
        }

        $amount =  $inventory['amount'];
        $product = Product::where('id', $product_id)->first();

        if ($corruptedIn > $amount) {
            $myObject = (object) [
                'name' => $product->name,
                'message' =>  $amount
            ];
            $myList->push($myObject);
        }
    }

    // إذا وجدنا أي منتج غير صالح → لا نقوم بأي تسجيل
    if ($myList->isNotEmpty()) {
        return response()->json([
            "without" =>  $myList
        ], 200);
    }

    // المرحلة الثانية: تسجيل المنتجات التالفة بعد التأكد أن كل القيم صالحة
    foreach ($corrupteds as $corruptedItem) {
        $product_id =  $corruptedItem['product_id'];
        $corruptedIn =  $corruptedItem['corrupted'];

        $inventory = Inventory::where([
            'warehouse_id' => $warehouse_id,
            'product_id' => $product_id
        ])->first();

        $amount =  $inventory['amount'];

        $lost = new Lost();
        $lost->warehouse_id = $warehouse_id;
        $lost->product_id = $product_id;
        $lost->amount = $corruptedIn;
        $lost->date =  $date;
        $lost->cause =  $cause;
        $lost->save();

        $inventory->update(['amount' => $amount -  $corruptedIn]);
        $inventory->save();

        if ($inventory->amount < 200) {
            // Notification::send($user, new lowStockNotification($inventory->product));
        }
    }

    return response()->json([
        "without" =>  $myList // ستكون فارغة إذا تم تسجيل كل القيم بنجاح
    ], 200);
}


    public function inventory1(Request $request)
    {
        try {
            $request->validate([
                "warehouse_id" => "required",
                "inventories" => "required|array",
                "inventories.*.product_id" => "required",
                "inventories.*.inventory" => "required|integer",
            ]);
        } catch (Exception $exc) {
            return $exc->getMessage();
        }
        $myList = collect();
        $warehouse_id = $request->warehouse_id;

        $inventories = $request->inventories;

        foreach ($inventories as $inventories) {

            $product_id =  $inventories['product_id'];
            $env =  $inventories['inventory'];


            $inventory = Inventory::where([
                'warehouse_id' => $warehouse_id,
                'product_id' => $product_id
            ])->first();
            if ($inventory == null) {
                return response()->json([
                    "message" => "this product was not found ",
                ], 202);
            }
            $amount =  $inventory['amount'];
            $product = Product::where('id', $product_id)->first();

            if ($amount == $env) {

                $myObject = (object) [
                    'name' => $product->name,
                    'message' => 'there is no differencess'
                ];

                $myList->push($myObject);
            } elseif ($amount < $env) {

                $n = $env - $amount;
                //  $n1 = strval($n);

                $myObject = (object) [
                    'name' => $product->name,
                    'message' => 'you have an increase : ' . $n
                ];

                $myList->push($myObject);
            } else {
                $n =  $amount - $env;
                //  $n1 = strval($n);

                $myObject = (object) [
                    'name' => $product->name,
                    'message' => 'you have a decrease : ' . $n
                ];

                $myList->push($myObject);
            }
        }
        return response()->json([
            "inventory results" =>  $myList
        ], 200);
    }

    public function cost1(Request $request)
{
    try {
        $request->validate([
            "warehouse_id" => "required",
            "costs" => "required|array",
            "costs.*.product_id" => "required",
            "costs.*.price" => "required|integer",
        ]);
    } catch (Exception $exc) {
        return response()->json(["error" => $exc->getMessage()], 400);
    }

    $myList = collect();
    $warehouse_id = $request->warehouse_id;
    $costs = $request->costs;

    $totalCost = 0;

    foreach ($costs as $costItem) {
        $product_id =  $costItem['product_id'];
        $price =  $costItem['price'];

        $inventory = Inventory::where([
            'warehouse_id' => $warehouse_id,
            'product_id' => $product_id
        ])->first();

        $amount = $inventory ? $inventory['amount'] : 0;
        $cost =  $amount * $price;

        $totalCost += $cost;

        $product = Product::where('id', $product_id)->first();

        $myObject = (object) [
            'name' => $product ? $product->name : "Unknown",
            'cost' => $cost
        ];

        $myList->push($myObject);
    }

    return response()->json([
        "products" => $myList,
        "totalCost" => $totalCost
    ], 200);
}

public function convertCurrency(Request $request)
{
    $request->validate([
        "from" => "required|string",
        "to" => "required|string",
        "values" => "required|array",
    ]);

    $from = strtoupper($request->from);
    $to = strtoupper($request->to);
    $values = $request->values;

    $apiKey = '7ff4dd3a9897e3411426f5e7'; // يجب تعريفه أولاً

    // تحقق من العملات المدعومة
    $supportedResponse = Http::get("https://v6.exchangerate-api.com/v6/$apiKey/codes");
    if ($supportedResponse->failed()) {
        return response()->json(["error" => "Failed to fetch supported currencies"], 500);
    }

    $supported = array_column($supportedResponse->json()['supported_codes'], 0);

    if (!in_array($from, $supported) || !in_array($to, $supported)) {
        return response()->json(["error" => "One or both currencies are invalid"], 400);
    }

    $url = "https://v6.exchangerate-api.com/v6/$apiKey/pair/$from/$to";
    $response = Http::get($url);

    if ($response->failed()) {
        return response()->json(["error" => "Currency conversion failed"], 500);
    }

    $rate = $response->json()['conversion_rate'] ?? null;
    if (!$rate) {
        return response()->json(["error" => "Invalid currency"], 400);
    }

    $convertedValues = array_map(fn($val) => round($val * $rate, 2), $values);

    return response()->json([
        "rate" => $rate,
        "from" => $from,
        "to" => $to,
        "original" => $values,
        "converted" => $convertedValues
    ], 200);
}

   public function getSupplyPlansByWarehouse($warehouseId)
   {
    $plans = SupplyPlane::with(['branch', 'warehouse', 'product'])
        ->where('warehouse_id', $warehouseId)
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy(function($plan) {
            return $plan->branch_id . '-' . $plan->warehouse_id;
        })
        ->map(function($group) {
            $first = $group->first();
            $governorateId = $first->branch->governorate_id;
             $governorateName = Governorate::find($governorateId)->name;


            return [
                'branchName' => $first->branch->name,
                'warehouseName' => $first->warehouse->name,
                'warehouseId' => $first->warehouse_id,
                'governorate' => $governorateName,
                'branchId' => $first->branch_id,
                'algorithmId' => $first->algorithm_id,
                'productQuantities' => $group->mapWithKeys(function($item) {
                    return [$item->product->name => $item->amount];
                }),
                'createdAt' => $first->created_at,
                'lastUpdated' => $first->updated_at,
            ];
        })
        ->values();

    return response()->json($plans);
   }



}
