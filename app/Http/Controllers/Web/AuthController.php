<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Application\Auth\Commands\LoginCommand;
use Application\Auth\Handlers\LoginHandler;
use Domain\Auth\Exceptions\InvalidCredentialsException;

class AuthController extends Controller
{
    public function __construct(
        private readonly LoginHandler $loginHandler,
    ) {}

    public function showLogin()
    {
        if (session('api_token')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        try {
            $result = $this->loginHandler->handle(
                new LoginCommand(
                    email:    $request->email,
                    password: $request->password,
                )
            );

            session([
                'api_token' => $result->accessToken,
                'user'      => $result->user->toArray(),
            ]);

            return redirect()->route('dashboard');

        } catch (InvalidCredentialsException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente.');
    }
}