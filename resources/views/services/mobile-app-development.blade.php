@extends('layouts.app')

@section('title', 'Mobile App Development — TechWizi Services')
@section('description', 'Native and cross-platform mobile apps for iOS and Android built by TechWizi — from customer apps to tools for field teams.')
@section('og_title', 'Mobile App Development — Wizi')
@section('og_description', 'Native and cross-platform mobile apps for iOS and Android.')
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
              <li><span aria-current="page">Mobile App Development</span></li>
            </ol>
          </nav>
          <h1
            id="service-title"
            class="text-3xl sm:text-4xl lg:text-5xl font-bold"
          >
            Mobile App Development
          </h1>
          <p class="mt-4 max-w-2xl text-base sm:text-lg text-orange-50">
            Native and cross-platform apps that put your business in your
            customers’ hands, on iOS and Android.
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
            src="https://placehold.co/800x600/dbeafe/1e3a8a?text=Mobile+Apps"
            alt="Mobile app screens shown on a phone mock-up"
            width="800"
            height="600"
            class="rounded-lg w-full h-auto"
            loading="lazy"
          />
          <div>
            <span class="badge badge-primary mb-3">Overview</span>
            <h2 id="overview-title" class="text-2xl sm:text-3xl font-bold">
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
                  >Be present on the phone your customers carry all day.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Release faster with cross-platform builds instead of two
                  codebases.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Deliver a consistent experience across devices and OS
                  versions.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Add features later without rebuilding from scratch.</span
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
              >Enquire about a mobile app</a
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
                <a
                  href="{{ route('services.show', 'web-development') }}"
                  class="btn btn-ghost btn-sm mt-4 self-start"
                  >View details →</a
                >
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Custom Software Development</h3>
                <p class="card-text">
                  The backend systems and dashboards behind the app.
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
                <h3 class="card-title">IT Solutions</h3>
                <p class="card-text">
                  Cloud hosting and monitoring that keeps the app available.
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
