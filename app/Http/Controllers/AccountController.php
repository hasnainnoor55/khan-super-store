<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('account.index', [
            'user' => $user,
            'ordersCount' => $user->orders()->count(),
        ]);
    }

    public function updateProfile(ProfileRequest $request): RedirectResponse
    {
        // Email and role are never changed here.
        $request->user()->update($request->validated());

        return back()->with('success', 'Your profile has been updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers(), 'different:current_password'],
        ], [
            'current_password.current_password' => 'Your current password is not correct.',
            'password.different' => 'Your new password must be different from the current one.',
        ]);

        $request->user()->update(['password' => $data['password']]);   // hashed by the model cast

        return back()->with('success', 'Your password has been changed.');
    }
}