<?php

namespace App\Http\Controllers;

use App\Mail\CodeMail;
use App\Mail\TestMail;
use App\Models\User;
use App\Models\Book;
use App\Models\UserBranch;
use App\Models\WarehouseUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserController extends Controller
{



   public function login(Request $request)
{
    $login_data = $request->validate([
        "email" => "required",
        "password" => "required",
    ]);

    if (!auth()->attempt($login_data)) {
        return response()->json([
            "status" => false,
            "message" => "Invalid credentials"
        ], 401);
    }

    $user = auth()->user();
    $token = $user->createToken("auth_token")->accessToken;
    $type = $user->type;
    $email = $user->email;

    // إرسال البريد
   // Mail::to($email)->send(new TestMail($user->name));

    $related_id = 0;

    if ($type == 'Warehouse') {
    $related_id = WarehouseUser::where('user_id', $user->id)->value('warehouse_id') ?? 0;
} elseif ($type == 'Branch') {
    $related_id = UserBranch::where('user_id', $user->id)->value('branch_id') ?? 0;
}

    return response()->json([
        "token" => $token,
        "type" => $type,
        "relatedId" => $related_id,
    ], 200);
 }


   public function logout(Request $request){


      $token = $request->user()->token();

      $token->revoke();

      return response()->json([
         "status"=>true,
         "message"=>"logged out successfully ",

        ]);
   }



   public function forget(Request $request){

   $email = $request->email;
    $randomCod = rand(100000,999999);

    $user = User::where('email',$email)->first();
    if($user != null){
    $user['code']= $randomCod ;
    $user->save();

    Mail::to($email)->send(new CodeMail( $randomCod));

    return response()->json([
        "message"=>$randomCod,
    ],200);

    }else{

    return response()->json([
        "message"=>"the accaunt is not true",
    ],201);

     }
   }

public function interCode(Request $request){

    $email = $request->email;
    $intercode = $request->intercode;
    $user = User::where('email',$email)->first();
    $code= $user->code;

    if( $intercode == $code){
        $user->iscode = true;
        $user->save();

        return response()->json([
            "message"=>"Now You Can Change Password",
        ],200);
    }else{
        return response()->json([
            "message"=>"Please Inter The Right Code",
        ],201);

    }
}

public function changPassword(Request $request){

      $email = $request->email;
   $user = User::where('email',$email)->first();
   if($user->iscode==true){
    $user->password =bcrypt($request->password);
    $user->iscode= false;
    $user->save();

    return response()->json([
        "message"=>"the password changed successfully",
    ],200);
   }else{
    return response()->json([
        "message"=>"you cant change the password",
    ],201);

   }

}



 public function edit(Request $request){


    if ($request->hasFile('image')){
      $image = $request->file('image');
      $name = time().'.'.$image->extension();
      $path = $image->move('images',$name);
      $path = (string) $path;
    } else{
      $path = null;
    }

    $user = User::where('id',auth()->user()->id)->first();

    if (isset($request->name)) {
        $user->name = $request->name;
    }
    if (isset($request->location)) {
        $user->location = $request->location;
    }
    if (isset($request->birthDate)) {
        $birthDate = $request->birthDate;
        $birthDate1 =  Carbon::parse($birthDate)->format('Y-m-d');
        $user->birthDate1 = $birthDate1;
    }
    if (isset($request->phone_n)) {
        $user->phone_n = $request->phone_n;

    }
    if (isset($request->deatils)) {
        $user->deatils = $request->deatils;

    }
    if (isset($request->password)) {
        $user->password =bcrypt($request->password);

    }
    if (isset($request->image)) {
        $user->image = $request->image;
    }

    $user->save();
    return response()->json([
    "message"=>"user updated"
    ],201);
   }

 }

