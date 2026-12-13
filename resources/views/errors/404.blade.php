@extends('layouts.app')

@section('title', 'Page not found — Wizi')
@section('description',
    'The page you were looking for could not be found. Return to the TechWizi home page or browse
    our services and projects.')
@section('og_title', 'Page not found — Wizi')
@section('og_description', 'The page you were looking for could not be found.')
@section('og_type', 'website')

@section('content')
    <main id="main" data-animate="auto">

        <!-- ===== 404 hero (REQ-070) ===== -->
        <section class="relative overflow-hidden bg-ink text-white" aria-labelledby="error-title">
            <div class="hero-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-primary/25 blur-3xl"
                aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-primary-darker/40 blur-3xl"
                aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-10 text-center sm:px-6 sm:py-12 lg:px-8">
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-orange-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    Error 404
                </p>
                <h1 id="error-title"
                    class="mx-auto mt-4 max-w-4xl text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl lg:text-5xl">
                    Page not found
                </h1>
                <p class="mx-auto mt-4 max-w-2xl text-base text-orange-100/80 sm:text-lg">
                    The page you were looking for has moved or never existed. Nothing is
                    broken on your side.
                </p>
                <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="{{ route('home') }}" class="btn btn-lg bg-primary text-ink hover:bg-primary-dark">Back to
                        home</a>
                    <a href="{{ route('contact') }}"
                        class="btn btn-lg border border-white/25 bg-white/5 text-white hover:bg-white/10">Contact us</a>
                </div>
            </div>
        </section>

        <!-- ===== Helpful links ===== -->
        <section class="bg-surface" aria-labelledby="helpful-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <div class="flex justify-center">
                        <p class="section-eyebrow">Quick links</p>
                    </div>
                    <h2 id="helpful-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Looking for something?
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        These pages are a good place to start.
                    </p>
                </div>
                <ul class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Services</h3>
                            <p class="card-text">
                                What we do across web, software, mobile, security and IT.
                            </p>
                            <a href="{{ route('services.index') }}" class="btn btn-ghost btn-sm mt-4 self-start">Browse
                                services →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Projects</h3>
                            <p class="card-text">
                                Selected client work, filterable by service category.
                            </p>
                            <a href="{{ route('projects.index') }}" class="btn btn-ghost btn-sm mt-4 self-start">See
                                projects →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Contact</h3>
                            <p class="card-text">
                                Talk to us about a new project or an existing one.
                            </p>
                            <a href="{{ route('contact') }}" class="btn btn-ghost btn-sm mt-4 self-start">Get in touch →</a>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

    </main>
@endsection
