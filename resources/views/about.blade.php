@extends('layouts.app')

@section('title', 'About Us — TechWizi | Web, Software &amp; IT Solutions')
@section('description',
    'Learn about TechWizi — our story, mission, values and the team behind our web, software and IT
    solutions.')
@section('og_title', 'About Us — Wizi')
@section('og_description', 'Learn about TechWizi — our story, mission, values and team.')
@section('og_type', 'website')

@section('content')
    <main id="main" data-animate="auto">

        <!-- ===== Page hero (REQ-011) ===== -->
        <section class="relative overflow-hidden bg-ink text-white" aria-labelledby="about-title">
            <div class="hero-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-primary/25 blur-3xl"
                aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-primary-darker/40 blur-3xl"
                aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-10 text-center sm:px-6 sm:py-12 lg:px-8">
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-orange-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    About Us
                </p>
                <h1 id="about-title"
                    class="mx-auto mt-4 max-w-4xl text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl lg:text-5xl">
                    Technology partners you can
                    <span class="text-primary">trust</span>
                </h1>
                <p class="mx-auto mt-4 max-w-2xl text-base text-orange-100/80 sm:text-lg">
                    TechWizi is a team of engineers and problem-solvers helping
                    businesses turn ideas into reliable digital products.
                </p>
                <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="#history" class="btn btn-lg bg-primary text-ink hover:bg-primary-dark">Our story</a>
                    <a href="{{ route('contact') }}"
                        class="btn btn-lg border border-white/25 bg-white/5 text-white hover:bg-white/10">Work with us →</a>
                </div>
            </div>
        </section>

        <!-- ===== Our story (REQ-011, REQ-012) ===== -->
        <section id="history" class="scroll-mt-24 bg-surface" aria-labelledby="history-title">
            <div
                class="mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-2 lg:items-center lg:gap-16 lg:px-8">
                <div>
                    <p class="section-eyebrow">Our story</p>
                    <h2 id="history-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Built on experience, driven by results
                    </h2>
                    <p class="mt-5 text-base text-slate sm:text-lg">
                        Founded to make high-quality technology accessible to growing
                        businesses, TechWizi has grown from a small studio into a trusted
                        partner across web, software and IT.
                    </p>
                    <p class="mt-4 text-slate">
                        Over the years we have delivered websites, custom platforms and IT
                        solutions — always with a focus on craftsmanship and measurable
                        outcomes.
                    </p>
                    <div class="mt-8 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-xl border border-border bg-cloud px-4 py-3">
                            <p class="font-heading text-base font-bold text-ink">Web</p>
                            <p class="mt-0.5 text-xs text-muted">Platforms &amp; apps</p>
                        </div>
                        <div class="rounded-xl border border-border bg-cloud px-4 py-3">
                            <p class="font-heading text-base font-bold text-ink">Software</p>
                            <p class="mt-0.5 text-xs text-muted">Custom systems</p>
                        </div>
                        <div class="rounded-xl border border-border bg-cloud px-4 py-3">
                            <p class="font-heading text-base font-bold text-ink">IT</p>
                            <p class="mt-0.5 text-xs text-muted">
                                Infrastructure &amp; support
                            </p>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="pointer-events-none absolute -bottom-5 -right-5 hidden h-full w-full rounded-3xl border-2 border-primary/25 sm:block"
                        aria-hidden="true"></div>
                    <img src="{{ asset('images/about/about-story.webp') }}"
                        alt="TechWizi team collaborating around a laptop in their office" width="1672" height="941"
                        class="relative aspect-video w-full rounded-2xl object-cover" loading="lazy" />
                    <div
                        class="absolute -bottom-6 left-5 flex items-center gap-3 rounded-xl border border-border bg-surface px-4 py-3 shadow-lg">
                        <span
                            class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-light text-primary-darker"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="8" r="6"></circle>
                                <path d="M15.5 13.5 17 22l-5-3-5 3 1.5-8.5"></path>
                            </svg>
                        </span>
                        <span>
                            <span class="block font-heading text-lg font-bold text-ink">5+ years</span>
                            <span class="block text-xs text-muted">Of hands-on delivery</span>
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== Mission & vision (REQ-013) ===== -->
        <section class="relative overflow-hidden border-y border-orange-100 bg-primary-light/60" aria-labelledby="mv-title">
            <div class="dot-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="max-w-2xl">
                    <p class="section-eyebrow">Purpose</p>
                    <h2 id="mv-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Mission &amp; vision
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        What drives us every day.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-2">
                    <article class="rounded-2xl border border-orange-100 bg-surface p-8 shadow-sm">
                        <span
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"></circle>
                                <circle cx="12" cy="12" r="4"></circle>
                            </svg>
                        </span>
                        <p class="mt-6 text-xs font-semibold uppercase tracking-widest text-primary-darker">
                            Our mission
                        </p>
                        <h3 class="mt-2 font-heading text-xl font-semibold text-ink">
                            Technology that solves real problems
                        </h3>
                        <p class="mt-3 text-slate">
                            To help businesses grow by delivering dependable,
                            well-engineered technology that solves real problems.
                        </p>
                    </article>

                    <article class="relative overflow-hidden rounded-2xl bg-ink p-8 text-white shadow-lg">
                        <div class="dot-grid-light pointer-events-none absolute inset-0 opacity-40" aria-hidden="true">
                        </div>
                        <div class="relative">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/10 text-orange-200"
                                aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </span>
                            <p class="mt-6 text-xs font-semibold uppercase tracking-widest text-orange-200">
                                Our vision
                            </p>
                            <h3 class="mt-2 font-heading text-xl font-semibold text-white">
                                A long-term partner of choice
                            </h3>
                            <p class="mt-3 text-orange-100/80">
                                To be the long-term technology partner of choice for ambitious
                                businesses seeking lasting digital impact.
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ===== Core values (REQ-014) ===== -->
        <section class="bg-surface" aria-labelledby="values-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="max-w-2xl">
                    <p class="section-eyebrow">What we stand for</p>
                    <h2 id="values-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Our core values
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        The principles behind every project.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <article
                        class="relative overflow-hidden rounded-2xl border border-border bg-surface p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-primary to-primary-darker"
                            aria-hidden="true"></span>
                        <div class="flex items-center justify-between">
                            <span
                                class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                                aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                </svg>
                            </span>
                            <span class="font-heading text-xs font-bold tracking-widest text-muted"
                                aria-hidden="true">01</span>
                        </div>
                        <h3 class="mt-6 font-heading text-xl font-semibold text-ink">
                            Integrity
                        </h3>
                        <p class="mt-2 text-slate">
                            We are honest, transparent and accountable in everything we do.
                        </p>
                    </article>

                    <article
                        class="relative overflow-hidden rounded-2xl border border-border bg-surface p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-primary to-primary-darker"
                            aria-hidden="true"></span>
                        <div class="flex items-center justify-between">
                            <span
                                class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                                aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="12 2 15 9 22 9.3 16.5 14 18.5 21 12 17 5.5 21 7.5 14 2 9.3 9 9">
                                    </polygon>
                                </svg>
                            </span>
                            <span class="font-heading text-xs font-bold tracking-widest text-muted"
                                aria-hidden="true">02</span>
                        </div>
                        <h3 class="mt-6 font-heading text-xl font-semibold text-ink">
                            Quality
                        </h3>
                        <p class="mt-2 text-slate">
                            We sweat the details to deliver reliable, well-built solutions.
                        </p>
                    </article>

                    <article
                        class="relative overflow-hidden rounded-2xl border border-border bg-surface p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-primary to-primary-darker"
                            aria-hidden="true"></span>
                        <div class="flex items-center justify-between">
                            <span
                                class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                                aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                            </span>
                            <span class="font-heading text-xs font-bold tracking-widest text-muted"
                                aria-hidden="true">03</span>
                        </div>
                        <h3 class="mt-6 font-heading text-xl font-semibold text-ink">
                            Partnership
                        </h3>
                        <p class="mt-2 text-slate">
                            We work as an extension of your team, invested in your success.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- ===== Achievements (REQ-015) ===== -->
        <section class="relative overflow-hidden" style="background: linear-gradient(135deg, #9a3412 0%, #c2410c 100%)"
            aria-labelledby="ach-title">
            <div class="dot-grid-light pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <div class="flex justify-center">
                        <p class="section-eyebrow section-eyebrow--on-brand">
                            By the numbers
                        </p>
                    </div>
                    <h2 id="ach-title" class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                        Our achievements
                    </h2>
                </div>

                <dl class="mt-10 grid grid-cols-2 gap-y-10 lg:grid-cols-4 lg:gap-y-0">
                    <div
                        class="flex flex-col items-center px-4 text-center lg:border-l lg:border-white/20 lg:first:border-l-0">
                        <dt class="order-2 mt-2 text-sm font-medium text-orange-100">
                            Projects delivered
                        </dt>
                        <dd class="order-1 font-heading text-4xl font-bold text-white sm:text-5xl">
                            <span data-count="50">50</span><span class="text-orange-200">+</span>
                        </dd>
                    </div>
                    <div
                        class="flex flex-col items-center px-4 text-center lg:border-l lg:border-white/20 lg:first:border-l-0">
                        <dt class="order-2 mt-2 text-sm font-medium text-orange-100">
                            Happy clients
                        </dt>
                        <dd class="order-1 font-heading text-4xl font-bold text-white sm:text-5xl">
                            <span data-count="50">50</span><span class="text-orange-200">+</span>
                        </dd>
                    </div>
                    <div
                        class="flex flex-col items-center px-4 text-center lg:border-l lg:border-white/20 lg:first:border-l-0">
                        <dt class="order-2 mt-2 text-sm font-medium text-orange-100">
                            Years of experience
                        </dt>
                        <dd class="order-1 font-heading text-4xl font-bold text-white sm:text-5xl">
                            <span data-count="5">5</span><span class="text-orange-200">+</span>
                        </dd>
                    </div>
                    <div
                        class="flex flex-col items-center px-4 text-center lg:border-l lg:border-white/20 lg:first:border-l-0">
                        <dt class="order-2 mt-2 text-sm font-medium text-orange-100">
                            Client satisfaction
                        </dt>
                        <dd class="order-1 font-heading text-4xl font-bold text-white sm:text-5xl">
                            <span data-count="98">98</span><span class="text-orange-200">%</span>
                        </dd>
                    </div>
                </dl>
            </div>
        </section>

        <!-- ===== Team (REQ-016, REQ-017) ===== -->
        <section class="border-y border-border bg-cloud" aria-labelledby="team-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <div class="flex justify-center">
                        <p class="section-eyebrow">The people</p>
                    </div>
                    <h2 id="team-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Our team
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        Experienced people dedicated to your success.
                    </p>
                </div>

                <ul class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <li
                        class="group overflow-hidden rounded-2xl border border-border bg-surface shadow-sm transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg">
                        <img src="{{ asset('images/team/dipankar-kumar-pankaj.jpg') }}" alt="Portrait of Dipankar Kumar"
                            width="460" height="460"
                            class="mx-auto mt-6 h-40 w-40 rounded-full object-cover sm:h-48 sm:w-48" loading="lazy" />
                        <div class="p-5 text-center">
                            <h3 class="font-heading text-lg font-semibold text-ink">Dipankar Kumar</h3>
                            <p class="mt-1 text-sm font-medium text-primary-darker">
                                Software Development
                            </p>
                            <p class="mt-2 text-sm text-muted">
                                Laravel &middot; React.js &middot; Inertia.js &middot; RAG &amp; Vector Search &middot; PHP
                                &middot; MySQL &middot; PostgreSQL
                            </p>
                        </div>
                    </li>
                    <li
                        class="group overflow-hidden rounded-2xl border border-border bg-surface shadow-sm transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg">
                        <img src="{{ asset('images/team/yogesh-prajapati.jpg') }}" alt="Portrait of Yogesh Prajapati"
                            width="400" height="400"
                            class="mx-auto mt-6 h-40 w-40 rounded-full object-cover sm:h-48 sm:w-48" loading="lazy" />
                        <div class="p-5 text-center">
                            <h3 class="font-heading text-lg font-semibold text-ink">Yogesh Prajapati</h3>
                            <p class="mt-1 text-sm font-medium text-primary-darker">
                                Software Development
                            </p>
                            <p class="mt-2 text-sm text-muted">
                                MERN Stack Developer &middot; Java &amp; DSA &middot; Open Source Contributor
                                (GSSoC’25 &amp; OSCI’25)
                            </p>
                        </div>
                    </li>
                    <li
                        class="group overflow-hidden rounded-2xl border border-border bg-surface shadow-sm transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg">
                        <img src="{{ asset('images/team/nasir-husain.jpg') }}" alt="Portrait of Nasir Husain"
                            width="400" height="400"
                            class="mx-auto mt-6 h-40 w-40 rounded-full object-cover sm:h-48 sm:w-48" loading="lazy" />
                        <div class="p-5 text-center">
                            <h3 class="font-heading text-lg font-semibold text-ink">Nasir Husain</h3>
                            <p class="mt-1 text-sm font-medium text-primary-darker">
                                Junior Tech Intern
                            </p>
                            <p class="mt-2 text-sm text-muted">
                                Office productivity tools &amp; basic networking
                            </p>
                        </div>
                    </li>
                    <li
                        class="group overflow-hidden rounded-2xl border border-border bg-surface shadow-sm transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg">
                        <div class="mx-auto mt-6 flex h-40 w-40 items-center justify-center rounded-full bg-primary-light font-heading text-3xl font-bold text-primary-darker sm:h-48 sm:w-48"
                            aria-hidden="true">AA</div>
                        <div class="p-5 text-center">
                            <h3 class="font-heading text-lg font-semibold text-ink">Ajaj Alam</h3>
                            <p class="mt-1 text-sm font-medium text-primary-darker">
                                Software Development
                            </p>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        <!-- ===== CTA ===== -->
        <section class="bg-surface" aria-labelledby="about-cta-title">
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
                        <h2 id="about-cta-title" class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                            Let’s work together
                        </h2>
                        <p class="mt-4 text-base text-orange-100/80 sm:text-lg">
                            Ready to start your next project? We’d love to hear from you.
                        </p>
                        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                            <a href="{{ route('contact') }}"
                                class="btn btn-lg bg-primary text-ink hover:bg-primary-dark">Request a service</a>
                            <a href="#"
                                class="btn btn-lg border border-white/25 bg-white/5 text-white hover:bg-white/10"
                                data-site-href="email">Email us</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
