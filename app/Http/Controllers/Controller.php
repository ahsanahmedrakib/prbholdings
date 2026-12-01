<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

abstract class Controller
{
    protected function adminRedirect(Request $request, string $message, string $route, array $data = []): RedirectResponse|JsonResponse
    {
        session()->flash('success', $message);

        if ($request->expectsJson()) {
            return response()->json(array_merge(['redirect' => route($route)], $data));
        }

        return redirect()->route($route);
    }
}
