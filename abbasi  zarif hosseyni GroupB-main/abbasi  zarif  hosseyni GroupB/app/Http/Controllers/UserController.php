<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserUpdateRequest;
use App\Http\Resources\UserInfoResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function createToken( User $user)
    {
        $userToken = $user->createToken('user | Api');
        return response()->json([
            'message' => 'توکن کاربربا موفقیت صادر شد' ,
            'token'=>$userToken->plainTextToken,
            'user'=> $user
        ],200);

    }

    public function update(UserUpdateRequest $userUpdateRequest,User $user)
    {
        //$user->update();
        //dd($userUpdateRequest->all());

        $user->update($userUpdateRequest->all());
        $user=User::find($user->id);
        return response()->json([
            'message' => 'update info user has been successfully',
            'data' => new UserInfoResource($user)
        ],200);
    }
}
