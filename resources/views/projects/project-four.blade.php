@extends('layouts.app')

@section('title', 'Retail Security Rollout — TechWizi Projects')
@section('description',
    'Case study: a multi-branch CCTV and access control rollout delivered by TechWizi for a retail
    chain — remote viewing, retention policy and maintenance.')
@section('og_title', 'Web Development — Wizi')
@section('og_description', 'Responsive, fast-loading websites and web applications built with modern standards.')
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
                            <a href="{{ route('projects.index') }}" class="hover:underline">Projects</a>
                        </li>
                        <li aria-hidden="true">/</li>
                        <li><span aria-current="page">Retail Security Rollout</span></li>
                    </ol>
                </nav>
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-orange-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    Case study
                </p>
                <h1 id="service-title" class="mt-4 max-w-3xl text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl">
                    Retail Security Rollout
                </h1>
                <p class="mt-4 max-w-2xl text-base text-orange-100/80 sm:text-lg">
                    Consistent surveillance and access control across eight retail
                    branches — designed, installed and supported by one team.
                </p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('contact') }}" class="btn btn-lg bg-primary text-ink hover:bg-primary-dark">Start a
                        similar project</a>
                    <a href="{{ route('projects.index') }}"
                        class="btn btn-lg border border-white/25 bg-white/5 text-white hover:bg-white/10">All projects</a>
                </div>
            </div>
        </section>

        <!-- ===== Featured image + description (REQ-024, REQ-025) ===== -->
        <section class="service-overview bg-surface" aria-labelledby="overview-title">
            <div
                class="mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-2 lg:items-center lg:gap-16 lg:px-8">
                <img src="https://placehold.co/800x600/dbeafe/1e3a8a?text=Retail+Security"
                    alt="CCTV cameras covering a retail shop floor and entrance" width="800" height="600"
                    class="h-72 w-full object-cover sm:h-96" loading="lazy" />
                <div>
                    <p class="section-eyebrow">Overview · CCTV &amp; Security Solutions</p>
                    <h2 id="overview-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        One standard across every branch
                    </h2>
                    <p class="mt-4 text-slate">
                        Broadway Stores had grown by acquisition, leaving each branch with
                        different cameras, different recording settings and no consistent
                        way to review incidents.
                    </p>
                    <p class="mt-3 text-slate">
                        We surveyed every site, standardised the equipment and rolled out
                        coverage plus back-office access control, with all branches
                        viewable from a single dashboard.
                    </p>
                    <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-muted">Category</dt>
                            <dd class="font-semibold text-ink">
                                CCTV &amp; Security Solutions
                            </dd>
                        </div>
                        <div>
                            <dt class="text-muted">Client</dt>
                            <dd class="font-semibold text-ink">Broadway Stores</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Completed</dt>
                            <dd class="font-semibold text-ink">January 2025</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        <!-- ===== Gallery (REQ-039) ===== -->
        <section class="border-y border-border bg-cloud" aria-labelledby="gallery-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <div class="flex justify-center">
                        <p class="section-eyebrow">Gallery</p>
                    </div>
                    <h2 id="gallery-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Project gallery
                    </h2>
                    <p class="mt-3 text-slate">Screens from the delivered platform.</p>
                </div>
                <div class="gallery mt-10">
                    <img src="https://placehold.co/800x600/ffedd5/c2410c?text=Shop+Floor+Coverage"
                        alt="Camera coverage across a retail shop floor" width="800" height="600" loading="lazy" />
                    <img src="https://placehold.co/800x600/ffedd5/c2410c?text=Remote+Monitoring"
                        alt="Remote monitoring dashboard for all branches" width="800" height="600" loading="lazy" />
                    <img src="https://placehold.co/800x600/ffedd5/c2410c?text=Access+Control"
                        alt="Access control panel at a staff entrance" width="800" height="600" loading="lazy" />
                </div>
            </div>
        </section>

        <!-- ===== What we delivered ===== -->
        <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16" aria-labelledby="delivered-title">
            <div class="grid gap-10 lg:grid-cols-2 lg:items-start">
                <div>
                    <p class="section-eyebrow">Scope</p>
                    <h2 id="delivered-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        What we delivered
                    </h2>
                    <ul class="benefit-list mt-6 space-y-4">
                        <li class="flex gap-3">
                            <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                            <span class="text-slate">Site surveys and standardised camera coverage per
                                branch.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                            <span class="text-slate">Back-office access control with per-role permissions.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                            <span class="text-slate">Single monitoring view for live and recorded footage.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                            <span class="text-slate">Scheduled maintenance and a documented retention
                                policy.</span>
                        </li>
                    </ul>
                </div>
                <div class="rounded-2xl bg-ink p-8 text-white">
                    <h3 class="font-heading text-xl font-semibold text-white">
                        Need something similar?
                    </h3>
                    <p class="mt-2 text-orange-100/80">
                        Tell us about your premises and we’ll come back with a coverage
                        plan.
                    </p>
                    <a href="{{ route('contact') }}" class="btn btn-primary mt-6">Discuss a security install</a>
                </div>
            </div>
        </section>

        <!-- ===== Client review / completion certificate ===== -->
        <section class="relative overflow-hidden border-y border-orange-100 bg-primary-light/60"
            aria-labelledby="client-review-title">
            <div class="dot-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-4xl">
                    <div
                        class="relative overflow-hidden rounded-3xl border-2 border-primary/25 bg-surface p-6 shadow-xl sm:p-10">
                        <span class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-primary to-primary-darker"
                            aria-hidden="true"></span>
                        <div class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="section-eyebrow">Client feedback</p>
                                <h2 id="client-review-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                                    Delivered and signed off
                                </h2>
                                <p class="mt-2 text-sm text-muted">Project completion certificate</p>
                            </div>
                            <div
                                class="flex items-center gap-3 rounded-2xl border border-orange-100 bg-primary-light/70 px-4 py-3">
                                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-primary text-ink"
                                    aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </span>
                                <span>
                                    <span class="block font-heading text-sm font-bold text-ink">Project completed</span>
                                    <span class="block text-xs text-muted">January 2025</span>
                                </span>
                            </div>
                        </div>

                        <figure class="mt-8">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="h-10 w-10 text-primary-light" aria-hidden="true">
                                <path
                                    d="M10 11H6.5c0-2 1-3.1 3-3.4l-.4-2.1C5.3 6.1 4 8.3 4 11.5V18h6v-7zm10 0h-3.5c0-2 1-3.1 3-3.4l-.4-2.1c-3.8.6-5.1 2.8-5.1 6V18h6v-7z" />
                            </svg>
                            <blockquote class="mt-4 font-heading text-xl font-medium leading-relaxed text-ink sm:text-2xl">
                                “Eight branches, one consistent system. Reviewing an incident now takes a
                                couple of clicks rather than a site visit.”
                            </blockquote>
                            <figcaption
                                class="mt-8 flex flex-col gap-6 border-t border-border pt-6 sm:flex-row sm:items-end sm:justify-between">
                                <div>
                                    <span class="block font-heading text-lg font-bold text-ink">Laura Mensah</span>
                                    <span class="block text-sm text-muted">Retail Operations Director, Broadway
                                        Stores</span>
                                </div>
                                <div class="sm:text-right">
                                    <span
                                        class="block text-xs font-semibold uppercase tracking-widest text-muted">Project</span>
                                    <span class="block text-sm font-semibold text-ink">Retail Security Rollout</span>
                                </div>
                            </figcaption>
                        </figure>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== Related projects (REQ-044) ===== -->
        <section class="border-y border-border bg-cloud" aria-labelledby="related-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <div class="flex justify-center">
                        <p class="section-eyebrow">More work</p>
                    </div>
                    <h2 id="related-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Related projects
                    </h2>
                    <p class="mt-3 text-slate">
                        More work from our security and IT teams.
                    </p>
                </div>
                <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <li class="card">
                        <div class="card-body">
                            <span class="badge badge-primary mb-2">IT Solutions</span>
                            <h3 class="card-title">Office IT Infrastructure Upgrade</h3>
                            <p class="card-text">
                                Network, cloud and backup modernisation for a 60-seat office.
                            </p>
                            <a href="{{ route('projects.show', 'project-five') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <span class="badge badge-primary mb-2">Custom Software Development</span>
                            <h3 class="card-title">Inventory Management System</h3>
                            <p class="card-text">
                                A custom stock and order system for a growing retailer.
                            </p>
                            <a href="{{ route('projects.show', 'project-two') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <span class="badge badge-primary mb-2">Web Development</span>
                            <h3 class="card-title">Fintech Analytics Platform</h3>
                            <p class="card-text">
                                A real-time analytics dashboard for a financial services
                                client.
                            </p>
                            <a href="{{ route('projects.show', 'project-one') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

    </main>
@endsection
