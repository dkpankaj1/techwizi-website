@extends('layouts.app')

@section('title', 'Custom Software Development — TechWizi Services')
@section('description', 'Custom business software from TechWizi — admin panels, internal tools, portals and integrations built around how your team actually works.')
@section('og_title', 'Custom Software Development — Wizi')
@section('og_description', 'Custom business software built around how your team actually works.')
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
                <span aria-current="page">Custom Software Development</span>
              </li>
            </ol>
          </nav>
          <h1
            id="service-title"
            class="text-3xl sm:text-4xl lg:text-5xl font-bold"
          >
            Custom Software Development
          </h1>
          <p class="mt-4 max-w-2xl text-base sm:text-lg text-orange-50">
            Tailored software systems that automate work, remove friction and
            scale with your operations.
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
            src="https://placehold.co/800x600/dbeafe/1e3a8a?text=Custom+Software"
            alt="Team reviewing a custom software dashboard on screen"
            width="800"
            height="600"
            class="rounded-lg w-full h-auto"
            loading="lazy"
          />
          <div>
            <span class="badge badge-primary mb-3">Overview</span>
            <h2 id="overview-title" class="text-2xl sm:text-3xl font-bold">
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
                  >Replace manual spreadsheets with reliable automation.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Cut admin time and reduce costly human error.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Work with software that matches your process, not a generic
                  template.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Add modules as your business grows instead of replacing the
                  system.</span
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
              >Enquire about custom software</a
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
            <p class="mt-3 text-slate">Often paired with custom software.</p>
          </div>
          <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Web Development</h3>
                <p class="card-text">
                  The customer-facing front end for your internal systems.
                </p>
                <a
                  href="{{ route('services.show', 'web-development') }}"
                  class="btn btn-ghost btn-sm mt-4 self-start"
                  >View details →</a
                >
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Mobile App Development</h3>
                <p class="card-text">
                  Put the same workflows in the hands of field teams.
                </p>
                <a
                  href="{{ route('services.show', 'mobile-app-development') }}"
                  class="btn btn-ghost btn-sm mt-4 self-start"
                  >View details →</a
                >
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">IT Solutions</h3>
                <p class="card-text">
                  Servers, networks and backups your software runs on.
                </p>
                <a
                  href="{{ route('services.show', 'it-solutions') }}"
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
