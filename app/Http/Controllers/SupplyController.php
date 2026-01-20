<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Algorithm;
use App\Models\BranchAlgorithm;
use App\Models\Governorate;
use App\Models\Inventory;
use App\Models\Warehouse;
use App\Models\SupplyPlane;
use App\Models\ProductInBranch;
use App\Models\UserBranch;
use Illuminate\Http\Request;



class SupplyController extends Controller
{

    public function distribute(Request $request, string $algorithmName)
    {
        $branchNames = $request->branchNames;
        $productNames = $request->productNames;

        $branches = Branch::whereIn('name', $branchNames)->get(['id', 'name', 'governorate_id']);
        $products = Product::whereIn('name', $productNames)->get(['id', 'name']);
        $productIds = $products->pluck('id')->toArray();
        $algorithm = Algorithm::where('name', $algorithmName)->firstOrFail();

        $results = [];

        $branchesGrouped = $branches->groupBy('governorate_id');

        foreach ($branchesGrouped as $governorateId => $groupedBranches) {
            $branchIds = $groupedBranches->pluck('id')->toArray();
            $governorateName = Governorate::find($governorateId)->name;
            $branchProducts = ProductInBranch::whereIn('branch_id', $branchIds)
                ->whereIn('product_id', $productIds)
                ->get();

            // حساب النقص لكل فرع ومنتج
            $neededQuantities = [];
            foreach ($branchProducts as $bp) {
                $missing = $bp->size - $bp->amount;
                if ($missing > 0) {
                    $neededQuantities[$bp->product_id][$bp->branch_id] = $missing;
                }
            }

            if (empty($neededQuantities)) continue;

            // جلب مخزون المنتجات في مستودعات المحافظة
            $totalAvailablePerProduct = Inventory::whereIn('warehouse_id', function ($q) use ($governorateId) {
                $q->select('id')->from('warehouses')->where('governorate_id', $governorateId);
            })
                ->whereIn('product_id', $productIds)
                ->selectRaw('product_id, SUM(amount) as total_amount')
                ->groupBy('product_id')
                ->pluck('total_amount', 'product_id')
                ->toArray();

            // جلب أثقال الفروع
            $weights = BranchAlgorithm::whereIn('branch_id', $branchIds)
                ->where('algorithm_id', $algorithm->id)
                ->pluck('weight', 'branch_id')
                ->toArray();

            foreach ($neededQuantities as $productId => $branchNeeds) {
                $totalNeeded = array_sum($branchNeeds);
                $available = $totalAvailablePerProduct[$productId] ?? 0;
                if ($available <= 0) continue;

                $productName = $products->firstWhere('id', $productId)->name;

                if ($available >= $totalNeeded) {
                    // توزيع مباشر بناءً على النقص فقط
                    foreach ($branchNeeds as $branchId => $missingQty) {
                        $branchName = $groupedBranches->firstWhere('id', $branchId)->name;
                        $results[$branchId]['branch_name'] = $branchName;
                        $results[$branchId]['products'][$productName] = $missingQty;
                        $results[$branchId]['governorate'] = $governorateName;
                    }
                } else {
                    // توزيع حسب الأثقال
                    $totalWeight = 0;
                    foreach ($branchNeeds as $branchId => $_) {
                        $totalWeight += $weights[$branchId] ?? 1;
                    }

                    foreach ($branchNeeds as $branchId => $_) {
                        $branchName = $groupedBranches->firstWhere('id', $branchId)->name;
                        $weight = $weights[$branchId] ?? 1;
                        $portion = floor(($weight / $totalWeight) * $available);

                        if ($portion > 0) {
                            $results[$branchId]['branch_name'] = $branchName;
                            $results[$branchId]['products'][$productName] = $portion;
                            $results[$branchId]['governorate'] = $governorateName;
                        }
                    }
                }
            }
        }

        // تحويل النتائج إلى قائمة مفهومة
        $formattedResults = [];
        foreach ($results as $branchId => $data) {
            $formattedResults[] = [
                'branch_name' => $data['branch_name'],
                'products' => $data['products'],
                'governorate' => $data['governorate'],
            ];
        }

        return response()->json([
            'algorithm_id' => $algorithm->id,
            'algorithm_name' => $algorithm->name,
            'result' => $formattedResults
        ], 200);
    }


