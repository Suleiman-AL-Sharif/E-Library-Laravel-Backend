<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AddComment extends Notification
{
    use Queueable;

    private $comment_id;
    private $commentText;
    private $name;
    private $image;

    public function __construct($comment_id,$commentText,$name,$image)
    {
        $this->comment_id = $comment_id ;
        $this->commentText = $commentText ;
        $this->name = $name ;
        $this->image = $image ;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }


    public function toArray($notifiable)
    {
        return [
           'comment_id' => $this->comment_id,
           'commentText' => $this->commentText,
           'name'=> $this->name,
           'image'=> $this->image
        ];
    }
}
