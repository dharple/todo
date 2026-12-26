<?php

/**
 * This file is part of the TodoList package.
 *
 * (c) Doug Harple <dharple@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Handles login and logout.
 */
class AuthController extends Controller
{
    /**
     * Renders the login form.
     *
     * @param Request $request The current HTTP request.
     */
    public function login(Request $request): RedirectResponse|View
    {
        if (Auth::check()) {
            return redirect()->route('index');
        }

        // Rejected input is kept too, so this may not be a string.
        $username = $request->old('username');

        return view('auth.login', [
            'last_username' => is_string($username) ? $username : '',
        ]);
    }

    /**
     * Handles the login form submission.
     *
     * @param LoginRequest $request The validated login request.
     */
    public function loginPost(LoginRequest $request): RedirectResponse
    {
        if (Auth::attempt($request->validated())) {
            $request->session()->regenerate();
            return redirect()->route('index');
        }

        return redirect()->route('login')
            ->withErrors(['username' => 'Invalid credentials.'])
            ->onlyInput('username');
    }

    /**
     * Logs out the current user.
     *
     * @param Request $request The current HTTP request.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
