<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsTxtController extends Controller
{
    /**
     * Served dynamically (not as a static public/robots.txt) so the Sitemap
     * line always points at the live domain instead of a hardcoded host.
     */
    public function index(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /root',
            'Disallow: /search',
            'Disallow: /cart',
            'Disallow: /checkout',
            '',
            'Sitemap: '.route('sitemap.index'),
            '',
        ];

        return response(implode("\n", $lines), 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
