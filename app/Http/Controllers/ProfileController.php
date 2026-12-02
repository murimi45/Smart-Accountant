<?php

namespace App\Http\Controllers;

use App\Actions\Fortify\UpdateUserPassword;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('account.edit', [
            'user' => auth()->user(),
        ]);
    }

    public function updatePassword(Request $request, UpdateUserPassword $updater)
    {
        $updater->update($request->user(), $request->all());

        return back()->with('success', 'Password updated.');
    }
}
