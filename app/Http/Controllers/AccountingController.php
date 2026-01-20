<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Exception;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductInBranch;
use App\Models\Warehouse;

class AccountingController extends Controller
{
      public function AddProduct(Request $request)
    {

           $request->validate([
            "name" => "required",
            "type" => "required"
        ]);

        $product = new Product();


        if ($request->hasFile('image')){
        $image = $request->file('image');
        $name = time().'.'.$image->extension();
        $path = $image->move('images',$name);
        $path = (string) $path;
        } else{
        $path = null;
       }

        $product->name =  $request->name;
        $product->color =  $request->color;
        $product->path =  $path;
        $product->price =  $request->price;
        $type =  $request->type;
        $category = Category::where('type', $type )->first();
        $category_id = $category['id'];
        $product->category_id =  $category_id;
        $product->save();

        $Warehouse = Warehouse::get();
        foreach($Warehouse as $warehouse){

            $inventory = new Inventory();
             $inventory->warehouse_id =$warehouse->id;
             $inventory->product_id =  $product->id;
             $inventory->size = 0;
             $inventory->amount = 0;

               $inventory->save();
        }

         $branches = Branch::get();
        foreach($branches as $branches){

            $ProductInBranch = new ProductInBranch();
             $ProductInBranch->branch_id =$branches->id;
             $ProductInBranch->product_id =  $product->id;
             $ProductInBranch->size = 0;
             $ProductInBranch->amount = 0;

               $ProductInBranch->save();
        }

        return response()->json([
            "message" => "product created successfully ",

        ], 200);
    }



}
