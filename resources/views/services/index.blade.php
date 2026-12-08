@extends('layouts.app')

@section('title', 'Services — TechWizi | Web, Software &amp; IT Solutions')
@section('description', 'Explore TechWizi services — web development, custom software, mobile apps, CCTV &amp; security solutions and IT solutions for growing businesses.')
@section('og_title', 'Services — Wizi')
@section('og_description', 'Web development, custom software, mobile apps, CCTV &amp; security and IT solutions.')
@section('og_type', 'website')

@section('content')
<main id="main">

      <!-- ===== Page hero ===== -->
      <section
        class="text-white"
        style="background: linear-gradient(135deg, #9a3412 0%, #c2410c 100%)"
        aria-labelledby="services-hero-title"
      >
        <div
          class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-20 sm:py-24 text-center"
        >
          <p
            class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wide mb-5"
          >
            Our Services
          </p>
          <h1
            id="services-hero-title"
            class="text-3xl sm:text-4xl lg:text-5xl font-bold"
          >
            Technology services built around your business
          </h1>
          <p class="mt-4 max-w-2xl mx-auto text-base sm:text-lg text-orange-50">
            From websites and custom software to mobile apps, security systems
            and day-to-day IT support — one partner for the full stack.
          </p>
        </div>
      </section>

      <!-- ===== Services listing (REQ-018…022) ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="services-list-title"
      >
        <div class="text-center max-w-2xl mx-auto">
          <h2 id="services-list-title" class="text-2xl sm:text-3xl font-bold">
            What we do
          </h2>
          <p class="mt-3 text-slate">
            Five core services, delivered by one experienced team.
          </p>
        </div>

        <ul class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          <!-- Service 1: Web Development -->
          <li class="card">
            <img
              src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Web+Development"
              alt="Web development service — responsive websites and web apps"
              width="600"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body flex flex-col">
              <span class="badge badge-primary mb-2">Service</span>
              <h3 class="card-title">Web Development</h3>
              <p class="card-text">
                Fast, responsive websites and web applications built with modern
                standards, clean code and search-friendly structure.
              </p>
              <a
                href="{{ route('services.show', 'web-development') }}"
                class="btn btn-ghost btn-sm mt-4 self-start"
                >View details →</a
              >
            </div>
          </li>

          <!-- Service 2: Custom Software Development -->
          <li class="card">
            <img
              src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Custom+Software"
              alt="Custom software development service — tailored business systems"
              width="600"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body flex flex-col">
              <span class="badge badge-primary mb-2">Service</span>
              <h3 class="card-title">Custom Software Development</h3>
              <p class="card-text">
                Tailored software systems that automate work, remove friction
                and scale with your operations.
              </p>
              <a
                href="{{ route('services.show', 'custom-software-development') }}"
                class="btn btn-ghost btn-sm mt-4 self-start"
                >View details →</a
              >
            </div>
          </li>

          <!-- Service 3: Mobile App Development -->
          <li class="card">
            <img
              src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Mobile+Apps"
              alt="Mobile app development service — native and cross-platform apps"
              width="600"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body flex flex-col">
              <span class="badge badge-primary mb-2">Service</span>
              <h3 class="card-title">Mobile App Development</h3>
              <p class="card-text">
                Native and cross-platform apps that put your business in your
                customers’ hands, on iOS and Android.
              </p>
              <a
                href="{{ route('services.show', 'mobile-app-development') }}"
                class="btn btn-ghost btn-sm mt-4 self-start"
                >View details →</a
              >
            </div>
          </li>

          <!-- Service 4: CCTV & Security Solutions -->
          <li class="card">
            <img
              src="https://placehold.co/600x400/dbeafe/1e3a8a?text=CCTV+%26+Security"
              alt="CCTV and security solutions service — surveillance and access control"
              width="600"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body flex flex-col">
              <span class="badge badge-primary mb-2">Service</span>
              <h3 class="card-title">CCTV &amp; Security Solutions</h3>
              <p class="card-text">
                Surveillance, access control and monitoring systems designed,
                installed and supported end to end.
              </p>
              <a
                href="{{ route('services.show', 'cctv-security-solutions') }}"
                class="btn btn-ghost btn-sm mt-4 self-start"
                >View details →</a
              >
            </div>
          </li>

          <!-- Service 5: IT Solutions -->
          <li class="card">
            <img
              src="https://placehold.co/600x400/dbeafe/1e3a8a?text=IT+Solutions"
              alt="IT solutions service — infrastructure, support and cloud services"
              width="600"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body flex flex-col">
              <span class="badge badge-primary mb-2">Service</span>
              <h3 class="card-title">IT Solutions</h3>
              <p class="card-text">
                Infrastructure, networking, cloud and ongoing support that keep
                your business running securely.
              </p>
              <a
                href="{{ route('services.show', 'it-solutions') }}"
                class="btn btn-ghost btn-sm mt-4 self-start"
                >View details →</a
              >
            </div>
          </li>
        </ul>
      </section>

      <!-- ===== Why choose us ===== -->
      <section
        class="bg-cloud border-y border-border"
        aria-labelledby="why-title"
      >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
          <div class="text-center max-w-2xl mx-auto">
            <h2 id="why-title" class="text-2xl sm:text-3xl font-bold">
              Why work with us
            </h2>
            <p class="mt-3 text-slate">
              Clear communication, dependable delivery and support after launch.
            </p>
          </div>
          <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">One accountable team</h3>
                <p class="card-text">
                  Design, build and support handled by the same people — no
                  hand-offs, no finger-pointing.
                </p>
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Built to last</h3>
                <p class="card-text">
                  Maintainable code, documented decisions and solutions that
                  still make sense years later.
                </p>
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Support that answers</h3>
                <p class="card-text">
                  Responsive help when you need it, with clear ownership of
                  every issue.
                </p>
              </div>
            </li>
          </ul>
        </div>
      </section>

      <!-- ===== Enquiry CTA (REQ-022) ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="services-cta-title"
      >
        <div
          class="rounded-2xl px-6 py-12 sm:px-12 text-center text-white"
          style="background: linear-gradient(135deg, #9a3412 0%, #c2410c 100%)"
        >
          <h2 id="services-cta-title" class="text-2xl sm:text-3xl font-bold">
            Not sure which service you need?
          </h2>
          <p class="mt-3 text-orange-50">
            Tell us about your goals and we’ll recommend the right approach.
          </p>
          <a
            href="{{ route('contact') }}"
            class="btn btn-lg bg-white text-primary-darker hover:bg-orange-100 mt-6"
            >Enquire about a service</a
          >
        </div>
      </section>
    
</main>
@endsection
