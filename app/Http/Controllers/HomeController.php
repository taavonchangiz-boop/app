<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

final class HomeController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        if (! File::exists(storage_path('app/installed.lock'))) {
            return redirect()->route('installer.requirements');
        }

        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return redirect()->route('login');
    }
}
