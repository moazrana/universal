<?php

namespace App\Http\Controllers;

use App\Support\PolicyPages;
use Illuminate\View\View;

class PolicyController extends Controller
{
    public function privacy(): View
    {
        return $this->render('privacy', 'policies.privacy');
    }

    public function terms(): View
    {
        return $this->render('terms', 'policies.terms');
    }

    public function returns(): View
    {
        return $this->render('returns', 'policies.returns');
    }

    public function delivery(): View
    {
        return $this->render('delivery', 'policies.delivery');
    }

    private function render(string $key, string $routeName): View
    {
        return view('policy', [
            'page' => PolicyPages::find($key),
            'routeName' => $routeName,
            'lastUpdated' => PolicyPages::LAST_UPDATED,
        ]);
    }
}
