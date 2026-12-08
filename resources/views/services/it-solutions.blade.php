@extends('layouts.app')

@section('title', 'IT Solutions — TechWizi Services')
@section('description', 'IT solutions from TechWizi — networking, cloud and email, backups, device management, monitoring and helpdesk support for growing businesses.')
@section('og_title', 'IT Solutions — Wizi')
@section('og_description', 'Networking, cloud, backups and support for growing businesses.')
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
              <li><span aria-current="page">IT Solutions</span></li>
            </ol>
          </nav>
          <h1
            id="service-title"
            class="text-3xl sm:text-4xl lg:text-5xl font-bold"
          >
            IT Solutions
          </h1>
          <p class="mt-4 max-w-2xl text-base sm:text-lg text-orange-50">
            Infrastructure, networking, cloud and ongoing support that keep your
            business running securely.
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
            src="https://placehold.co/800x600/dbeafe/1e3a8a?text=IT+Solutions"
            alt="Server rack and network equipment in an IT room"
            width="800"
            height="600"
            class="rounded-lg w-full h-auto"
            loading="lazy"
          />
          <div>
            <span class="badge badge-primary mb-3">Overview</span>
            <h2 id="overview-title" class="text-2xl sm:text-3xl font-bold">
              The quiet backbone of your business
            </h2>
            <p class="mt-4 text-slate">
              We handle the IT your team relies on every day — networks,
              servers, cloud services, email, backups and end-user support — so
              internal work doesn’t stall.
            </p>
            <p class="mt-3 text-slate">
              Engagements range from one-off setup projects to ongoing managed
              support with clear response times and a named contact.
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
              Everything a managed IT setup typically includes.
            </p>
          </div>
          <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Network setup</h3>
                <p class="card-text">
                  Reliable wired and Wi-Fi networks with sensible security
                  defaults.
                </p>
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Cloud &amp; email</h3>
                <p class="card-text">
                  Business email, file sharing and cloud services set up and
                  managed properly.
                </p>
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Backups &amp; recovery</h3>
                <p class="card-text">
                  Scheduled backups with tested restore procedures, not just
                  hopeful ones.
                </p>
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Device management</h3>
                <p class="card-text">
                  Setup, updates and replacement planning for your computers and
                  printers.
                </p>
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Monitoring</h3>
                <p class="card-text">
                  Early warning on disk, network and service problems before
                  users notice.
                </p>
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Helpdesk support</h3>
                <p class="card-text">
                  A clear route to help when something breaks, with real
                  response times.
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
                  >Fewer interruptions to daily work and deadlines.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Predictable support with clear response times.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Business data protected by tested backups.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >One contact for every IT issue instead of chasing
                  suppliers.</span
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
              >Enquire about IT support</a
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
            <p class="mt-3 text-slate">Often paired with IT support.</p>
          </div>
          <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">CCTV &amp; Security Solutions</h3>
                <p class="card-text">
                  Cameras and access control running on the network we maintain.
                </p>
                <a
                  href="{{ route('services.show', 'cctv-security-solutions') }}"
                  class="btn btn-ghost btn-sm mt-4 self-start"
                  >View details →</a
                >
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <h3 class="card-title">Custom Software Development</h3>
                <p class="card-text">
                  Internal tools that make the systems you already own more
                  useful.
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
                  Websites and web apps hosted on infrastructure we look after.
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
