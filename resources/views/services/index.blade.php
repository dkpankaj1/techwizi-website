@extends('layouts.app')

@section('title', 'Services — TechWizi | Web, Software &amp; IT Solutions')
@section('description',
    'Explore TechWizi services — web development, custom software, mobile apps, CCTV &amp; security
    solutions and IT solutions for growing businesses.')
@section('og_title', 'Services — Wizi')
@section('og_description', 'Web development, custom software, mobile apps, CCTV &amp; security and IT solutions.')
@section('og_type', 'website')

@section('content')
    <main id="main" data-animate="auto">

        <!-- ===== Page hero ===== -->
        <section class="relative overflow-hidden bg-ink text-white" aria-labelledby="services-hero-title">
            <div class="hero-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-primary/25 blur-3xl"
                aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-primary-darker/40 blur-3xl"
                aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-10 text-center sm:px-6 sm:py-12 lg:px-8">
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-orange-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    Our Services
                </p>
                <h1 id="services-hero-title"
                    class="mx-auto mt-4 max-w-4xl text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl lg:text-5xl">
                    Technology services built around
                    <span class="text-primary">your business</span>
                </h1>
                <p class="mx-auto mt-4 max-w-2xl text-base text-orange-100/80 sm:text-lg">
                    From websites and custom software to mobile apps, security systems
                    and day-to-day IT support — one partner for the full stack.
                </p>
                <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="#services-list" class="btn btn-lg bg-primary text-ink hover:bg-primary-dark">Explore services
                        →</a>
                    <a href="{{ route('contact') }}"
                        class="btn btn-lg border border-white/25 bg-white/5 text-white hover:bg-white/10">Get a quote</a>
                </div>
            </div>
        </section>

        <!-- ===== Services listing (REQ-018…022) ===== -->
        <section id="services-list" class="scroll-mt-24 bg-surface" aria-labelledby="services-list-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="max-w-2xl">
                    <p class="section-eyebrow">Our services</p>
                    <h2 id="services-list-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        What we do
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        Five core services, delivered by one experienced team.
                    </p>
                </div>

                <ul class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-6">
                    <li
                        class="group flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg md:col-span-1 lg:col-span-3">
                        <span
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <polyline points="16 18 22 12 16 6"></polyline>
                                <polyline points="8 6 2 12 8 18"></polyline>
                            </svg>
                        </span>
                        <span class="mt-5 badge badge-primary self-start">Service</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">
                            Web Development
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            Fast, responsive websites and web applications built with modern
                            standards, clean code and search-friendly structure.
                        </p>
                        <a href="{{ route('services.show', 'web-development') }}"
                            class="mt-auto inline-flex items-center gap-1 border-t border-border pt-4 text-sm font-semibold text-primary-darker hover:text-primary-dark">Explore
                            service <span aria-hidden="true">→</span></a>
                    </li>

                    <li
                        class="group flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg md:col-span-1 lg:col-span-3">
                        <span
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                <polyline points="2 17 12 22 22 17"></polyline>
                                <polyline points="2 12 12 17 22 12"></polyline>
                            </svg>
                        </span>
                        <span class="mt-5 badge badge-primary self-start">Service</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">
                            Custom Software Development
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            Tailored software systems that automate work, remove friction
                            and scale with your operations.
                        </p>
                        <a href="{{ route('services.show', 'custom-software-development') }}"
                            class="mt-auto inline-flex items-center gap-1 border-t border-border pt-4 text-sm font-semibold text-primary-darker hover:text-primary-dark">Explore
                            service <span aria-hidden="true">→</span></a>
                    </li>

                    <li
                        class="group flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg md:col-span-1 lg:col-span-2">
                        <span
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                                <line x1="12" y1="18" x2="12.01" y2="18"></line>
                            </svg>
                        </span>
                        <span class="mt-5 badge badge-primary self-start">Service</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">
                            Mobile App Development
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            Native and cross-platform apps that put your business in your
                            customers’ hands, on iOS and Android.
                        </p>
                        <a href="{{ route('services.show', 'mobile-app-development') }}"
                            class="mt-auto inline-flex items-center gap-1 border-t border-border pt-4 text-sm font-semibold text-primary-darker hover:text-primary-dark">Explore
                            service <span aria-hidden="true">→</span></a>
                    </li>

                    <li
                        class="group flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg md:col-span-1 lg:col-span-2">
                        <span
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M23 7l-7 5 7 5V7z"></path>
                                <rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
                            </svg>
                        </span>
                        <span class="mt-5 badge badge-primary self-start">Service</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">
                            CCTV &amp; Security Solutions
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            Surveillance, access control and monitoring systems designed,
                            installed and supported end to end.
                        </p>
                        <a href="{{ route('services.show', 'cctv-security-solutions') }}"
                            class="mt-auto inline-flex items-center gap-1 border-t border-border pt-4 text-sm font-semibold text-primary-darker hover:text-primary-dark">Explore
                            service <span aria-hidden="true">→</span></a>
                    </li>

                    <li
                        class="group flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg md:col-span-2 lg:col-span-2">
                        <span
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect>
                                <rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect>
                                <line x1="6" y1="6" x2="6.01" y2="6"></line>
                                <line x1="6" y1="18" x2="6.01" y2="18"></line>
                            </svg>
                        </span>
                        <span class="mt-5 badge badge-primary self-start">Service</span>
                        <h3 class="mt-4 font-heading text-xl font-semibold text-ink">
                            IT Solutions
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            Infrastructure, networking, cloud and ongoing support that keep
                            your business running securely.
                        </p>
                        <a href="{{ route('services.show', 'it-solutions') }}"
                            class="mt-auto inline-flex items-center gap-1 border-t border-border pt-4 text-sm font-semibold text-primary-darker hover:text-primary-dark">Explore
                            service <span aria-hidden="true">→</span></a>
                    </li>
                </ul>
            </div>
        </section>

        <!-- ===== Why choose us ===== -->
        <section class="border-y border-border bg-cloud" aria-labelledby="why-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="max-w-2xl">
                    <p class="section-eyebrow">Why Wizi</p>
                    <h2 id="why-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Why work with us
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        Clear communication, dependable delivery and support after launch.
                    </p>
                </div>
                <ul class="mt-12 grid gap-8 sm:grid-cols-3">
                    <li class="border-t-2 border-primary pt-6">
                        <h3 class="font-heading text-lg font-semibold text-ink">
                            One accountable team
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            Design, build and support handled by the same people — no
                            hand-offs, no finger-pointing.
                        </p>
                    </li>
                    <li class="border-t-2 border-primary pt-6">
                        <h3 class="font-heading text-lg font-semibold text-ink">
                            Built to last
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            Maintainable code, documented decisions and solutions that
                            still make sense years later.
                        </p>
                    </li>
                    <li class="border-t-2 border-primary pt-6">
                        <h3 class="font-heading text-lg font-semibold text-ink">
                            Support that answers
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            Responsive help when you need it, with clear ownership of
                            every issue.
                        </p>
                    </li>
                </ul>
            </div>
        </section>

        <!-- ===== Enquiry CTA (REQ-022) ===== -->
        <section class="bg-surface" aria-labelledby="services-cta-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="relative overflow-hidden rounded-3xl bg-ink px-6 py-12 text-center sm:px-12 sm:py-16">
                    <div class="dot-grid-light pointer-events-none absolute inset-0 opacity-30" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-primary/25 blur-3xl"
                        aria-hidden="true"></div>
                    <div class="relative mx-auto max-w-2xl">
                        <div class="flex justify-center">
                            <p class="section-eyebrow section-eyebrow--light">
                                Start a project
                            </p>
                        </div>
                        <h2 id="services-cta-title" class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                            Not sure which service you need?
                        </h2>
                        <p class="mt-4 text-base text-orange-100/80 sm:text-lg">
                            Tell us about your goals and we’ll recommend the right approach.
                        </p>
                        <a href="{{ route('contact') }}"
                            class="btn btn-lg bg-primary text-ink hover:bg-primary-dark mt-8">Enquire about a service</a>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
