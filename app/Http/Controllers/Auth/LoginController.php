<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * A dónde redirigir después de iniciar sesión.
     */
    protected $redirectTo = '/admin/dashboard';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        // Esta línea ahora funciona gracias al arreglo que hicimos en el Controller Base
        $this->middleware('auth')->only('logout'); 
    }
}