<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Paso 4: listar usuarios y contar
    public function index()
    {
        $users = User::all();
        $count_users = $users->count(); 
        return view('dashboard', [
            'users'    => $users,
            'count_users' => $count_users,
        ]);
    }

    // Paso 6: eliminar usuario por id
    public function delete($id)
    {
        User::findOrFail($id)->delete();

        return redirect()->route('dashboard');
    }

    public function show($id){
        $user = User::findOrFail($id);
        return view('viewUser', [
            'user' => $user
        ]);
    }

    public function store(Request $request){
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);
        
        return redirect()->route('dashboard');
    }

    public function update( $id){
        $user = User::find($id);
        $user->update([
            'name' => 'Updated: ' . $user->name,
        ]);
        
        return redirect()->route('dashboard');
    }
}

