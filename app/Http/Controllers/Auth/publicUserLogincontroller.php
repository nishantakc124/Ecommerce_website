<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class publicUserLogincontroller extends Controller
{

      public function create(): View
    {
        return view('userauth.login');
    }
     public function store(Request $request): RedirectResponse
    {
         $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

             Auth::guard('all')->attempt($request->all());

        $request->session()->regenerate();

        return redirect()->route('/');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('all')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
