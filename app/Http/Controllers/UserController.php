<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
   public function users()
   {
      $users = User::orderBy('created_at', 'desc')->get();
      return view('dashboard.users.index', compact('users'));
   }

   public function edit($id)
   {
      $user = User::findOrFail($id);
      return view('dashboard.users.edit', compact('user'));
   }

   public function update(Request $request, $id)
   {
      $request->validate([
         'name'   => 'required|string|max:255',
         'email'  => 'required|email|unique:users,email,' . $id,
         'role'   => 'required',
         'status' => 'required',
      ]);

      $user = User::findOrFail($id);
      $user->update($request->only('name', 'email', 'role', 'status'));

      return redirect()->route('dashboard.users')->with('success', 'User updated successfully!');
   }

   public function destroy($id)
   {
      $user = User::findOrFail($id);
      $user->delete();

      return redirect()->route('dashboard.users')->with('success', 'User deleted successfully!');
   }
}
