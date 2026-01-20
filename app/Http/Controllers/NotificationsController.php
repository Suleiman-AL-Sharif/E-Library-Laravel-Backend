<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Comment;

use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    public function getNotificationCount(){

        $notiCount = auth()->user()->unreadNotifications->count();
        return response()->json([
            "notiCount" => $notiCount
        ], 200);

    }

    public function getNotification(){
        $myList = collect();
        foreach( auth()->user()->unreadNotifications as $Notifications){
         $name =  $Notifications->data['name'];
         $comment = $Notifications->data['commentText'];
         $comment_id = $Notifications->data['comment_id'];
         $image = $Notifications->data['image'];


         $myObject = (object) [
            'name' => $name,
            'comment' => $comment,
            'comment_id' => $comment_id,
            'image'=> $image
        ];
        $myList->push($myObject);
        }

        return response()->json([
            "Notification" => $myList
        ], 200);

    }

    public function readNotification($id){

        $comment = Comment::findorFail($id);
        $GetId = DB::table('notifications')->where('data->comment_id',$id)->pluck('id');
        DB::table('notifications')->where('id',$GetId)->update(['read_at'=>now()]);
        return response()->json([
            "message" => 'notification read'
        ], 200);

    }

    public function markAllRead (){

        $user = User::find( auth()->user()->id);
        foreach( $user->unreadNotifications as $Notifications){
            $Notifications->markAsRead();
        }
        return response()->json([
            "message" => 'allnotification read'
        ], 200);

    }

    public function allNotification(){

        $myList = collect();
        foreach( auth()->user()->notifications as $Notifications){
         $name =  $Notifications->data['name'];
         $comment = $Notifications->data['commentText'];
         $comment_id = $Notifications->data['comment_id'];


         $myObject = (object) [
            'name' => $name,
            'comment' => $comment,
            'comment_id' => $comment_id
        ];
        $myList->push($myObject);
        }

        return response()->json([
            "Notification" => $myList
        ], 200);

    }
}
