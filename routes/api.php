<?php

use App\Http\Controllers\LibraryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProjectManagerController;
use App\Http\Controllers\AccountingController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\SupplyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('login', [UserController::class, 'login']);



Route::post('forget', [UserController::class, 'forget']);
Route::post('interCode', [UserController::class, 'interCode']);
Route::post('changPassword', [UserController::class, 'changPassword']);

Route::group(['middleware' => ['auth:api']], function () {
    Route::get('getRequirement/{type}', [ProjectManagerController::class, 'getRequirement']);
    Route::get('products', [SupplyController::class, 'products']);
    Route::get('expiry', [InventoryController::class, 'checkExpiredProducts']);
    Route::get('product/{id}', [InventoryController::class, 'product']);
});


Route::group(['middleware' => ['auth:api', 'CheckWarehouse']], function () {
    Route::post('edit_siz', [InventoryController::class, 'edit_siz']);
    Route::post('review/{method}', [InventoryController::class, 'review']);
    Route::get('dateImport', [InventoryController::class, 'dateImport']);
    Route::get('dateExport', [InventoryController::class, 'dateExport']);
    Route::post('corrupted', [InventoryController::class, 'corrupted1']);
    Route::get('dateLost', [InventoryController::class, 'dateLost']);
    Route::post('import', [InventoryController::class, 'import1']);
    Route::post('export/{method}', [InventoryController::class, 'export1']);
    Route::post('cost', [InventoryController::class, 'cost1']);
    Route::get('count/{warehouse_id}', [InventoryController::class, 'product_count']);
    Route::post('add_employee', [InventoryController::class, 'add_employee']);
    Route::post('convert-currency', [InventoryController::class, 'convertCurrency']);
    Route::post('inventory', [InventoryController::class, 'inventory1']);
    Route::get('getSupplyPlansByWarehouse/{warehouseId}', [InventoryController::class, 'getSupplyPlansByWarehouse']);
});


Route::group(['middleware' => ['auth:api', 'CheckProjectManager']], function () {
    Route::post('register', [ProjectManagerController::class, 'register']);
    Route::post('createWarehouse', [ProjectManagerController::class, 'createWarehouse']);
    Route::post('createBranch', [ProjectManagerController::class, 'createBranch']);
    Route::post('nudge/{id}/{type}', [ProjectManagerController::class, 'nudge']);
    Route::get('getPurchaseOrder', [ProjectManagerController::class, 'getPurchaseOrder']);
    Route::get('acceptPurchaseOrder/{order_id}', [ProjectManagerController::class, 'acceptPurchaseOrder']);
});

Route::group(['middleware' => ['auth:api', 'CheckMaintenance']], function () {
    Route::post('getEquipmentByBranch', [MaintenanceController::class, 'getEquipmentByBranch']);
    Route::post('getBranchesByEquipment', [MaintenanceController::class, 'getBranchesByEquipment']);
    Route::post('createEquipment', [MaintenanceController::class, 'createEquipment']);
    Route::get('getEquipments/{type}', [MaintenanceController::class, 'getEquipments']);
    Route::get('equipment/{type}', [MaintenanceController::class, 'equipment']);
    Route::post('createPurchaseOrder', [MaintenanceController::class, 'createPurchaseOrder']);
    Route::post('corruptedEquipment', [MaintenanceController::class, 'corruptedEquipment']);
    Route::get('getSAndMRequirement/{type}', [MaintenanceController::class, 'getSupportAndMaintenanceRequirement']);
    Route::post('addNote/{id}/{type}', [MaintenanceController::class, 'addNote']);
    Route::get('completeRequirement/{id}/{type}', [MaintenanceController::class, 'completeRequirement']);
    Route::get('getRequestsWithNudges/{type}', [MaintenanceController::class, 'getRequestsWithNudges']);
    Route::post('updateEquipment/{id}',[MaintenanceController::class,'updateEquipment']);
    Route::get('deleteEquipment/{id}',[MaintenanceController::class,'deleteEquipment']);
});

Route::group(['middleware' => ['auth:api', 'CheckSupply']], function () {
    Route::post('getProductsByBranch', [SupplyController::class, 'getProductsByBranch']);
    Route::post('getBranchesByProduct', [SupplyController::class, 'getBranchesByProduct']);
    Route::get('branches', [SupplyController::class, 'branches']);
    Route::get('algorithm', [SupplyController::class, 'algorithm']);
    Route::get('warehouses', [SupplyController::class, 'warehouses']);
    Route::post('getWarehousesByProduct', [SupplyController::class, 'getWarehousesByProduct']);
    Route::post('getProductsByWarehouse', [SupplyController::class, 'getProductsByWarehouse']);
    Route::post('storeAlgorithmWithWeights', [SupplyController::class, 'storeAlgorithmWithWeights']);
    Route::get('getAlgorithmsWithWeights', [SupplyController::class, 'getAlgorithmsWithWeights']);
    Route::post('distribute/{algorithmName}', [SupplyController::class, 'distribute']);
    Route::post('confirmDistribute', [SupplyController::class, 'confirmDistribute']);
    Route::get('getAllSupplyPlans', [SupplyController::class, 'getAllSupplyPlans']);
    Route::get('deleteAlgorithm/{id}', [SupplyController::class, 'deleteAlgorithm']);
    Route::post('updateAlgorithmWeights/{id}', [SupplyController::class, 'updateAlgorithmWeights']);
});

Route::group(['middleware' => ['auth:api', 'CheckAccounting']], function () {
    Route::post('AddProduct', [AccountingController::class, 'AddProduct']);
});
