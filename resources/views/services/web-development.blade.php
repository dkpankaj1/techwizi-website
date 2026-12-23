@extends('layouts.app')

@section('title', 'Web Development — TechWizi Services')
@section('description',
    'Responsive, fast-loading websites and web applications built by TechWizi with modern standards,
    clean code and SEO-ready structure.')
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
                            <a href="{{ route('services.index') }}" class="hover:underline">Services</a>
                        </li>
                        <li aria-hidden="true">/</li>
                        <li><span aria-current="page">Web Development</span></li>
                    </ol>
                </nav>
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-orange-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    Service
                </p>
                <h1 id="service-title" class="mt-4 max-w-3xl text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl">
                    Web Development
                </h1>
                <p class="mt-4 max-w-2xl text-base text-orange-100/80 sm:text-lg">
                    Fast, responsive websites and web applications built with modern
                    standards, clean code and search-friendly structure.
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
                <img src="{{ asset('images/services/web-development.webp') }}"
                    alt="TechWizi web development workspace with modern frameworks and a code editor" width="1448"
                    height="1086" class="h-72 w-full object-cover sm:h-96" loading="lazy" />
                <div>
                    <p class="section-eyebrow">Overview</p>
                    <h2 id="overview-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Websites that work as hard as you do
                    </h2>
                    <p class="mt-4 text-slate">
                        We design and build websites that load quickly, look right on
                        every screen and make it easy for customers to find you. Whether
                        you need a marketing site, a catalogue or a full web application,
                        we build on modern, standards-compliant foundations.
                    </p>
                    <p class="mt-3 text-slate">
                        Every build is responsive from the first line of code, optimised
                        for core web vitals and structured so search engines can
                        understand your content. You get clean, maintainable code and a
                        site you can update with confidence.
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
                    <p class="mt-3 text-slate">Everything a modern website needs.</p>
                </div>
                <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Responsive design</h3>
                            <p class="card-text">
                                Layouts that adapt cleanly from small phones to large desktop
                                displays.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">SEO-ready structure</h3>
                            <p class="card-text">
                                Semantic markup, metadata and fast pages that search engines
                                can index properly.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Performance optimisation</h3>
                            <p class="card-text">
                                Compressed assets, lazy loading and lean code for fast first
                                paint.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Content management</h3>
                            <p class="card-text">
                                Update pages and services without touching the codebase.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Forms &amp; integrations</h3>
                            <p class="card-text">
                                Enquiry forms, analytics and third-party services wired in
                                securely.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Launch support</h3>
                            <p class="card-text">
                                Domain, hosting and deployment set up and handed over
                                documented.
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
                        From brief to launch
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        A clear, milestone-led process for every web development engagement.
                    </p>
                </div>

                <ol class="mt-12 grid gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">01</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Requirements &amp; sitemap</h3>
                        <p class="mt-2 text-sm text-slate">
                            We map your goals, audience and page structure before design starts.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">02</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">UX/UI design</h3>
                        <p class="mt-2 text-sm text-slate">
                            Wireframes and visual direction are reviewed and approved by you.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">03</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Build &amp; test</h3>
                        <p class="mt-2 text-sm text-slate">
                            Responsive build, CMS setup and cross-browser testing in reviewable stages.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">04</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Launch &amp; support</h3>
                        <p class="mt-2 text-sm text-slate">
                            We deploy, monitor and hand over with documentation and ongoing support.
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
                        Pick the scope that fits your stage — we tailor the quote to your requirements.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    <article class="flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm">
                        <span class="badge badge-primary self-start">Starter</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">Starter website</h3>
                        <p class="mt-2 text-sm text-slate">A focused marketing presence.</p>
                        <ul class="mt-5 space-y-2 text-sm text-slate">
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Up to 5 pages</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Responsive layout</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Contact form</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Basic SEO setup</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-secondary btn-sm mt-6 self-start">Request a
                            quote</a>
                    </article>

                    <article class="flex flex-col rounded-2xl bg-ink p-6 text-white shadow-lg">
                        <span class="badge badge-primary self-start">Most common</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-white">Business website</h3>
                        <p class="mt-2 text-sm text-orange-100/80">CMS-driven site that grows with you.</p>
                        <ul class="mt-5 space-y-2 text-sm text-orange-100/80">
                            <li class="flex gap-2"><span class="font-bold text-orange-200" aria-hidden="true">✓</span>Up
                                to 12 pages</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200" aria-hidden="true">✓</span>CMS
                                &amp; blog</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Advanced forms</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Analytics &amp; SEO</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-primary btn-sm mt-6 self-start">Request a
                            quote</a>
                    </article>

                    <article class="flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm">
                        <span class="badge badge-primary self-start">Advanced</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">Custom web app</h3>
                        <p class="mt-2 text-sm text-slate">Portals, dashboards and integrations.</p>
                        <ul class="mt-5 space-y-2 text-sm text-slate">
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Custom features</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>User accounts &amp; roles</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>API integrations</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Ongoing support</li>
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
                                <span class="text-slate">Reach customers on any device with a consistent, quick
                                    experience.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Rank for the services you sell with clean, structured
                                    content.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Convert more visitors through fast pages and clear calls to
                                    action.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Keep costs down by updating content yourself.</span>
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
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-6">Enquire about web development</a>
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
                    <p class="mt-3 text-slate">Often paired with web development.</p>
                </div>
                <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Custom Software Development</h3>
                            <p class="card-text">
                                Tailored systems that plug into your website and operations.
                            </p>
                            <a href="{{ route('services.show', 'custom-software-development') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Mobile App Development</h3>
                            <p class="card-text">
                                Extend your web platform to iOS and Android users.
                            </p>
                            <a href="{{ route('services.show', 'mobile-app-development') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">IT Solutions</h3>
                            <p class="card-text">
                                Hosting, cloud and support that keeps your site online.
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