    public function confirmDistribute(Request $request)
    {
        $supplyGroups = $request->supplies;
        $algorithmId = $request->algorithm_id;

        DB::transaction(function () use ($supplyGroups, $algorithmId) {

            // 1) تجميع الفروع حسب المحافظة
            $groupsByGovernorate = collect($supplyGroups)->groupBy(function ($group) {
                $branch = Branch::where('name', $group['branch_name'])->firstOrFail();
                return $branch->governorate_id;
            });

            foreach ($groupsByGovernorate as $governorateId => $groups) {
                // الفروع ضمن المحافظة
                $branchNames = collect($groups)->pluck('branch_name')->toArray();
                $branches = Branch::whereIn('name', $branchNames)->get(['id', 'name']);
                $branchIds = $branches->pluck('id')->toArray();

                // المستودعات ضمن المحافظة
                $warehouses = Warehouse::where('governorate_id', $governorateId)->get();
                $warehouseIds = $warehouses->pluck('id')->toArray();

                // 2) تجميع الطلبات (فرع → منتجات)
                $requested = [];
                foreach ($groups as $group) {
                    $branch = $branches->firstWhere('name', $group['branch_name']);
                    foreach ($group['products'] as $productName => $requestedAmount) {
                        $product = Product::where('name', $productName)->firstOrFail();
                        $productId = $product->id;
                        $requested[$productId]['product'] = $product;
                        $requested[$productId]['branches'][$branch->id] = max(0, $requestedAmount);
                    }
                }

                // 3) التوزيع الفعلي
                foreach ($requested as $productId => $data) {
                    $product = $data['product'];
                    $branchNeeds = $data['branches'];

                    // مجموع المطلوب
                    $totalNeeded = array_sum($branchNeeds);

                    // مجموع المتوفر
                    $totalAvailable = Inventory::whereIn('warehouse_id', $warehouseIds)
                        ->where('product_id', $productId)
                        ->sum('amount');

                    if ($totalAvailable <= 0) {
                        throw new \Exception("لا توجد كميات متاحة من المنتج ({$product->name}) في المحافظة.");
                    }

                    $finalPlan = [];

                    if ($totalAvailable >= $totalNeeded) {
                        // ✅ الكمية تكفي → أعط كل فرع كامل طلبه
                        $finalPlan = $branchNeeds;
                    } else {
                        // ❌ الكمية لا تكفي → وزع حسب الأثقال
                        $weights = BranchAlgorithm::whereIn('branch_id', $branchIds)
                            ->where('algorithm_id', $algorithmId)
                            ->pluck('weight', 'branch_id')
                            ->toArray();

                        $totalWeight = 0;
                        foreach ($branchNeeds as $branchId => $_) {
                            $totalWeight += $weights[$branchId] ?? 1;
                        }

                        foreach ($branchNeeds as $branchId => $_) {
                            $weight = $weights[$branchId] ?? 1;
                            $portion = floor(($weight / $totalWeight) * $totalAvailable);
                            if ($portion > 0) {
                                $finalPlan[$branchId] = $portion;
                            }
                        }
                    }

                    // 4) التنفيذ: خصم من المستودعات + إضافة للفروع + سجل توريد
                    foreach ($finalPlan as $branchId => $amountToDeliver) {
                        $bp = ProductInBranch::where('product_id', $productId)
                            ->where('branch_id', $branchId)
                            ->firstOrFail();

                        $remaining = $amountToDeliver;

                        foreach ($warehouses as $wh) {
                            if ($remaining <= 0) break;

                            $inv = Inventory::where('product_id', $productId)
                                ->where('warehouse_id', $wh->id)
                                ->first();

                            if (!$inv || $inv->amount <= 0) continue;

                            $take = min($remaining, $inv->amount);

                            SupplyPlane::create([
                                'algorithm_id'   => $algorithmId,
                                'user_id'        => auth()->id(),
                                'product_id'     => $productId,
                                'warehouse_id'   => $wh->id,
                                'branch_id'      => $branchId,
                                'amount'         => $take,
                                'deploymentDate' => now(),
                                'date'           => now(),
                                'exportDate'     => now(),
                                'driverName'     => 'mahmood',
                            ]);

                            // تحديث المستودع والفرع
                            $inv->amount -= $take;
                            $inv->save();

                            $bp->amount += $take;
                            $bp->save();

                            $remaining -= $take;
                        }

                        if ($remaining > 0) {
                            throw new \Exception("لم يتم تلبية الكمية المطلوبة كاملة للمنتج ({$product->name}).");
                        }
                    }
                }
            }
        });

        return response()->json(['status' => 'confirmed']);
    }



