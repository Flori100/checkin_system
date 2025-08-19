<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function show(Request $request)
    {
        $users = $this->getFilteredUsers($request);
        return view('admin.show', compact('users'));
    }

    private function getFilteredUsers(Request $request)
    {
        return User::with('team')
                ->where('id', '!=', Auth::id())
                ->when($request->filled('role'), fn($q) =>
                    $q->where('role', $request->role)
                )
                ->when($request->filled('name'), fn($q) => 
                    $q->where('name', 'like', '%' . $request->name . '%')
                )
                ->get();
    }
}
