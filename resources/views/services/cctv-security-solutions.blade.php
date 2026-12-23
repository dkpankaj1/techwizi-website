@extends('layouts.app')

@section('title', 'CCTV &amp; Security Solutions — TechWizi Services')
@section('description',
    'CCTV and security systems designed, installed and supported by TechWizi — surveillance, access
    control, remote viewing and maintenance.')
@section('og_title', 'CCTV &amp; Security Solutions — Wizi')
@section('og_description', 'Surveillance, access control and monitoring systems installed and supported.')
@section('og_type', 'website')

@section('content')
    <main id="main" data-animate="auto">

        <!-- ===== Detail hero (REQ-023, REQ-024) ===== -->
        <section class="relative overflow-hidden bg-ink text-white" aria-labelledby="service-title">
            <div class="hero-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-primary/25 blur-3xl"
                aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-primary-darker/40 blur-3xl"
                aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
                <nav aria-label="Breadcrumb" class="mb-3 text-sm text-orange-100/80">
                    <ol class="flex flex-wrap items-center gap-2">
                        <li><a href="{{ route('home') }}" class="hover:underline">Home</a></li>
                        <li aria-hidden="true">/</li>
                        <li>
                            <a href="{{ route('services.index') }}" class="hover:underline">Services</a>
                        </li>
                        <li aria-hidden="true">/</li>
                        <li>
                            <span aria-current="page">CCTV &amp; Security Solutions</span>
                        </li>
                    </ol>
                </nav>
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-orange-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    Service
                </p>
                <h1 id="service-title" class="mt-4 max-w-3xl text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl">
                    CCTV &amp; Security Solutions
                </h1>
                <p class="mt-4 max-w-2xl text-base text-orange-100/80 sm:text-lg">
                    Surveillance, access control and monitoring systems designed,
                    installed and supported end to end.
                </p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('contact') }}" class="btn btn-lg bg-primary text-ink hover:bg-primary-dark">Enquire
                        about this service</a>
                    <a href="{{ route('services.index') }}"
                        class="btn btn-lg border border-white/25 bg-white/5 text-white hover:bg-white/10">All services</a>
                </div>
            </div>
        </section>

        <!-- ===== Featured image + description (REQ-024, REQ-025) ===== -->
        <section class="service-overview bg-surface" aria-labelledby="overview-title">
            <div
                class="mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-2 lg:items-center lg:gap-16 lg:px-8">
                <img src="{{ asset('images/services/cctv-security-solutions.webp') }}"
                    alt="TechWizi CCTV cameras with a live surveillance monitoring dashboard" width="1448" height="1086"
                    class="h-72 w-full object-cover sm:h-96" loading="lazy" />
                <div>
                    <p class="section-eyebrow">Overview</p>
                    <h2 id="overview-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Security you can see, and rely on
                    </h2>
                    <p class="mt-4 text-slate">
                        We design and install CCTV and security systems for offices,
                        retail, warehouses and residential premises — from a single camera
                        to multi-site coverage.
                    </p>
                    <p class="mt-3 text-slate">
                        Every install considers coverage, lighting, storage and remote
                        viewing, so the footage you get is actually useful when you need
                        it.
                    </p>
                </div>
            </div>
        </section>

        <!-- ===== Features (REQ-026) ===== -->
        <section class="service-features border-y border-border bg-cloud" aria-labelledby="features-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <div class="flex justify-center">
                        <p class="section-eyebrow">Included</p>
                    </div>
                    <h2 id="features-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        What’s included
                    </h2>
                    <p class="mt-3 text-slate">
                        Everything a security install typically includes.
                    </p>
                </div>
                <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Site survey &amp; design</h3>
                            <p class="card-text">
                                Camera positions planned around blind spots, lighting and
                                entry points.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">HD &amp; 4K cameras</h3>
                            <p class="card-text">
                                Clear footage that holds up as evidence when it matters.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Remote viewing</h3>
                            <p class="card-text">
                                Check any camera from your phone, wherever you are.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Access control</h3>
                            <p class="card-text">
                                Cards, fobs and keypads that limit access to sensitive areas.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Storage &amp; retention</h3>
                            <p class="card-text">
                                Recording capacity sized to how long you need to keep footage.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Maintenance plans</h3>
                            <p class="card-text">
                                Scheduled checks and fast fixes to keep systems working.
                            </p>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        <!-- ===== Execution process ===== -->
        <section class="relative overflow-hidden border-y border-orange-100 bg-primary-light/60"
            aria-labelledby="process-title">
            <div class="dot-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="max-w-2xl">
                    <p class="section-eyebrow">How we execute</p>
                    <h2 id="process-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        From survey to sign-off
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        A practical, site-first process for every security installation.
                    </p>
                </div>

                <ol class="mt-12 grid gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">01</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Site survey</h3>
                        <p class="mt-2 text-sm text-slate">
                            We review entry points, lighting and blind spots on site.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">02</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">System design</h3>
                        <p class="mt-2 text-sm text-slate">
                            Camera, storage and access control scope agreed with a clear quote.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">03</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Installation &amp; configuration</h3>
                        <p class="mt-2 text-sm text-slate">
                            Clean installation, network setup and remote viewing configured.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">04</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Handover &amp; maintenance</h3>
                        <p class="mt-2 text-sm text-slate">
                            We walk you through the system and offer scheduled maintenance.
                        </p>
                    </li>
                </ol>
            </div>
        </section>

        <!-- ===== Common plans ===== -->
        <section class="border-y border-border bg-cloud" aria-labelledby="plans-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <div class="flex justify-center">
                        <p class="section-eyebrow">Common plans</p>
                    </div>
                    <h2 id="plans-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Engagement options
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        Choose the coverage level that matches your premises — every quote follows a site survey.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    <article class="flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm">
                        <span class="badge badge-primary self-start">Starter</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">Single site</h3>
                        <p class="mt-2 text-sm text-slate">One premises, essential coverage.</p>
                        <ul class="mt-5 space-y-2 text-sm text-slate">
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Camera + NVR setup</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Remote viewing</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Mobile access</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Basic maintenance</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-secondary btn-sm mt-6 self-start">Request a
                            quote</a>
                    </article>

                    <article class="flex flex-col rounded-2xl bg-ink p-6 text-white shadow-lg">
                        <span class="badge badge-primary self-start">Most common</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-white">Multi-branch</h3>
                        <p class="mt-2 text-sm text-orange-100/80">Consistent coverage across sites.</p>
                        <ul class="mt-5 space-y-2 text-sm text-orange-100/80">
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Multiple locations</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Central monitoring</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Access control</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Retention planning</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-primary btn-sm mt-6 self-start">Request a
                            quote</a>
                    </article>

                    <article class="flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm">
                        <span class="badge badge-primary self-start">Advanced</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">Enterprise estate</h3>
                        <p class="mt-2 text-sm text-slate">Large or high-security sites.</p>
                        <ul class="mt-5 space-y-2 text-sm text-slate">
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Large camera estates</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Advanced access control</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>IT integration</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Maintenance plan</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-secondary btn-sm mt-6 self-start">Request a
                            quote</a>
                    </article>
                </div>

                <p class="mt-8 text-center text-sm text-muted">
                    Plans are confirmed after a site survey; final pricing depends on coverage and equipment.
                </p>
            </div>
        </section>

        <!-- ===== Benefits (REQ-027) ===== -->
        <section class="bg-surface" aria-labelledby="benefits-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-2 lg:items-start">
                    <div>
                        <p class="section-eyebrow">Benefits</p>
                        <h2 id="benefits-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                            Why it pays off
                        </h2>
                        <ul class="benefit-list mt-6 space-y-4">
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Deter incidents with visible, well-placed coverage.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Access live and recorded footage from anywhere.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Control who enters which areas and when.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Routine maintenance keeps the system reliable long
                                    term.</span>
                            </li>
                        </ul>
                    </div>
                    <div class="rounded-2xl bg-ink p-8 text-white">
                        <h3 class="font-heading text-xl font-semibold text-white">
                            Ready to start?
                        </h3>
                        <p class="mt-2 text-orange-100/80">
                            Tell us about your project goals and we’ll come back with a clear
                            plan, timeline and quote.
                        </p>
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-6">Enquire about security solutions</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== Related services (REQ-028) ===== -->
        <section class="border-y border-border bg-cloud" aria-labelledby="related-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <div class="flex justify-center">
                        <p class="section-eyebrow">Keep exploring</p>
                    </div>
                    <h2 id="related-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Related services
                    </h2>
                    <p class="mt-3 text-slate">Often paired with security installs.</p>
                </div>
                <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">IT Solutions</h3>
                            <p class="card-text">
                                Networking and infrastructure your cameras and access control
                                depend on.
                            </p>
                            <a href="{{ route('services.show', 'it-solutions') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Custom Software Development</h3>
                            <p class="card-text">
                                Visitor logs, incident reporting and integrations with your
                                systems.
                            </p>
                            <a href="{{ route('services.show', 'custom-software-development') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Web Development</h3>
                            <p class="card-text">
                                A website that communicates your security services clearly.
                            </p>
                            <a href="{{ route('services.show', 'web-development') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

    </main>
@endsection
