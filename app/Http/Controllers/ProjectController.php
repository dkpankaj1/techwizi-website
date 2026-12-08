<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Known project detail slugs (their detail content is static per page).
     *
     * @var list<string>
     */
    private const SLUGS = [
        'project-one',
        'project-two',
        'project-three',
        'project-four',
        'project-five',
    ];

    /**
     * Display the projects listing page.
     */
    public function index(): View
    {
        return view('projects.index');
    }

    /**
     * Display a single project detail page.
     */
    public function show(string $project): View
    {
        abort_unless(in_array($project, self::SLUGS, true), 404);

        return view('projects.'.$project);
    }
}
