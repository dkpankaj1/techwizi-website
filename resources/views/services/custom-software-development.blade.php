@extends('layouts.app')

@section('title', 'Custom Software Development — TechWizi Services')
@section('description',
    'Custom business software from TechWizi — admin panels, internal tools, portals and integrations
    built around how your team actually works.')
@section('og_title', 'Custom Software Development — Wizi')
@section('og_description', 'Custom business software built around how your team actually works.')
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
                            <span aria-current="page">Custom Software Development</span>
                        </li>
                    </ol>
                </nav>
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-orange-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    Service
                </p>
                <h1 id="service-title" class="mt-4 max-w-3xl text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl">
                    Custom Software Development
                </h1>
                <p class="mt-4 max-w-2xl text-base text-orange-100/80 sm:text-lg">
                    Tailored software systems that automate work, remove friction and
                    scale with your operations.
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
                <img src="{{ asset('images/services/custom-software-development.webp') }}"
                    alt="TechWizi ERP dashboard with CRM, HRMS, finance and inventory modules" width="1448" height="1086"
                    class="h-72 w-full object-cover sm:h-96" loading="lazy" />
                <div>
                    <p class="section-eyebrow">Overview</p>
                    <h2 id="overview-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Software shaped around how you actually work
                    </h2>
                    <p class="mt-4 text-slate">
                        Many growing businesses run on spreadsheets and disconnected
                        tools. We build custom software — admin panels, internal tools,
                        booking systems and client portals — that fits your processes
                        instead of forcing you to change them.
                    </p>
                    <p class="mt-3 text-slate">
                        Every project starts with understanding the real workflow, then
                        moves in phases so you see value early. You receive documented
                        code, training and support after go-live.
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
                        Everything a custom build typically includes.
                    </p>
                </div>
                <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Discovery &amp; scoping</h3>
                            <p class="card-text">
                                We map your current process, users and pain points before a
                                line of code is written.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Admin dashboards</h3>
                            <p class="card-text">
                                Clear, role-aware screens that make day-to-day work faster.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Role-based access</h3>
                            <p class="card-text">
                                People see only the data and actions their role allows.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Integrations &amp; APIs</h3>
                            <p class="card-text">
                                Connect accounting, CRM, payment and messaging tools you
                                already rely on.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Reporting &amp; exports</h3>
                            <p class="card-text">
                                Live figures and one-click exports for finance and management.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Training &amp; support</h3>
                            <p class="card-text">
                                Hands-on training for your team and ongoing support after
                                launch.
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
                        From workflow to rollout
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        A phased, milestone-led process for every custom software build.
                    </p>
                </div>

                <ol class="mt-12 grid gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">01</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Discovery &amp; process mapping</h3>
                        <p class="mt-2 text-sm text-slate">
                            We shadow the current workflow, users and pain points before proposing anything.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">02</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Architecture &amp; prototype</h3>
                        <p class="mt-2 text-sm text-slate">
                            Data model, screens and integrations are agreed in a clickable prototype.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">03</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Agile build &amp; QA</h3>
                        <p class="mt-2 text-sm text-slate">
                            Features ship in short, reviewable sprints with testing at every stage.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">04</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Rollout &amp; training</h3>
                        <p class="mt-2 text-sm text-slate">
                            We migrate data, train your team and document how the system works.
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
                        Start with the scope that matches your team — we tailor the quote after discovery.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    <article class="flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm">
                        <span class="badge badge-primary self-start">Starter</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">Department tool</h3>
                        <p class="mt-2 text-sm text-slate">One team, one focused workflow.</p>
                        <ul class="mt-5 space-y-2 text-sm text-slate">
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Core CRUD screens</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Simple reports</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Basic roles</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Email support</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-secondary btn-sm mt-6 self-start">Request a
                            quote</a>
                    </article>

                    <article class="flex flex-col rounded-2xl bg-ink p-6 text-white shadow-lg">
                        <span class="badge badge-primary self-start">Most common</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-white">Business system</h3>
                        <p class="mt-2 text-sm text-orange-100/80">Multi-team operations in one place.</p>
                        <ul class="mt-5 space-y-2 text-sm text-orange-100/80">
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Role-based access</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Workflow automation</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Integrations &amp; APIs</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Reporting exports</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-primary btn-sm mt-6 self-start">Request a
                            quote</a>
                    </article>

                    <article class="flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm">
                        <span class="badge badge-primary self-start">Advanced</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">Enterprise platform</h3>
                        <p class="mt-2 text-sm text-slate">Complex, long-term systems.</p>
                        <ul class="mt-5 space-y-2 text-sm text-slate">
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Custom modules</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Complex integrations</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Audit trails</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Training &amp; SLA support</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-secondary btn-sm mt-6 self-start">Request a
                            quote</a>
                    </article>
                </div>

                <p class="mt-8 text-center text-sm text-muted">
                    Plans are scoped after a discovery call; final pricing depends on your requirements.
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
                                <span class="text-slate">Replace manual spreadsheets with reliable automation.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Cut admin time and reduce costly human error.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Work with software that matches your process, not a generic
                                    template.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Add modules as your business grows instead of replacing the
                                    system.</span>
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
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-6">Enquire about custom software</a>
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
                    <p class="mt-3 text-slate">Often paired with custom software.</p>
                </div>
                <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Web Development</h3>
                            <p class="card-text">
                                The customer-facing front end for your internal systems.
                            </p>
                            <a href="{{ route('services.show', 'web-development') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Mobile App Development</h3>
                            <p class="card-text">
                                Put the same workflows in the hands of field teams.
                            </p>
                            <a href="{{ route('services.show', 'mobile-app-development') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">IT Solutions</h3>
                            <p class="card-text">
                                Servers, networks and backups your software runs on.
                            </p>
                            <a href="{{ route('services.show', 'it-solutions') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

    </main>
@endsection
