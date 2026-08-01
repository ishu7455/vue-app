<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Inertia\Inertia;
use App\Data\UserData;

class UserController extends Controller
{
    public function index()
    {   
         $users = User::with('role')->get();

        $users = UserData::collect($users);
        //return $users;
        //dd($users->toArray());
        return Inertia::render('Home', [
            'users' => $users,
        ]);
    }

    public function create($id = null)
    {
        $user = $id ? User::find($id) : null;
        $roles = Role::all();
        return Inertia::render('create', [
            'user' => $user,
            'roles' => $roles,
        ]);
    }

    public function store(Request $request)
    {
       // dd($request->all());
        $user = User::updateOrCreate(
            ['id' => $request->id],
            $request->only(['name', 'email', 'password', 'status', 'role_id'])
        );
        return redirect()->back()->with(
            'message',
            'User saved successfully'
        );
    }

    public function delete($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->delete();
            return redirect()->back()->with(
                'message',
                'User deleted successfully'
            );
        }
        return redirect()->back()->with(
            'message',
            'User not found'
        );
    }
}
