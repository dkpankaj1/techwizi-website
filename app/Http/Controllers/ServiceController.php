<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Known service detail slugs (their detail content is static per page).
     *
     * @var list<string>
     */
    private const SLUGS = [
        'web-development',
        'custom-software-development',
        'mobile-app-development',
        'cctv-security-solutions',
        'it-solutions',
    ];

    /**
     * Display the services listing page.
     */
    public function index(): View
    {
        return view('services.index');
    }

    /**
     * Display a single service detail page.
     */
    public function show(string $service): View
    {
        abort_unless(in_array($service, self::SLUGS, true), 404);

        return view('services.'.$service);
    }
}
