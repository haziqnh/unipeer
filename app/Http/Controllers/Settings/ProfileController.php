<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function account()
    {
        $user = Auth::user();

        return view('settings.account', [
            'user' => $user,
            'profile' => $user->profile,
        ]);
    }

    public function updateAccount(Request $request)
    {
        $request->validate([
            'email'      => 'required|email',
            'full_name'  => 'required|string|max:50',
            'phone'      => 'required|digits_between:9,13',
            'ic_number'  => 'required|digits:12',
            'address'    => 'nullable|string|max:100',
        ]);

        $user = Auth::user();

        // Update user email
        $user->email = $request->email;
        $user->save();

        $user->profile->update([
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'ic_number' => $request->ic_number,
            'address' => $request->address,
        ]);

        return back()->with('success', 'Account details updated successfully.');
    }
}
