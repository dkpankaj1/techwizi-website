@extends('layouts.app')

@section('title', 'IT Solutions — TechWizi Services')
@section('description',
    'IT solutions from TechWizi — networking, cloud and email, backups, device management,
    monitoring and helpdesk support for growing businesses.')
@section('og_title', 'IT Solutions — Wizi')
@section('og_description', 'Networking, cloud, backups and support for growing businesses.')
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
                        <li><span aria-current="page">IT Solutions</span></li>
                    </ol>
                </nav>
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-orange-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    Service
                </p>
                <h1 id="service-title" class="mt-4 max-w-3xl text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl">
                    IT Solutions
                </h1>
                <p class="mt-4 max-w-2xl text-base text-orange-100/80 sm:text-lg">
                    Infrastructure, networking, cloud and ongoing support that keep your
                    business running securely.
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
                <img src="{{ asset('images/services/it-solutions.webp') }}"
                    alt="TechWizi IT infrastructure workstation with a system uptime dashboard" width="1448"
                    height="1086" class="h-72 w-full object-cover sm:h-96" loading="lazy" />
                <div>
                    <p class="section-eyebrow">Overview</p>
                    <h2 id="overview-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        The quiet backbone of your business
                    </h2>
                    <p class="mt-4 text-slate">
                        We handle the IT your team relies on every day — networks,
                        servers, cloud services, email, backups and end-user support — so
                        internal work doesn’t stall.
                    </p>
                    <p class="mt-3 text-slate">
                        Engagements range from one-off setup projects to ongoing managed
                        support with clear response times and a named contact.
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
                        Everything a managed IT setup typically includes.
                    </p>
                </div>
                <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Network setup</h3>
                            <p class="card-text">
                                Reliable wired and Wi-Fi networks with sensible security
                                defaults.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Cloud &amp; email</h3>
                            <p class="card-text">
                                Business email, file sharing and cloud services set up and
                                managed properly.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Backups &amp; recovery</h3>
                            <p class="card-text">
                                Scheduled backups with tested restore procedures, not just
                                hopeful ones.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Device management</h3>
                            <p class="card-text">
                                Setup, updates and replacement planning for your computers and
                                printers.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Monitoring</h3>
                            <p class="card-text">
                                Early warning on disk, network and service problems before
                                users notice.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Helpdesk support</h3>
                            <p class="card-text">
                                A clear route to help when something breaks, with real
                                response times.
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
                        From audit to ongoing support
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        A measured, low-disruption process for every IT engagement.
                    </p>
                </div>

                <ol class="mt-12 grid gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">01</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">IT audit</h3>
                        <p class="mt-2 text-sm text-slate">
                            We review devices, network, cloud, backups and current pain points.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">02</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Roadmap &amp; design</h3>
                        <p class="mt-2 text-sm text-slate">
                            A prioritised plan with clear costs and low-disruption sequencing.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">03</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Migration &amp; hardening</h3>
                        <p class="mt-2 text-sm text-slate">
                            We implement, secure and test each change with rollback plans.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">04</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Ongoing support</h3>
                        <p class="mt-2 text-sm text-slate">
                            Monitoring, helpdesk and regular reviews keep things stable.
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
                        Choose the support level that fits your team — we scope the plan after an IT audit.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    <article class="flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm">
                        <span class="badge badge-primary self-start">Starter</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">Essential support</h3>
                        <p class="mt-2 text-sm text-slate">Reliable help when needed.</p>
                        <ul class="mt-5 space-y-2 text-sm text-slate">
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Remote helpdesk</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Device setup</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Patch guidance</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Business-hours support</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-secondary btn-sm mt-6 self-start">Request a
                            quote</a>
                    </article>

                    <article class="flex flex-col rounded-2xl bg-ink p-6 text-white shadow-lg">
                        <span class="badge badge-primary self-start">Most common</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-white">Managed IT</h3>
                        <p class="mt-2 text-sm text-orange-100/80">Proactive day-to-day IT.</p>
                        <ul class="mt-5 space-y-2 text-sm text-orange-100/80">
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Monitoring</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Backups</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Network management</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Helpdesk support</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-primary btn-sm mt-6 self-start">Request a
                            quote</a>
                    </article>

                    <article class="flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm">
                        <span class="badge badge-primary self-start">Advanced</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">Complete IT partner</h3>
                        <p class="mt-2 text-sm text-slate">Strategy plus delivery.</p>
                        <ul class="mt-5 space-y-2 text-sm text-slate">
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>IT roadmap</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Cloud &amp; security</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Vendor management</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Priority support</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-secondary btn-sm mt-6 self-start">Request a
                            quote</a>
                    </article>
                </div>

                <p class="mt-8 text-center text-sm text-muted">
                    Plans are confirmed after an IT audit; final pricing depends on users and systems covered.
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
                                <span class="text-slate">Fewer interruptions to daily work and deadlines.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Predictable support with clear response times.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Business data protected by tested backups.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">One contact for every IT issue instead of chasing
                                    suppliers.</span>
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
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-6">Enquire about IT support</a>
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
                    <p class="mt-3 text-slate">Often paired with IT support.</p>
                </div>
                <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">CCTV &amp; Security Solutions</h3>
                            <p class="card-text">
                                Cameras and access control running on the network we maintain.
                            </p>
                            <a href="{{ route('services.show', 'cctv-security-solutions') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Custom Software Development</h3>
                            <p class="card-text">
                                Internal tools that make the systems you already own more
                                useful.
                            </p>
                            <a href="{{ route('services.show', 'custom-software-development') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Web Development</h3>
                            <p class="card-text">
                                Websites and web apps hosted on infrastructure we look after.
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
