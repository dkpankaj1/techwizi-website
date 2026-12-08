@extends('layouts.app')

@section('title', 'CCTV &amp; Security Solutions — TechWizi Services')
@section('description', 'CCTV and security systems designed, installed and supported by TechWizi — surveillance, access control, remote viewing and maintenance.')
@section('og_title', 'CCTV &amp; Security Solutions — Wizi')
@section('og_description', 'Surveillance, access control and monitoring systems installed and supported.')
@section('og_type', 'website')

@section('content')
<main id="main">

      <!-- ===== Detail hero (REQ-023, REQ-024) ===== -->
      <section
        class="text-white"
        style="background: linear-gradient(135deg, #9a3412 0%, #c2410c 100%)"
        aria-labelledby="service-title"
      >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
          <nav aria-label="Breadcrumb" class="text-sm text-orange-100 mb-5">
            <ol class="flex flex-wrap items-center gap-2">
              <li><a href="{{ route('home') }}" class="hover:underline">Home</a></li>
              <li aria-hidden="true">/</li>
              <li>
                <a href="{{ route('services.index') }}" class="hover:underline">Services</a>
              </li>
              <li aria-hidden="true">/</li>
              <li>
                <span aria-current="page">CCTV &amp; Security Solutions</span>
              </li>
            </ol>
          </nav>
          <h1
            id="service-title"
            class="text-3xl sm:text-4xl lg:text-5xl font-bold"
          >
            CCTV &amp; Security Solutions
          </h1>
          <p class="mt-4 max-w-2xl text-base sm:text-lg text-orange-50">
            Surveillance, access control and monitoring systems designed,
            installed and supported end to end.
          </p>
        </div>
      </section>

      <!-- ===== Featured image + description (REQ-024, REQ-025) ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="overview-title"
      >
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
          <img
            src="https://placehold.co/800x600/dbeafe/1e3a8a?text=CCTV+%26+Security"
            alt="Security cameras monitoring a commercial building entrance"
            width="800"
            height="600"
            class="rounded-lg w-full h-auto"
            loading="lazy"
          />
          <div>
            <span class="badge badge-primary mb-3">Overview</span>
            <h2 id="overview-title" class="text-2xl sm:text-3xl font-bold">
              Security you can see, and rely on
            </h2>
            <p class="mt-4 text-slate">
              We design and install CCTV and security systems for offices,
              retail, warehouses and residential premises — from a single camera
              to multi-site coverage.
            </p>
            <p class="mt-3 text-slate">
              Every install considers coverage, lighting, storage and remote
              viewing, so the footage you get is actually useful when you need
              it.
            </p>
          </div>
        </div>
      </section>

      <!-- ===== Features (REQ-026) ===== -->
      <section
        class="bg-cloud border-y border-border"
        aria-labelledby="features-title"
      >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
          <div class="text-center max-w-2xl mx-auto">
            <h2 id="features-title" class="text-2xl sm:text-3xl font-bold">
              What’s included
            </h2>
            <p class="mt-3 text-slate">
              Everything a security install typically includes.
            </p>
          </div>
          <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Site survey &amp; design</h3>
                <p class="card-text">
                  Camera positions planned around blind spots, lighting and
                  entry points.
                </p>
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">HD &amp; 4K cameras</h3>
                <p class="card-text">
                  Clear footage that holds up as evidence when it matters.
                </p>
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Remote viewing</h3>
                <p class="card-text">
                  Check any camera from your phone, wherever you are.
                </p>
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Access control</h3>
                <p class="card-text">
                  Cards, fobs and keypads that limit access to sensitive areas.
                </p>
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Storage &amp; retention</h3>
                <p class="card-text">
                  Recording capacity sized to how long you need to keep footage.
                </p>
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Maintenance plans</h3>
                <p class="card-text">
                  Scheduled checks and fast fixes to keep systems working.
                </p>
              </div>
            </li>
          </ul>
        </div>
      </section>

      <!-- ===== Benefits (REQ-027) ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="benefits-title"
      >
        <div class="grid gap-10 lg:grid-cols-2 lg:items-start">
          <div>
            <span class="badge badge-primary mb-3">Benefits</span>
            <h2 id="benefits-title" class="text-2xl sm:text-3xl font-bold">
              Why it pays off
            </h2>
            <ul class="mt-6 space-y-4">
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Deter incidents with visible, well-placed coverage.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Access live and recorded footage from anywhere.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Control who enters which areas and when.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Routine maintenance keeps the system reliable long
                  term.</span
                >
              </li>
            </ul>
          </div>
          <div class="rounded-2xl bg-cloud border border-border p-8">
            <h3 class="card-title">Ready to start?</h3>
            <p class="card-text mt-2">
              Tell us about your website goals and we’ll come back with a clear
              plan, timeline and quote.
            </p>
            <a href="{{ route('contact') }}" class="btn btn-primary mt-6"
              >Enquire about security solutions</a
            >
          </div>
        </div>
      </section>

      <!-- ===== Related services (REQ-028) ===== -->
      <section
        class="bg-cloud border-y border-border"
        aria-labelledby="related-title"
      >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
          <div class="text-center max-w-2xl mx-auto">
            <h2 id="related-title" class="text-2xl sm:text-3xl font-bold">
              Related services
            </h2>
            <p class="mt-3 text-slate">Often paired with security installs.</p>
          </div>
          <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">IT Solutions</h3>
                <p class="card-text">
                  Networking and infrastructure your cameras and access control
                  depend on.
                </p>
                <a
                  href="{{ route('services.show', 'it-solutions') }}"
                  class="btn btn-ghost btn-sm mt-4 self-start"
                  >View details →</a
                >
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Custom Software Development</h3>
                <p class="card-text">
                  Visitor logs, incident reporting and integrations with your
                  systems.
                </p>
                <a
                  href="{{ route('services.show', 'custom-software-development') }}"
                  class="btn btn-ghost btn-sm mt-4 self-start"
                  >View details →</a
                >
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Web Development</h3>
                <p class="card-text">
                  A website that communicates your security services clearly.
                </p>
                <a
                  href="{{ route('services.show', 'web-development') }}"
                  class="btn btn-ghost btn-sm mt-4 self-start"
                  >View details →</a
                >
              </div>
            </li>
          </ul>
        </div>
      </section>
    
</main>
@endsection
