<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id', 'desc')->get();

        return view('admin.users', compact('users'));
    }

    // 🔥 User Delete Function
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        // prevent admin from deleting himself
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', "You cannot delete your own admin account.");
        }

        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully.');
    }
}
