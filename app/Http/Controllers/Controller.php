<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function redirectBackToList(string $routeName, ?string $returnQuery, string $message, string $type = 'success'): RedirectResponse
    {
        $url = route($routeName) . ($returnQuery ? '?' . ltrim($returnQuery, '?') : '');

        return redirect($url)->with($type, $message);
    }
}
