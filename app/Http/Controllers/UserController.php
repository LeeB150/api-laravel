<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function prueba() {
        return 'Hola mundo desde laravel API desde el controller';
    }

    public function getAll () 
    {
        $users = User::all();
        return response()->json(['data' => $users],200);
    }

    public function getById(string $id) {
        $user = User::find($id);

        if(!$user) return response()->json(['mesagge'=>"The user with id: $id doesn't exist!"], 404);

        return response()->json(['data' => $user],200);
    }

    public function create(Request $request) {
        $userName = $request->input('name');
        $userFound = User::where('name',$userName)->first();

        if($userFound) return response()->json(['mesagge'=>"The user with name: $userName already exist!"], 409);

        $user = User::create([
            'name' => $request->input('name'),
            'age' => $request->input('age'),
            'is_active' => $request->input('is_active')
        ]);

        return response()->json([
            'message' => 'User created',
            'user' => $user
        ],201);
    }

    public function update(Request $request, string $id){
        $user = User::find($id);
        if(!$user) return response()->json(['mesagge'=>"The user with id: $id doesn't exist!"], 404);

        $user->update([
            'name' => $request->input('name'),
            'age' => $request->input('age'),
            'is_active' => $request->input('is_active'),
        ]);

        return response()->json([
            'mesagge' => 'user updated',
            'user' => $user
        ],200);
    }

    public function delete(string $id){
        $user = User::find($id);
        if(!$user) return response()->json(['mesagge'=>"The user with id: $id doesn't exist!"], 404);
        
        $user->delete();

        return response()->noContent();
    }
}
