<?php

it('renders the home page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('TechWizi');
});

it('exposes route-backed links for the mobile More menu', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('data-sheet-about="'.route('about').'"', false)
        ->assertSee('data-sheet-testimonials="'.route('testimonials').'"', false);
});

it('renders mobile Services and Projects sheet triggers with active routes', function () {
    $this->get('/services')
        ->assertOk()
        ->assertSee('data-sheet-menu="services"', false)
        ->assertSee('aria-current="page"', false);

    $this->get('/projects')
        ->assertOk()
        ->assertSee('data-sheet-menu="projects"', false)
        ->assertSee('aria-current="page"', false);
});

it('renders every top-level page', function (string $uri) {
    $this->get($uri)->assertOk();
})->with([
    '/about',
    '/services',
    '/projects',
    '/testimonials',
    '/contact',
]);

it('renders every service detail page', function (string $slug) {
    $this->get('/services/'.$slug)
        ->assertOk()
        ->assertSee('Home');
})->with([
    'web-development',
    'custom-software-development',
    'mobile-app-development',
    'cctv-security-solutions',
    'it-solutions',
]);

it('renders every project detail page', function (string $slug) {
    $this->get('/projects/'.$slug)->assertOk();
})->with([
    'project-one',
    'project-two',
    'project-three',
    'project-four',
    'project-five',
]);

it('returns 404 for an unknown service slug', function () {
    $this->get('/services/does-not-exist')->assertNotFound();
});

it('returns 404 for an unknown project slug', function () {
    $this->get('/projects/does-not-exist')->assertNotFound();
});
