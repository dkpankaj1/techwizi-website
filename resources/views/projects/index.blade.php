@extends('layouts.app')

@section('title', 'Projects — TechWizi | Web, Software &amp; IT Solutions')
@section('description', 'Explore TechWizi projects — web platforms, custom software, mobile apps, security systems and IT infrastructure delivered for growing businesses.')
@section('og_title', 'Projects — Wizi')
@section('og_description', 'Web platforms, custom software, mobile apps, security systems and IT infrastructure.')
@section('og_type', 'website')

@section('content')
<main id="main">

      <!-- ===== Page hero ===== -->
      <section
        class="text-white"
        style="background: linear-gradient(135deg, #9a3412 0%, #c2410c 100%)"
        aria-labelledby="projects-hero-title"
      >
        <div
          class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-20 sm:py-24 text-center"
        >
          <p
            class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wide mb-5"
          >
            Our Projects
          </p>
          <h1
            id="projects-hero-title"
            class="text-3xl sm:text-4xl lg:text-5xl font-bold"
          >
            Work we’ve delivered
          </h1>
          <p class="mt-4 max-w-2xl mx-auto text-base sm:text-lg text-orange-50">
            A selection of platforms, systems and installations built for
            clients across web, software, mobile, security and IT.
          </p>
        </div>
      </section>

      <!-- ===== Projects listing + category filter (REQ-031…036) ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="projects-list-title"
      >
        <div class="text-center max-w-2xl mx-auto">
          <h2 id="projects-list-title" class="text-2xl sm:text-3xl font-bold">
            Recent projects
          </h2>
          <p class="mt-3 text-slate">
            Filter by service category to see related work.
          </p>
        </div>

        <div class="mt-8 flex justify-center">
          <div
            class="flex flex-wrap justify-center gap-2"
            role="group"
            aria-label="Filter projects by category"
            data-filter-group
          >
            <button
              type="button"
              class="filter-btn"
              data-filter="all"
              aria-pressed="true"
            >
              All
            </button>
            <button
              type="button"
              class="filter-btn"
              data-filter="web-development"
              aria-pressed="false"
            >
              Web Development
            </button>
            <button
              type="button"
              class="filter-btn"
              data-filter="custom-software-development"
              aria-pressed="false"
            >
              Custom Software
            </button>
            <button
              type="button"
              class="filter-btn"
              data-filter="mobile-app-development"
              aria-pressed="false"
            >
              Mobile Apps
            </button>
            <button
              type="button"
              class="filter-btn"
              data-filter="cctv-security-solutions"
              aria-pressed="false"
            >
              CCTV &amp; Security
            </button>
            <button
              type="button"
              class="filter-btn"
              data-filter="it-solutions"
              aria-pressed="false"
            >
              IT Solutions
            </button>
          </div>
        </div>

        <p
          class="mt-4 text-center text-sm text-muted"
          role="status"
          aria-live="polite"
          data-filter-status
        >
          5 projects shown
        </p>

        <ul
          class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3"
          data-project-list
        >
          <!-- Project 1: Fintech Analytics Platform (Web Development) -->
          <li class="card" data-category="web-development">
            <img
              src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Fintech+Platform"
              alt="Fintech analytics platform dashboard"
              width="600"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body flex flex-col">
              <span class="badge badge-primary mb-2">Web Development</span>
              <h3 class="card-title">Fintech Analytics Platform</h3>
              <p class="card-text">
                A real-time analytics dashboard for a financial services client.
              </p>
              <a
                href="{{ route('projects.show', 'project-one') }}"
                class="btn btn-ghost btn-sm mt-4 self-start"
                >View details →</a
              >
            </div>
          </li>

          <!-- Project 2: Inventory Management System (Custom Software) -->
          <li class="card" data-category="custom-software-development">
            <img
              src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Inventory+System"
              alt="Inventory management system interface"
              width="600"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body flex flex-col">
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

          <!-- Project 3: Field Service Mobile App (Mobile Apps) -->
          <li class="card" data-category="mobile-app-development">
            <img
              src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Field+Service+App"
              alt="Field service mobile app on a phone"
              width="600"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body flex flex-col">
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

          <!-- Project 4: Retail Security Rollout (CCTV & Security) -->
          <li class="card" data-category="cctv-security-solutions">
            <img
              src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Retail+Security"
              alt="CCTV coverage installed across a retail store"
              width="600"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body flex flex-col">
              <span class="badge badge-primary mb-2"
                >CCTV &amp; Security Solutions</span
              >
              <h3 class="card-title">Retail Security Rollout</h3>
              <p class="card-text">
                Multi-branch surveillance and access control for a retail chain.
              </p>
              <a
                href="{{ route('projects.show', 'project-four') }}"
                class="btn btn-ghost btn-sm mt-4 self-start"
                >View details →</a
              >
            </div>
          </li>

          <!-- Project 5: Office IT Infrastructure Upgrade (IT Solutions) -->
          <li class="card" data-category="it-solutions">
            <img
              src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Office+IT"
              alt="Network and server equipment for an office upgrade"
              width="600"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body flex flex-col">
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

        <!-- Empty state (EC-10) — shown only if a filter matches nothing -->
        <p class="mt-10 text-center text-slate" data-project-empty hidden>
          No projects in this category yet. Try another filter or
          <button
            type="button"
            class="text-primary-darker font-semibold underline"
            data-filter-reset
          >
            show all projects</button
          >.
        </p>
      </section>

      <!-- ===== CTA ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="projects-cta-title"
      >
        <div
          class="rounded-2xl px-6 py-12 sm:px-12 text-center text-white"
          style="background: linear-gradient(135deg, #9a3412 0%, #c2410c 100%)"
        >
          <h2 id="projects-cta-title" class="text-2xl sm:text-3xl font-bold">
            Have a project in mind?
          </h2>
          <p class="mt-3 text-orange-50">
            Tell us what you’re building and we’ll show you how we can help.
          </p>
          <a
            href="{{ route('contact') }}"
            class="btn btn-lg bg-white text-primary-darker hover:bg-orange-100 mt-6"
            >Start a conversation</a
          >
        </div>
      </section>
    
</main>
@endsection