    public function branches()
    {
        $branches = Branch::orderBy('name')->pluck('name')->toArray();

        return response()->json([
            'branches' => $branches
        ], 200);
    }


    public function products()
    {
        $products = Product::orderBy('name')->pluck('name')->toArray();

        return response()->json([
            'products' => $products
        ], 200);
    }

    public function warehouses()
    {
        $warehouses = Warehouse::orderBy('name')->pluck('name')->toArray();

        return response()->json([
            'warehouses' => $warehouses
        ], 200);
    }


    public function storeAlgorithmWithWeights(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:algorithms,name',
            'branches' => 'required|array',
            'branches.*.branch' => 'required|exists:branches,name',
            'branches.*.weight' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            // 1. إنشاء الخوارزمية
            $algorithm = Algorithm::create([
                'name' => $validated['name'],
                'description' => 'fgyfgy'
            ]);

            // 2. ربطها بالأفرع مع الأثقال
            foreach ($validated['branches'] as $branchData) {
                $branch = Branch::where('name', $branchData['branch'])->first();
                $id = $branch['id'];
                BranchAlgorithm::create([
                    'algorithm_id' => $algorithm->id,
                    'branch_id' => $id,
                    'weight' => $branchData['weight'],
                ]);
            }
        });

        return response()->json([
            'message' => 'algorithm added successfuly'
        ], 200);
    }

    public function updateAlgorithmWeights(Request $request, $id)
    {
        $validated = $request->validate([
            'branches' => 'required|array',
            'branches.*.branch' => 'required|exists:branches,name',
            'branches.*.weight' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated, $id) {
            // 1. جلب الخوارزمية
            $algorithm = Algorithm::findOrFail($id);

            // 2. تحديث أو إدراج العلاقات
            foreach ($validated['branches'] as $branchData) {
                $branch = Branch::where('name', $branchData['branch'])->firstOrFail();

                BranchAlgorithm::updateOrCreate(
                    [
                        'algorithm_id' => $algorithm->id,
                        'branch_id' => $branch->id,
                    ],
                    [
                        'weight' => $branchData['weight'],
                    ]
                );
            }
        });

        return response()->json([
            'message' => 'algorithm branches updated successfully'
        ], 200);
    }


    public function deleteAlgorithm($id)
    {
        DB::transaction(function () use ($id) {
            BranchAlgorithm::where('algorithm_id', $id)->delete();
            Algorithm::where('id', $id)->delete();
        });

        return response()->json(['message' => 'تم حذف الخوارزمية بنجاح.']);
    }

    public function algorithm()
    {
        $algorithm = Algorithm::orderBy('name')->pluck('name')->toArray();

        return response()->json([
            'algorithm' => $algorithm
        ], 200);
    }

    public function getAlgorithmsWithWeights()
    {
        $algorithms = Algorithm::with(['branches' => function ($query) {
            $query->select('branches.id', 'branches.name');
        }])->get();

        $data = $algorithms->map(function ($algorithm) {
            return [
                'id' => $algorithm->id,
                'name' => $algorithm->name,
                'created_at' => $algorithm->created_at,
                'last_updated' => $algorithm->updated_at,
                'branches' => $algorithm->branches->map(function ($branch) use ($algorithm) {
                    return [
                        'branch' => $branch->name,
                        'weight' => $branch->pivot->weight,
                    ];
                }),
            ];
        });

        return response()->json([
            'data' => $data
        ], 200);
    }




    public function getBranchesByProduct(Request $request)
    {
        $productName = $request->input('productName');      // مثال: "Manga"
        if (!$productName) {
            return response()->json(['error' => 'productName is required'], 422);
        }

        $product = Product::where('name', $productName)->first();   // حسّاس لحالة الأحرف
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }
        $productId = $product->id;

        /* 3️⃣ الاستعلام عن الفروع التي تمتلك هذا المنتج */
        $data = Branch::query()
            ->whereHas('products', fn($q) => $q->where('products.id', $productId))
            ->with([
                'products' => fn($q) => $q->where('products.id', $productId),
            ])
            ->get()

            /* 4️⃣ إعادة التشكيل: صفّ مسطَّح لكل فرع */
            ->map(function ($branch) {
                $product = $branch->products->first();   // المنتج الوحيد المحمَّل
                return [
                    'branch_id'    => $branch->id,
                    'branch'       => $branch->name,
                    'product_id'   => $product?->id,
                    'description'  => $product?->description,
                    'product_name' => $product?->name,
                    'amount'       => $product?->pivot->amount,
                    'size'         => $product?->pivot->size,
                ];
            })
            ->values();


        $totalAmount = $data->sum('amount');

        return response()->json([
            'data'        => $data,
            'totalAmount' => $totalAmount,
        ], 200);
    }



    public function getProductsByBranch(Request $request)
    {
        $branchName = $request->input('branchName');
        if (!$branchName) {
            return response()->json(['error' => 'branchName is required'], 422);
        }

        $branch = Branch::where('name', $branchName)->first();
        if (!$branch) {
            return response()->json(['error' => 'Branch not found'], 404);
        }

        $data = Product::whereHas('branches', fn($q) => $q->where('branches.id', $branch->id))
            ->with(['branches' => fn($q) => $q->where('branches.id', $branch->id)])
            ->get()
            ->map(function ($product) {
                $b = $product->branches->first();   // فرع واحد
                return [
                    'product_id'   => $product->id,
                    'material'     => $product->name,
                    'branch_id'    => $b->id,
                    'description'  => $product->description,
                    'branch'       => $b->name,
                    'amount'       => $b->pivot->amount,
                    'size'         => $b->pivot->size,
                ];
            })
            ->values();

        $totalAmount = $data->sum('amount');

        return response()->json([
            'data'        => $data,
            'totalAmount' => $totalAmount,
        ], 200);
    }




    public function getWarehousesByProduct(Request $request)
    {
        $productName = $request->input('productName'); // مثال: "Manga"
        if (!$productName) {
            return response()->json(['error' => 'productName is required'], 422);
        }

        $product = Product::where('name', $productName)->first();   // حسّاس لحالة الأحرف
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }
        $productId = $product->id;

        /* الاستعلام عن الفروع التي تمتلك هذا المنتج */
        $data = Warehouse::query()
            ->whereHas('products', fn($q) => $q->where('products.id', $productId))
            ->with([
                'products' => fn($q) => $q->where('products.id', $productId),
            ])
            ->get()

            /* إعادة التشكيل: صفّ مسطَّح لكل فرع */
            ->map(function ($warehouse) {
                $product = $warehouse->products->first();   // المنتج الوحيد المحمَّل
                return [
                    'warehouse_id' => $warehouse->id,
                    'branch'       => $warehouse->name,
                    'product_id'   => $product?->id,
                    'description'  => $product?->description,
                    'product_name' => $product?->name,
                    'amount'       => $product?->pivot->amount,
                    'size'         => $product?->pivot->size,
                ];
            })
            ->values();

        // حساب مجموع الكمية
        $totalAmount = $data->sum('amount');

        return response()->json([
            'data'        => $data,
            'totalAmount' => $totalAmount,
        ], 200);
    }



    public function getProductsByWarehouse(Request $request)
    {
        $warehouseName = $request->input('warehouseName');
        if (!$warehouseName) {
            return response()->json(['error' => 'warehouseName is required'], 422);
        }

        $warehouse = Warehouse::where('name', $warehouseName)->first();
        if (!$warehouse) {
            return response()->json(['error' => 'Branch not found'], 404);
        }

        $data = Product::whereHas('warehouses', fn($q) => $q->where('warehouses.id', $warehouse->id))
            ->with(['warehouses' => fn($q) => $q->where('warehouses.id', $warehouse->id)])
            ->get()
            ->map(function ($product) {
                $w = $product->warehouses->first();   // مستودع واحد
                return [
                    'product_id'   => $product->id,
                    'material'     => $product->name,
                    'branch_id'    => $w->id,
                    'description'  => $product->description,
                    'branch'       => $w->name,
                    'amount'       => $w->pivot->amount,
                    'size'         => $w->pivot->size,
                ];
            })
            ->values();


        $totalAmount = $data->sum('amount');

        return response()->json([
            'data' => $data,
            'totalAmount' => $totalAmount
        ], 200);
    }

    public function getAllSupplyPlans()
    {
        $plans = SupplyPlane::with(['branch', 'warehouse', 'product'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($plan) {
                return $plan->branch_id . '-' . $plan->warehouse_id . '-' . $plan->created_at;
            })
            ->map(function ($group) {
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
                    'productQuantities' => $group->mapWithKeys(function ($item) {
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
