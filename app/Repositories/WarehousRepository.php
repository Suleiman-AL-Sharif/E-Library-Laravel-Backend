<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\File;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Invite;
use App\Models\Report;
use App\Models\WaitFile;
use App\Notifications\Invit;
use Illuminate\Http\Request;



class WarehousRepository
{

    public function getAllUsers()
    {
        return User::all();
    }


    public function getOneUser($id)
    {
        return  User::where('id', $id)->first();
    }







}

