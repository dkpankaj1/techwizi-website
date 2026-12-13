@extends('layouts.app')

@section('title', 'Testimonials — TechWizi | Web, Software &amp; IT Solutions')
@section('description',
    'Read what clients say about working with TechWizi on web development, custom software, mobile
    apps, security and IT projects.')
@section('og_title', 'Testimonials — Wizi')
@section('og_description', 'What clients say about working with Wizi.')
@section('og_type', 'website')

@section('content')
    <main id="main" data-animate="auto">

        <!-- ===== Page hero ===== -->
        <section class="relative overflow-hidden bg-ink text-white" aria-labelledby="testimonials-title">
            <div class="hero-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-primary/25 blur-3xl"
                aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-primary-darker/40 blur-3xl"
                aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-10 text-center sm:px-6 sm:py-12 lg:px-8">
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-orange-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    Testimonials
                </p>
                <h1 id="testimonials-title"
                    class="mx-auto mt-4 max-w-4xl text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl lg:text-5xl">
                    What our <span class="text-primary">clients say</span>
                </h1>
                <p class="mx-auto mt-4 max-w-2xl text-base text-orange-100/80 sm:text-lg">
                    Real feedback from businesses we have worked with across web,
                    software, mobile, security and IT.
                </p>
                <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="#stories" class="btn btn-lg bg-primary text-ink hover:bg-primary-dark">Read stories →</a>
                    <a href="{{ route('contact') }}"
                        class="btn btn-lg border border-white/25 bg-white/5 text-white hover:bg-white/10">Work with us</a>
                </div>
            </div>
        </section>

        <!-- ===== Testimonial carousel (REQ-045…049) ===== -->
        <section id="stories" class="scroll-mt-24 bg-surface" aria-labelledby="carousel-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <div class="flex justify-center">
                        <p class="section-eyebrow">Client stories</p>
                    </div>
                    <h2 id="carousel-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Client feedback
                    </h2>
                    <p class="mt-3 text-slate">
                        Swipe, use the arrows or the pagination dots to browse.
                    </p>
                </div>

                <div class="carousel mt-10" data-carousel role="group" aria-roledescription="carousel"
                    aria-labelledby="carousel-title" tabindex="0">
                    <div class="carousel-track" data-carousel-track aria-live="off">
                        <!-- 1 -->
                        <div class="carousel-slide" data-carousel-slide>
                            <figure class="card">
                                <div class="card-body">
                                    <div class="rating" aria-label="Rated 5 out of 5">
                                        <span aria-hidden="true">★★★★★</span>
                                    </div>
                                    <blockquote class="mt-3 text-slate">
                                        “They replaced a patchwork of spreadsheets with one
                                        dashboard our whole team trusts. Reporting now takes minutes
                                        instead of days.”
                                    </blockquote>
                                    <figcaption class="mt-4 flex items-center gap-3">
                                        <img src="https://placehold.co/96x96/ffedd5/c2410c?text=JR"
                                            alt="Portrait of James Ridgeway" width="96" height="96"
                                            class="h-12 w-12 rounded-full" loading="lazy" />
                                        <span>
                                            <span class="block font-semibold text-ink">James Ridgeway</span>
                                            <span class="block text-sm text-muted">Head of Operations, Meridian
                                                Capital</span>
                                        </span>
                                    </figcaption>
                                </div>
                            </figure>
                        </div>

                        <!-- 2 -->
                        <div class="carousel-slide" data-carousel-slide>
                            <figure class="card">
                                <div class="card-body">
                                    <div class="rating" aria-label="Rated 5 out of 5">
                                        <span aria-hidden="true">★★★★★</span>
                                    </div>
                                    <blockquote class="mt-3 text-slate">
                                        “Stock levels finally match reality. The reorder alerts
                                        alone have saved us from three stockouts this quarter.”
                                    </blockquote>
                                    <figcaption class="mt-4 flex items-center gap-3">
                                        <img src="https://placehold.co/96x96/ffedd5/c2410c?text=PA"
                                            alt="Portrait of Priya Anand" width="96" height="96"
                                            class="h-12 w-12 rounded-full" loading="lazy" />
                                        <span>
                                            <span class="block font-semibold text-ink">Priya Anand</span>
                                            <span class="block text-sm text-muted">Supply Chain Manager, Northline
                                                Retail</span>
                                        </span>
                                    </figcaption>
                                </div>
                            </figure>
                        </div>

                        <!-- 3 -->
                        <div class="carousel-slide" data-carousel-slide>
                            <figure class="card">
                                <div class="card-body">
                                    <div class="rating" aria-label="Rated 5 out of 5">
                                        <span aria-hidden="true">★★★★★</span>
                                    </div>
                                    <blockquote class="mt-3 text-slate">
                                        “Our engineers stopped phoning the office for job sheets.
                                        Everything is in the app, even in basements with no signal.”
                                    </blockquote>
                                    <figcaption class="mt-4 flex items-center gap-3">
                                        <img src="https://placehold.co/96x96/ffedd5/c2410c?text=TO"
                                            alt="Portrait of Tom Okafor" width="96" height="96"
                                            class="h-12 w-12 rounded-full" loading="lazy" />
                                        <span>
                                            <span class="block font-semibold text-ink">Tom Okafor</span>
                                            <span class="block text-sm text-muted">Field Operations Lead, Urbanline
                                                Facilities</span>
                                        </span>
                                    </figcaption>
                                </div>
                            </figure>
                        </div>

                        <!-- 4 -->
                        <div class="carousel-slide" data-carousel-slide>
                            <figure class="card">
                                <div class="card-body">
                                    <div class="rating" aria-label="Rated 4 out of 5">
                                        <span aria-hidden="true">★★★★☆</span>
                                    </div>
                                    <blockquote class="mt-3 text-slate">
                                        “Eight branches, one consistent system. Reviewing an
                                        incident now takes a couple of clicks rather than a site
                                        visit.”
                                    </blockquote>
                                    <figcaption class="mt-4 flex items-center gap-3">
                                        <img src="https://placehold.co/96x96/ffedd5/c2410c?text=LM"
                                            alt="Portrait of Laura Mensah" width="96" height="96"
                                            class="h-12 w-12 rounded-full" loading="lazy" />
                                        <span>
                                            <span class="block font-semibold text-ink">Laura Mensah</span>
                                            <span class="block text-sm text-muted">Retail Operations Director, Broadway
                                                Stores</span>
                                        </span>
                                    </figcaption>
                                </div>
                            </figure>
                        </div>

                        <!-- 5 -->
                        <div class="carousel-slide" data-carousel-slide>
                            <figure class="card">
                                <div class="card-body">
                                    <div class="rating" aria-label="Rated 5 out of 5">
                                        <span aria-hidden="true">★★★★★</span>
                                    </div>
                                    <blockquote class="mt-3 text-slate">
                                        “The migration happened over a weekend and nobody noticed
                                        anything except that everything got faster.”
                                    </blockquote>
                                    <figcaption class="mt-4 flex items-center gap-3">
                                        <img src="https://placehold.co/96x96/ffedd5/c2410c?text=DS"
                                            alt="Portrait of Daniel Sorensen" width="96" height="96"
                                            class="h-12 w-12 rounded-full" loading="lazy" />
                                        <span>
                                            <span class="block font-semibold text-ink">Daniel Sorensen</span>
                                            <span class="block text-sm text-muted">Managing Partner, Halden &amp;
                                                Co.</span>
                                        </span>
                                    </figcaption>
                                </div>
                            </figure>
                        </div>

                        <!-- 6 -->
                        <div class="carousel-slide" data-carousel-slide>
                            <figure class="card">
                                <div class="card-body">
                                    <div class="rating" aria-label="Rated 5 out of 5">
                                        <span aria-hidden="true">★★★★★</span>
                                    </div>
                                    <blockquote class="mt-3 text-slate">
                                        “Clear communication from scoping to launch. We always knew
                                        what was happening and what came next.”
                                    </blockquote>
                                    <figcaption class="mt-4 flex items-center gap-3">
                                        <img src="https://placehold.co/96x96/ffedd5/c2410c?text=AC"
                                            alt="Portrait of Amara Chukwu" width="96" height="96"
                                            class="h-12 w-12 rounded-full" loading="lazy" />
                                        <span>
                                            <span class="block font-semibold text-ink">Amara Chukwu</span>
                                            <span class="block text-sm text-muted">Marketing Director, Verdant
                                                Health</span>
                                        </span>
                                    </figcaption>
                                </div>
                            </figure>
                        </div>

                        <!-- 7 -->
                        <div class="carousel-slide" data-carousel-slide>
                            <figure class="card">
                                <div class="card-body">
                                    <div class="rating" aria-label="Rated 4 out of 5">
                                        <span aria-hidden="true">★★★★☆</span>
                                    </div>
                                    <blockquote class="mt-3 text-slate">
                                        “A small, responsive team that understood our industry
                                        quickly. The portal has cut our onboarding admin in half.”
                                    </blockquote>
                                    <figcaption class="mt-4 flex items-center gap-3">
                                        <img src="https://placehold.co/96x96/ffedd5/c2410c?text=RH"
                                            alt="Portrait of Rachel Hutton" width="96" height="96"
                                            class="h-12 w-12 rounded-full" loading="lazy" />
                                        <span>
                                            <span class="block font-semibold text-ink">Rachel Hutton</span>
                                            <span class="block text-sm text-muted">People Lead, Cobalt Logistics</span>
                                        </span>
                                    </figcaption>
                                </div>
                            </figure>
                        </div>

                        <!-- 8 (no photo or rating - optional content omitted) -->
                        <div class="carousel-slide" data-carousel-slide>
                            <figure class="card">
                                <div class="card-body">
                                    <blockquote class="mt-3 text-slate">
                                        “Straightforward advice, no jargon and no surprise invoices.
                                        Exactly what a growing business needs from an IT partner.”
                                    </blockquote>
                                    <figcaption class="mt-4">
                                        <span class="block font-semibold text-ink">Ben Whitfield</span>
                                        <span class="block text-sm text-muted">Owner, Whitfield Joinery</span>
                                    </figcaption>
                                </div>
                            </figure>
                        </div>

                        <!-- 9 -->
                        <div class="carousel-slide" data-carousel-slide>
                            <figure class="card">
                                <div class="card-body">
                                    <div class="rating" aria-label="Rated 5 out of 5">
                                        <span aria-hidden="true">★★★★★</span>
                                    </div>
                                    <blockquote class="mt-3 text-slate">
                                        “The new site loads instantly on phones and enquiries have
                                        gone up noticeably since launch.”
                                    </blockquote>
                                    <figcaption class="mt-4 flex items-center gap-3">
                                        <img src="https://placehold.co/96x96/ffedd5/c2410c?text=SN"
                                            alt="Portrait of Sofia Nunes" width="96" height="96"
                                            class="h-12 w-12 rounded-full" loading="lazy" />
                                        <span>
                                            <span class="block font-semibold text-ink">Sofia Nunes</span>
                                            <span class="block text-sm text-muted">Founder, Atelier Nine</span>
                                        </span>
                                    </figcaption>
                                </div>
                            </figure>
                        </div>

                        <!-- 10 -->
                        <div class="carousel-slide" data-carousel-slide>
                            <figure class="card">
                                <div class="card-body">
                                    <div class="rating" aria-label="Rated 5 out of 5">
                                        <span aria-hidden="true">★★★★★</span>
                                    </div>
                                    <blockquote class="mt-3 text-slate">
                                        “They stayed on after go-live to train the team and fix the
                                        small things. That follow-through is why we came back.”
                                    </blockquote>
                                    <figcaption class="mt-4 flex items-center gap-3">
                                        <img src="https://placehold.co/96x96/ffedd5/c2410c?text=IK"
                                            alt="Portrait of Imran Khalid" width="96" height="96"
                                            class="h-12 w-12 rounded-full" loading="lazy" />
                                        <span>
                                            <span class="block font-semibold text-ink">Imran Khalid</span>
                                            <span class="block text-sm text-muted">IT Manager, Beacon Education
                                                Trust</span>
                                        </span>
                                    </figcaption>
                                </div>
                            </figure>
                        </div>
                    </div>

                    <!-- Controls -->
                    <div class="mt-8 flex items-center justify-center gap-4">
                        <button type="button" class="carousel-btn" data-carousel-prev
                            aria-label="Previous testimonials">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </button>
                        <div class="carousel-dots" data-carousel-dots role="group"
                            aria-label="Choose testimonial group"></div>
                        <button type="button" class="carousel-btn" data-carousel-next aria-label="Next testimonials">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>
                    </div>
                    <p class="mt-3 text-center text-sm text-muted" role="status" aria-live="polite"
                        data-carousel-status>
                        Slide group 1 of 1
                    </p>
                </div>
            </div>
        </section>

        <!-- ===== CTA ===== -->
        <section class="border-y border-border bg-cloud" aria-labelledby="testimonials-cta-title">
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
                        <h2 id="testimonials-cta-title" class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                            Ready for your own story?
                        </h2>
                        <p class="mt-4 text-base text-orange-100/80 sm:text-lg">
                            Tell us what you need and we will show you how we have solved it
                            before.
                        </p>
                        <a href="{{ route('contact') }}"
                            class="btn btn-lg bg-primary text-ink hover:bg-primary-dark mt-8">Start a conversation</a>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
