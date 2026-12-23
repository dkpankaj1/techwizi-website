@extends('layouts.app')

@section('title', 'Mobile App Development — TechWizi Services')
@section('description',
    'Native and cross-platform mobile apps for iOS and Android built by TechWizi — from customer
    apps to tools for field teams.')
@section('og_title', 'Mobile App Development — Wizi')
@section('og_description', 'Native and cross-platform mobile apps for iOS and Android.')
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
                        <li><span aria-current="page">Mobile App Development</span></li>
                    </ol>
                </nav>
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-orange-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    Service
                </p>
                <h1 id="service-title" class="mt-4 max-w-3xl text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl">
                    Mobile App Development
                </h1>
                <p class="mt-4 max-w-2xl text-base text-orange-100/80 sm:text-lg">
                    Native and cross-platform apps that put your business in your
                    customers’ hands, on iOS and Android.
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
                <img src="{{ asset('images/services/mobile-app-development.webp') }}"
                    alt="TechWizi mobile app development with iOS and Android project tracker screens" width="1448"
                    height="1086" class="h-72 w-full object-cover sm:h-96" loading="lazy" />
                <div>
                    <p class="section-eyebrow">Overview</p>
                    <h2 id="overview-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Apps your customers will actually use
                    </h2>
                    <p class="mt-4 text-slate">
                        We build iOS and Android apps that are quick, intuitive and stable
                        — from customer-facing apps and loyalty tools to internal apps for
                        field teams.
                    </p>
                    <p class="mt-3 text-slate">
                        Using cross-platform frameworks where it makes sense, we ship
                        faster without sacrificing quality, then handle store submission,
                        updates and ongoing maintenance.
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
                        Everything a mobile build typically includes.
                    </p>
                </div>
                <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">iOS &amp; Android</h3>
                            <p class="card-text">
                                One app delivered to both stores with a consistent look and
                                feel.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Cross-platform builds</h3>
                            <p class="card-text">
                                Shared code where it helps, native quality where it matters.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Push notifications</h3>
                            <p class="card-text">
                                Keep customers informed with timely, targeted messages.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Offline support</h3>
                            <p class="card-text">
                                Core features keep working when the signal drops.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Store submission</h3>
                            <p class="card-text">
                                We handle listings, screenshots and review requirements.
                            </p>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Post-launch updates</h3>
                            <p class="card-text">
                                OS changes and new features handled without drama.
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
                        From idea to app store
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        A product-led process for every mobile app engagement.
                    </p>
                </div>

                <ol class="mt-12 grid gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">01</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Product discovery</h3>
                        <p class="mt-2 text-sm text-slate">
                            We define the core user journeys, platforms and success measures.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">02</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">UX prototype</h3>
                        <p class="mt-2 text-sm text-slate">
                            Interactive wireframes are reviewed before any code is written.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">03</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Build &amp; device testing</h3>
                        <p class="mt-2 text-sm text-slate">
                            We build, test on real devices and fix issues before release.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">04</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">Store launch &amp; updates</h3>
                        <p class="mt-2 text-sm text-slate">
                            We handle store submission, monitoring and future releases.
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
                        Start small and add features as usage grows — every plan is scoped after discovery.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    <article class="flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm">
                        <span class="badge badge-primary self-start">Starter</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">MVP app</h3>
                        <p class="mt-2 text-sm text-slate">Validate the core idea.</p>
                        <ul class="mt-5 space-y-2 text-sm text-slate">
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Core user flow</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>iOS or Android</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Basic analytics</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Store submission</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-secondary btn-sm mt-6 self-start">Request a
                            quote</a>
                    </article>

                    <article class="flex flex-col rounded-2xl bg-ink p-6 text-white shadow-lg">
                        <span class="badge badge-primary self-start">Most common</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-white">Business app</h3>
                        <p class="mt-2 text-sm text-orange-100/80">Customer or field-facing app.</p>
                        <ul class="mt-5 space-y-2 text-sm text-orange-100/80">
                            <li class="flex gap-2"><span class="font-bold text-orange-200" aria-hidden="true">✓</span>iOS
                                + Android</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Accounts &amp; notifications</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Offline support</li>
                            <li class="flex gap-2"><span class="font-bold text-orange-200"
                                    aria-hidden="true">✓</span>Store launch</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-primary btn-sm mt-6 self-start">Request a
                            quote</a>
                    </article>

                    <article class="flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm">
                        <span class="badge badge-primary self-start">Advanced</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">Enterprise app</h3>
                        <p class="mt-2 text-sm text-slate">Complex, integrated mobile.</p>
                        <ul class="mt-5 space-y-2 text-sm text-slate">
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Custom integrations</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Advanced security</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Multi-environment</li>
                            <li class="flex gap-2"><span class="font-bold text-primary-darker"
                                    aria-hidden="true">✓</span>Ongoing releases</li>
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
                                <span class="text-slate">Be present on the phone your customers carry all day.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Release faster with cross-platform builds instead of two
                                    codebases.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Deliver a consistent experience across devices and OS
                                    versions.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                                <span class="text-slate">Add features later without rebuilding from scratch.</span>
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
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-6">Enquire about a mobile app</a>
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
                    <p class="mt-3 text-slate">
                        Often paired with mobile app development.
                    </p>
                </div>
                <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Web Development</h3>
                            <p class="card-text">
                                A responsive web presence alongside your app.
                            </p>
                            <a href="{{ route('services.show', 'web-development') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">Custom Software Development</h3>
                            <p class="card-text">
                                The backend systems and dashboards behind the app.
                            </p>
                            <a href="{{ route('services.show', 'custom-software-development') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <h3 class="card-title">IT Solutions</h3>
                            <p class="card-text">
                                Cloud hosting and monitoring that keeps the app available.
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
