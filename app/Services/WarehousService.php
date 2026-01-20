<?php

namespace App\Services;

use App\Models\GroupUser;
use Illuminate\Http\Request;
use App\Events\FileModified;
use App\Notifications\Invit;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
use Stichoza\GoogleTranslate\GoogleTranslate;
use App\Models\Group;
use App\Models\User;
use Exception;
use App\Models\File;
use Carbon\Carbon;
use App\Repositories\WarehousRepository;
use App\Http\Controllers\NotificationsController;



class GroupService
{

    protected $groupRepository;

    public function __construct(WarehousRepository $groupRepository)
    {
        $this->groupRepository = $groupRepository;
    }












}
