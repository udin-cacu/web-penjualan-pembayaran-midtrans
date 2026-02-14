<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;
use App\Models\Users;
use Auth;

class UsersController extends Controller
{
    // Admin
    public function index()
    {
        return view('admin.users.index');
    }

    public function data(Request $request)
    {
        $users = Users::all();

        return DataTables::of($users)->make(true);
    }

    // Pelanggan
    public function profile()
    {
        $user = Auth::user();

        $profile = Users::where('id', $user->id)->first();

        return view('profile', compact('profile'));
    }

    public function update(Request $request)
    {
        $ubah = Users::findOrFail($request->id);
        $ubah->name = $request->nama;
        $ubah->email = $request->email;
        $ubah->save();

        return response()->json($ubah);
    }
}
