@extends('layouts.app')

@section('title', 'Field Service Mobile App — TechWizi Projects')
@section('description', 'Case study: a field service mobile app built by TechWizi for a facilities contractor — job dispatch, photo evidence and offline-first scheduling.')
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
                <a href="{{ route('projects.index') }}" class="hover:underline">Projects</a>
              </li>
              <li aria-hidden="true">/</li>
              <li><span aria-current="page">Field Service Mobile App</span></li>
            </ol>
          </nav>
          <h1
            id="service-title"
            class="text-3xl sm:text-4xl lg:text-5xl font-bold"
          >
            Field Service Mobile App
          </h1>
          <p class="mt-4 max-w-2xl text-base sm:text-lg text-orange-50">
            A mobile app that gives field engineers their jobs, site details and
            paperwork in one place — even without signal.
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
            src="https://placehold.co/800x600/dbeafe/1e3a8a?text=Field+Service+App"
            alt="Field service app showing today’s job list on a phone"
            width="800"
            height="600"
            class="rounded-lg w-full h-auto"
            loading="lazy"
          />
          <div>
            <span class="badge badge-primary mb-3">Mobile App Development</span>
            <h2 id="overview-title" class="text-2xl sm:text-3xl font-bold">
              Jobs, evidence and updates without the paperwork
            </h2>
            <p class="mt-4 text-slate">
              Urbanline Facilities coordinated engineers by phone and WhatsApp.
              Job details got lost, photos ended up scattered across inboxes and
              the office had no live picture of progress.
            </p>
            <p class="mt-3 text-slate">
              We built a mobile app that assigns jobs, captures photo evidence
              and site notes, and syncs back to the office as soon as the
              engineer has signal again.
            </p>
            <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
              <div>
                <dt class="text-muted">Category</dt>
                <dd class="font-semibold text-ink">Mobile App Development</dd>
              </div>
              <div>
                <dt class="text-muted">Client</dt>
                <dd class="font-semibold text-ink">Urbanline Facilities</dd>
              </div>
              <div>
                <dt class="text-muted">Completed</dt>
                <dd class="font-semibold text-ink">November 2025</dd>
              </div>
            </dl>
          </div>
        </div>
      </section>

      <!-- ===== Gallery (REQ-039) ===== -->
      <section
        class="bg-cloud border-y border-border"
        aria-labelledby="gallery-title"
      >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
          <div class="text-center max-w-2xl mx-auto">
            <h2 id="gallery-title" class="text-2xl sm:text-3xl font-bold">
              Project gallery
            </h2>
            <p class="mt-3 text-slate">Screens from the delivered platform.</p>
          </div>
          <div class="gallery mt-10">
            <img
              src="https://placehold.co/800x600/ffedd5/c2410c?text=Job+List"
              alt="Today’s assigned jobs listed in the mobile app"
              width="800"
              height="600"
              loading="lazy"
            />
            <img
              src="https://placehold.co/800x600/ffedd5/c2410c?text=Site+Notes"
              alt="Job detail screen with photo evidence capture"
              width="800"
              height="600"
              loading="lazy"
            />
            <img
              src="https://placehold.co/800x600/ffedd5/c2410c?text=Live+Dispatch"
              alt="Office dispatch view showing live engineer status"
              width="800"
              height="600"
              loading="lazy"
            />
          </div>
        </div>
      </section>

      <!-- ===== What we delivered ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="delivered-title"
      >
        <div class="grid gap-10 lg:grid-cols-2 lg:items-start">
          <div>
            <span class="badge badge-primary mb-3">Scope</span>
            <h2 id="delivered-title" class="text-2xl sm:text-3xl font-bold">
              What we delivered
            </h2>
            <ul class="mt-6 space-y-4">
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Job dispatch with site details and access notes.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Photo capture and signatures stored against each job.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Offline mode that syncs automatically once back online.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Live status board for the office team.</span
                >
              </li>
            </ul>
          </div>
          <div class="rounded-2xl bg-cloud border border-border p-8">
            <h3 class="card-title">Need something similar?</h3>
            <p class="card-text mt-2">
              Tell us how your team works in the field and we’ll shape the app
              around it.
            </p>
            <a href="{{ route('contact') }}" class="btn btn-primary mt-6"
              >Discuss a mobile app</a
            >
          </div>
        </div>
      </section>

      <!-- ===== Related projects (REQ-044) ===== -->
      <section
        class="bg-cloud border-y border-border"
        aria-labelledby="related-title"
      >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
          <div class="text-center max-w-2xl mx-auto">
            <h2 id="related-title" class="text-2xl sm:text-3xl font-bold">
              Related projects
            </h2>
            <p class="mt-3 text-slate">
              More work from our mobile and web teams.
            </p>
          </div>
          <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <li class="card">
              <div class="card-body">
                <span class="badge badge-primary mb-2">Web Development</span>
                <h3 class="card-title">Fintech Analytics Platform</h3>
                <p class="card-text">
                  A real-time analytics dashboard for a financial services
                  client.
                </p>
                <a
                  href="{{ route('projects.show', 'project-one') }}"
                  class="btn btn-ghost btn-sm mt-4 self-start"
                  >View details →</a
                >
              </div>
            </li>
            <li class="card">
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
                  class="btn btn-ghost btn-sm mt-4 self-start"
                  >View details →</a
                >
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <span class="badge badge-primary mb-2">IT Solutions</span>
                <h3 class="card-title">Office IT Infrastructure Upgrade</h3>
                <p class="card-text">
                  Network, cloud and backup modernisation for a 60-seat office.
                </p>
                <a
                  href="{{ route('projects.show', 'project-five') }}"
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
