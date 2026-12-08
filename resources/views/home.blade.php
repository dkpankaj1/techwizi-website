@extends('layouts.app')

@section('title', 'TechWizi — Web, Software &amp; IT Solutions')
@section('description', 'TechWizi delivers web development, custom software, mobile apps, CCTV &amp; security and IT solutions. Explore our services and get in touch.')
@section('og_title', 'TechWizi — Web, Software &amp; IT Solutions')
@section('og_description', 'TechWizi delivers web, software, mobile and IT solutions.')
@section('og_type', 'website')

@section('content')
<main id="main">

      <!-- ===== Hero (TASK-005, REQ-001) ===== -->
      <section
        class="text-white"
        style="background: linear-gradient(135deg, #9a3412 0%, #c2410c 100%)"
        aria-labelledby="hero-title"
      >
        <div
          class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-20 sm:py-28 grid gap-10 lg:grid-cols-2 lg:items-center"
        >
          <div>
            <p
              class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wide mb-5"
            >
              Web · Software · IT Solutions
            </p>
            <h1
              id="hero-title"
              class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight"
            >
              Empowering businesses with smart technology solutions
            </h1>
            <p class="mt-5 max-w-xl text-base sm:text-lg text-orange-50">
              TechWizi builds web platforms, custom software, mobile apps and
              secure IT infrastructure that help your business grow with
              confidence.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row gap-3">
              <a
                href="{{ route('contact') }}"
                class="btn btn-lg bg-white text-primary-darker hover:bg-orange-100"
                >Request a service</a
              >
              <a
                href="{{ route('services.index') }}"
                class="btn btn-lg border border-white/70 text-white hover:bg-white/10"
                >Explore services</a
              >
            </div>
          </div>
          <div class="hidden lg:block">
            <img
              src="https://placehold.co/640x420/9a3412/ffffff?text=Wizi"
              alt="TechWizi delivering technology solutions"
              width="640"
              height="420"
              class="w-full rounded-lg shadow-xl"
              fetchpriority="high"
              decoding="async"
              loading="eager"
            />
          </div>
        </div>
      </section>

      <!-- ===== Overview (TASK-005, REQ-002) ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="overview-title"
      >
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
          <div>
            <span class="badge badge-primary mb-3">About Wizi</span>
            <h2 id="overview-title" class="text-2xl sm:text-3xl font-bold">
              A technology partner built on reliability and results
            </h2>
            <p class="mt-4 text-slate">
              For over a decade, TechWizi has helped startups and established
              businesses design, build and maintain digital products. We pair
              engineering excellence with practical business insight.
            </p>
            <p class="mt-3 text-slate">
              From the first line of code to long-term support, we focus on
              outcomes that move your business forward.
            </p>
            <a href="{{ route('about') }}" class="btn btn-ghost mt-4"
              >Learn more about us →</a
            >
          </div>
          <div class="grid grid-cols-2 gap-4">
            <img
              src="https://placehold.co/300x220/ffedd5/c2410c?text=Team"
              alt="TechWizi engineers collaborating"
              width="300"
              height="220"
              class="rounded-lg"
              loading="lazy"
            />
            <img
              src="https://placehold.co/300x220/ffedd5/c2410c?text=Office"
              alt="TechWizi office"
              width="300"
              height="220"
              class="rounded-lg"
              loading="lazy"
            />
            <img
              src="https://placehold.co/300x220/ffedd5/c2410c?text=Projects"
              alt="Project showcase"
              width="300"
              height="220"
              class="rounded-lg"
              loading="lazy"
            />
            <img
              src="https://placehold.co/300x220/ffedd5/c2410c?text=Support"
              alt="Support team"
              width="300"
              height="220"
              class="rounded-lg"
              loading="lazy"
            />
          </div>
        </div>
      </section>

      <!-- ===== Why choose us (TASK-005, REQ-005) ===== -->
      <section
        class="bg-cloud border-y border-border"
        aria-labelledby="why-title"
      >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
          <div class="text-center max-w-2xl mx-auto">
            <h2 id="why-title" class="text-2xl sm:text-3xl font-bold">
              Why choose Wizi
            </h2>
            <p class="mt-3 text-slate">
              Practical engineering, transparent communication and a genuine
              commitment to your success.
            </p>
          </div>
          <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div class="card">
              <div class="card-body">
                <div
                  class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary-light text-primary-darker mb-4"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="22"
                    height="22"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                  >
                    <polyline points="20 6 9 17 4 12"></polyline>
                  </svg>
                </div>
                <h3 class="card-title">Proven expertise</h3>
                <p class="card-text">
                  A seasoned team delivering web, software and IT solutions
                  across industries.
                </p>
              </div>
            </div>
            <div class="card">
              <div class="card-body">
                <div
                  class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary-light text-primary-darker mb-4"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="22"
                    height="22"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                  >
                    <circle cx="12" cy="12" r="9"></circle>
                    <polyline points="12 7 12 12 16 14"></polyline>
                  </svg>
                </div>
                <h3 class="card-title">On-time delivery</h3>
                <p class="card-text">
                  Clear milestones and disciplined delivery so your projects
                  launch when promised.
                </p>
              </div>
            </div>
            <div class="card">
              <div class="card-body">
                <div
                  class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary-light text-primary-darker mb-4"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="22"
                    height="22"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                  >
                    <path d="M3 12a9 9 0 0 1 18 0v4a2 2 0 0 1-2 2h-2"></path>
                    <path d="M3 16a2 2 0 0 0 2 2h2v-5H5a2 2 0 0 0-2 2z"></path>
                    <path d="M21 16a2 2 0 0 0-2-2h-2"></path>
                  </svg>
                </div>
                <h3 class="card-title">Dedicated support</h3>
                <p class="card-text">
                  Reliable maintenance and responsive support long after
                  go-live.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ===== Featured services (TASK-006, REQ-003) ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="services-title"
      >
        <div class="flex flex-wrap items-end justify-between gap-4">
          <div>
            <h2 id="services-title" class="text-2xl sm:text-3xl font-bold">
              Our services
            </h2>
            <p class="mt-2 text-slate">
              End-to-end technology services tailored to your goals.
            </p>
          </div>
          <a href="{{ route('services.index') }}" class="btn btn-secondary btn-sm"
            >All services</a
          >
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          <div class="card">
            <img
              src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Web+Development"
              alt="Web development service"
              width="600"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body">
              <span class="badge badge-primary mb-2">Service</span>
              <h3 class="card-title">Web Development</h3>
              <p class="card-text">
                Fast, responsive websites and web apps built with modern
                standards.
              </p>
              <a
                href="{{ route('services.show', 'web-development') }}"
                class="btn btn-ghost btn-sm mt-3"
                >View details →</a
              >
            </div>
          </div>
          <div class="card">
            <img
              src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Custom+Software"
              alt="Custom software development service"
              width="600"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body">
              <span class="badge badge-primary mb-2">Service</span>
              <h3 class="card-title">Custom Software Development</h3>
              <p class="card-text">
                Tailored software systems that streamline and scale your
                operations.
              </p>
              <a
                href="{{ route('services.show', 'custom-software-development') }}"
                class="btn btn-ghost btn-sm mt-3"
                >View details →</a
              >
            </div>
          </div>
          <div class="card">
            <img
              src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Mobile+Apps"
              alt="Mobile app development service"
              width="600"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body">
              <span class="badge badge-primary mb-2">Service</span>
              <h3 class="card-title">Mobile App Development</h3>
              <p class="card-text">
                Native and cross-platform apps that put your business in your
                customers’ hands.
              </p>
              <a
                href="{{ route('services.show', 'mobile-app-development') }}"
                class="btn btn-ghost btn-sm mt-3"
                >View details →</a
              >
            </div>
          </div>
        </div>
      </section>

      <!-- ===== Featured projects (TASK-006, REQ-004) ===== -->
      <section
        class="bg-cloud border-y border-border"
        aria-labelledby="projects-title"
      >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
          <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
              <h2 id="projects-title" class="text-2xl sm:text-3xl font-bold">
                Featured projects
              </h2>
              <p class="mt-2 text-slate">A selection of work we’re proud of.</p>
            </div>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary btn-sm"
              >All projects</a
            >
          </div>
          <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div class="card">
              <img
                src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Fintech+Platform"
                alt="Fintech analytics platform"
                width="600"
                height="400"
                class="card-media"
                loading="lazy"
              />
              <div class="card-body">
                <span class="badge badge-primary mb-2">Web Development</span>
                <h3 class="card-title">Fintech Analytics Platform</h3>
                <p class="card-text">
                  A real-time analytics dashboard for a financial services
                  client.
                </p>
                <a
                  href="{{ route('projects.show', 'project-one') }}"
                  class="btn btn-ghost btn-sm mt-3"
                  >View details →</a
                >
              </div>
            </div>
            <div class="card">
              <img
                src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Inventory+System"
                alt="Inventory management system"
                width="600"
                height="400"
                class="card-media"
                loading="lazy"
              />
              <div class="card-body">
                <span class="badge badge-primary mb-2"
                  >Custom Software Development</span
                >
                <h3 class="card-title">Inventory Management System</h3>
                <p class="card-text">
                  A custom stock and order system for a growing retailer.
                </p>
                <a
                  href="{{ route('projects.show', 'project-two') }}"
                  class="btn btn-ghost btn-sm mt-3"
                  >View details →</a
                >
              </div>
            </div>
            <div class="card">
              <img
                src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Field+Service+App"
                alt="Field service mobile app"
                width="600"
                height="400"
                class="card-media"
                loading="lazy"
              />
              <div class="card-body">
                <span class="badge badge-primary mb-2"
                  >Mobile App Development</span
                >
                <h3 class="card-title">Field Service Mobile App</h3>
                <p class="card-text">
                  A mobile app that coordinates field teams in real time.
                </p>
                <a
                  href="{{ route('projects.show', 'project-three') }}"
                  class="btn btn-ghost btn-sm mt-3"
                  >View details →</a
                >
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ===== Stats (TASK-007, REQ-006) ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="stats-title"
      >
        <h2 id="stats-title" class="sr-only">Our achievements</h2>
        <dl class="grid grid-cols-2 gap-6 lg:grid-cols-4 text-center">
          <div class="card">
            <div class="card-body">
              <dd class="font-heading text-4xl font-bold text-primary-darker">
                <span data-count="50">0</span>+
              </dd>
              <dt class="mt-2 text-sm text-slate">Projects delivered</dt>
            </div>
          </div>
          <div class="card">
            <div class="card-body">
              <dd class="font-heading text-4xl font-bold text-primary-darker">
                <span data-count="40">0</span>+
              </dd>
              <dt class="mt-2 text-sm text-slate">Happy clients</dt>
            </div>
          </div>
          <div class="card">
            <div class="card-body">
              <dd class="font-heading text-4xl font-bold text-primary-darker">
                <span data-count="10">0</span>+
              </dd>
              <dt class="mt-2 text-sm text-slate">Years of experience</dt>
            </div>
          </div>
          <div class="card">
            <div class="card-body">
              <dd class="font-heading text-4xl font-bold text-primary-darker">
                <span data-count="5">0</span>
              </dd>
              <dt class="mt-2 text-sm text-slate">Service areas</dt>
            </div>
          </div>
        </dl>
      </section>

      <!-- ===== Testimonials preview (TASK-007, REQ-007) ===== -->
      <section
        class="bg-cloud border-y border-border"
        aria-labelledby="testimonials-title"
      >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
          <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
              <h2
                id="testimonials-title"
                class="text-2xl sm:text-3xl font-bold"
              >
                What clients say
              </h2>
              <p class="mt-2 text-slate">
                Trusted by businesses to deliver real results.
              </p>
            </div>
            <a href="{{ route('testimonials') }}" class="btn btn-secondary btn-sm"
              >All testimonials</a
            >
          </div>
          <div class="mt-10 grid gap-6 md:grid-cols-3">
            <figure class="card">
              <div class="card-body">
                <blockquote class="card-text">
                  “TechWizi delivered our platform ahead of schedule and the
                  quality was outstanding.”
                </blockquote>
                <figcaption class="mt-4 text-sm">
                  <span class="font-semibold text-ink">Ayesha Khan</span
                  ><br /><span class="text-muted">CTO, FinEdge</span>
                </figcaption>
              </div>
            </figure>
            <figure class="card">
              <div class="card-body">
                <blockquote class="card-text">
                  “A dependable partner — clear communication and a team that
                  genuinely cares about outcomes.”
                </blockquote>
                <figcaption class="mt-4 text-sm">
                  <span class="font-semibold text-ink">David Miller</span
                  ><br /><span class="text-muted"
                    >Operations Lead, RetailPro</span
                  >
                </figcaption>
              </div>
            </figure>
            <figure class="card">
              <div class="card-body">
                <blockquote class="card-text">
                  “Our new app transformed how our field teams work. Support has
                  been excellent.”
                </blockquote>
                <figcaption class="mt-4 text-sm">
                  <span class="font-semibold text-ink">Priya Nair</span
                  ><br /><span class="text-muted">Founder, FieldWorks</span>
                </figcaption>
              </div>
            </figure>
          </div>
        </div>
      </section>

      <!-- ===== Contact CTA (TASK-007, REQ-008/009) ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="cta-title"
      >
        <div
          class="rounded-2xl px-6 py-12 sm:px-12 text-center text-white"
          style="background: linear-gradient(135deg, #9a3412 0%, #c2410c 100%)"
        >
          <h2 id="cta-title" class="text-2xl sm:text-3xl font-bold">
            Ready to build something great?
          </h2>
          <p class="mt-3 text-orange-50">
            Tell us about your project and we’ll get back to you.
          </p>
          <div class="mt-6 flex flex-col sm:flex-row gap-3 justify-center">
            <a
              href="{{ route('contact') }}"
              class="btn btn-lg bg-white text-primary-darker hover:bg-orange-100"
              >Request a service</a
            >
            <a
              href="#"
              class="btn btn-lg border border-white/70 text-white hover:bg-white/10"
              data-site-href="phone"
              >Call <span data-site="phone"></span
            ></a>
          </div>
          <p class="mt-6 text-sm text-orange-50">
            Email us at
            <a href="#" class="underline" data-site-href="email"
              ><span data-site="email"></span
            ></a>
          </p>
        </div>
      </section>
    
</main>
@endsection
