@extends('layouts.app')

@section('title', 'Inventory Management System — TechWizi Projects')
@section('description', 'Case study: a custom inventory management system built by TechWizi for a growing retailer — live stock levels, purchase orders and supplier records.')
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
              <li>
                <span aria-current="page">Inventory Management System</span>
              </li>
            </ol>
          </nav>
          <h1
            id="service-title"
            class="text-3xl sm:text-4xl lg:text-5xl font-bold"
          >
            Inventory Management System
          </h1>
          <p class="mt-4 max-w-2xl text-base sm:text-lg text-orange-50">
            A custom stock, order and supplier system that replaced spreadsheets
            for a fast-growing retailer.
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
            src="https://placehold.co/800x600/dbeafe/1e3a8a?text=Inventory+System"
            alt="Inventory management system showing stock levels by product"
            width="800"
            height="600"
            class="rounded-lg w-full h-auto"
            loading="lazy"
          />
          <div>
            <span class="badge badge-primary mb-3"
              >Custom Software Development</span
            >
            <h2 id="overview-title" class="text-2xl sm:text-3xl font-bold">
              Stock you can trust, in one place
            </h2>
            <p class="mt-4 text-slate">
              Northline Retail had outgrown its spreadsheet-based stock
              tracking. Stock counts drifted from reality, reordering was
              guesswork and each branch kept its own version of the truth.
            </p>
            <p class="mt-3 text-slate">
              We built a custom system that tracks stock movements across
              branches, raises purchase orders before items run out and gives
              managers a single live view of what is where.
            </p>
            <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
              <div>
                <dt class="text-muted">Category</dt>
                <dd class="font-semibold text-ink">
                  Custom Software Development
                </dd>
              </div>
              <div>
                <dt class="text-muted">Client</dt>
                <dd class="font-semibold text-ink">Northline Retail</dd>
              </div>
              <div>
                <dt class="text-muted">Completed</dt>
                <dd class="font-semibold text-ink">August 2025</dd>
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
              src="https://placehold.co/800x600/ffedd5/c2410c?text=Stock+Levels"
              alt="Stock levels by product and branch"
              width="800"
              height="600"
              loading="lazy"
            />
            <img
              src="https://placehold.co/800x600/ffedd5/c2410c?text=Purchase+Orders"
              alt="Purchase order screen with suggested reorder quantities"
              width="800"
              height="600"
              loading="lazy"
            />
            <img
              src="https://placehold.co/800x600/ffedd5/c2410c?text=Supplier+Records"
              alt="Supplier records and delivery history"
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
                  >Live stock levels per product and branch.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Purchase order workflow with low-stock alerts.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Supplier and delivery records in one searchable place.</span
                >
              </li>
              <li class="flex gap-3">
                <span class="text-primary-darker font-bold" aria-hidden="true"
                  >✓</span
                >
                <span class="text-slate"
                  >Role-based access plus CSV exports for accounting.</span
                >
              </li>
            </ul>
          </div>
          <div class="rounded-2xl bg-cloud border border-border p-8">
            <h3 class="card-title">Need something similar?</h3>
            <p class="card-text mt-2">
              Tell us about the process you want to automate and we’ll map it
              out.
            </p>
            <a href="{{ route('contact') }}" class="btn btn-primary mt-6"
              >Discuss a software project</a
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
              More work from our software and web teams.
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
                  >Mobile App Development</span
                >
                <h3 class="card-title">Field Service Mobile App</h3>
                <p class="card-text">
                  A mobile app that coordinates field teams in real time.
                </p>
                <a
                  href="{{ route('projects.show', 'project-three') }}"
                  class="btn btn-ghost btn-sm mt-4 self-start"
                  >View details →</a
                >
              </div>
            </li>
            <li class="card">
              <div class="card-body">
                <span class="badge badge-primary mb-2"
                  >CCTV &amp; Security Solutions</span
                >
                <h3 class="card-title">Retail Security Rollout</h3>
                <p class="card-text">
                  Multi-branch surveillance and access control for a retail
                  chain.
                </p>
                <a
                  href="{{ route('projects.show', 'project-four') }}"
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
