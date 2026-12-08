@extends('layouts.app')

@section('title', 'Web Development — TechWizi Services')
@section('description', 'Responsive, fast-loading websites and web applications built by TechWizi with modern standards, clean code and SEO-ready structure.')
@section('og_title', 'Web Development — Wizi')
@section('og_description', 'Responsive, fast-loading websites and web applications built with modern standards.')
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
              <li><span aria-current="page">Web Development</span></li>
            </ol>
          </nav>
          <h1
            id="service-title"
            class="text-3xl sm:text-4xl lg:text-5xl font-bold"
          >
            Web Development
          </h1>
          <p class="mt-4 max-w-2xl text-base sm:text-lg text-orange-50">
            Fast, responsive websites and web applications built with modern
            standards, clean code and search-friendly structure.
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
            src="https://placehold.co/800x600/dbeafe/1e3a8a?text=Web+Development"
            alt="Developer working on a responsive website layout"
            width="800"
            height="600"
            class="rounded-lg w-full h-auto"
            loading="lazy"
          />
          <div>
            <span class="badge badge-primary mb-3">Overview</span>
            <h2 id="overview-title" class="text-2xl sm:text-3xl font-bold">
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
      <section
        class="bg-cloud border-y border-border"
        aria-labelledby="features-title"
      >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
          <div class="text-center max-w-2xl mx-auto">
            <h2 id="features-title" class="text-2xl sm:text-3xl font-bold">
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
                  >Reach customers on any device with a consistent, quick
                  experience.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Rank for the services you sell with clean, structured
                  content.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Convert more visitors through fast pages and clear calls to
                  action.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Keep costs down by updating content yourself.</span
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
              >Enquire about web development</a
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
            <p class="mt-3 text-slate">Often paired with web development.</p>
          </div>
          <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Custom Software Development</h3>
                <p class="card-text">
                  Tailored systems that plug into your website and operations.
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
                <h3 class="card-title">Mobile App Development</h3>
                <p class="card-text">
                  Extend your web platform to iOS and Android users.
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
                  Hosting, cloud and support that keeps your site online.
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
