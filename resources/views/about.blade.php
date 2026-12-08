@extends('layouts.app')

@section('title', 'About Us — TechWizi | Web, Software &amp; IT Solutions')
@section('description', 'Learn about TechWizi — our story, mission, values and the team behind our web, software and IT solutions.')
@section('og_title', 'About Us — Wizi')
@section('og_description', 'Learn about TechWizi — our story, mission, values and team.')
@section('og_type', 'website')

@section('content')
<main id="main">

      <!-- ===== Page hero (REQ-011) ===== -->
      <section
        class="text-white"
        style="background: linear-gradient(135deg, #9a3412 0%, #c2410c 100%)"
        aria-labelledby="about-title"
      >
        <div
          class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-20 sm:py-24 text-center"
        >
          <p
            class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wide mb-5"
          >
            About Us
          </p>
          <h1
            id="about-title"
            class="text-3xl sm:text-4xl lg:text-5xl font-bold"
          >
            Technology partners you can trust
          </h1>
          <p class="mt-4 max-w-2xl mx-auto text-base sm:text-lg text-orange-50">
            TechWizi is a team of engineers and problem-solvers helping
            businesses turn ideas into reliable digital products.
          </p>
        </div>
      </section>

      <!-- ===== Our story (REQ-011, REQ-012) ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="history-title"
      >
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
          <div>
            <span class="badge badge-primary mb-3">Our story</span>
            <h2 id="history-title" class="text-2xl sm:text-3xl font-bold">
              Built on experience, driven by results
            </h2>
            <p class="mt-4 text-slate">
              Founded to make high-quality technology accessible to growing
              businesses, TechWizi has grown from a small studio into a trusted
              partner across web, software and IT.
            </p>
            <p class="mt-3 text-slate">
              Over the years we have delivered websites, custom platforms and IT
              solutions — always with a focus on craftsmanship and measurable
              outcomes.
            </p>
          </div>
          <img
            src="https://placehold.co/640x480/ffedd5/c2410c?text=Our+Story"
            alt="TechWizi team over the years"
            width="640"
            height="480"
            class="rounded-lg"
            loading="lazy"
          />
        </div>
      </section>

      <!-- ===== Mission & vision (REQ-013) ===== -->
      <section
        class="bg-cloud border-y border-border"
        aria-labelledby="mv-title"
      >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
          <div class="text-center max-w-2xl mx-auto">
            <h2 id="mv-title" class="text-2xl sm:text-3xl font-bold">
              Mission &amp; vision
            </h2>
            <p class="mt-3 text-slate">What drives us every day.</p>
          </div>
          <div class="mt-10 grid gap-6 md:grid-cols-2">
            <div class="card">
              <div class="card-body">
                <h3 class="card-title">Our mission</h3>
                <p class="card-text">
                  To help businesses grow by delivering dependable,
                  well-engineered technology that solves real problems.
                </p>
              </div>
            </div>
            <div class="card">
              <div class="card-body">
                <h3 class="card-title">Our vision</h3>
                <p class="card-text">
                  To be the long-term technology partner of choice for ambitious
                  businesses seeking lasting digital impact.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ===== Core values (REQ-014) ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="values-title"
      >
        <div class="text-center max-w-2xl mx-auto">
          <h2 id="values-title" class="text-2xl sm:text-3xl font-bold">
            Our core values
          </h2>
          <p class="mt-3 text-slate">The principles behind every project.</p>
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
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
              </div>
              <h3 class="card-title">Integrity</h3>
              <p class="card-text">
                We are honest, transparent and accountable in everything we do.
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
                  <polygon
                    points="12 2 15 9 22 9.3 16.5 14 18.5 21 12 17 5.5 21 7.5 14 2 9.3 9 9"
                  ></polygon>
                </svg>
              </div>
              <h3 class="card-title">Quality</h3>
              <p class="card-text">
                We sweat the details to deliver reliable, well-built solutions.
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
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="9" cy="7" r="4"></circle>
                  <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                  <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
              </div>
              <h3 class="card-title">Partnership</h3>
              <p class="card-text">
                We work as an extension of your team, invested in your success.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- ===== Achievements (REQ-015) ===== -->
      <section
        class="bg-cloud border-y border-border"
        aria-labelledby="ach-title"
      >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
          <h2 id="ach-title" class="text-2xl sm:text-3xl font-bold text-center">
            Our achievements
          </h2>
          <dl class="mt-10 grid grid-cols-2 gap-6 lg:grid-cols-4 text-center">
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
                  <span data-count="98">0</span>%
                </dd>
                <dt class="mt-2 text-sm text-slate">Client satisfaction</dt>
              </div>
            </div>
          </dl>
        </div>
      </section>

      <!-- ===== Team (REQ-016, REQ-017) ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="team-title"
      >
        <div class="text-center max-w-2xl mx-auto">
          <h2 id="team-title" class="text-2xl sm:text-3xl font-bold">
            Our team
          </h2>
          <p class="mt-3 text-slate">
            Experienced people dedicated to your success.
          </p>
        </div>
        <div class="mt-10 grid gap-6 grid-cols-2 lg:grid-cols-4">
          <div class="card">
            <img
              src="https://placehold.co/400x400/ffedd5/c2410c?text=Team+Member"
              alt="Portrait of TechWizi team member"
              width="400"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body">
              <h3 class="card-title">A. Rahman</h3>
              <p class="card-text">Lead Engineer</p>
            </div>
          </div>
          <div class="card">
            <img
              src="https://placehold.co/400x400/ffedd5/c2410c?text=Team+Member"
              alt="Portrait of TechWizi team member"
              width="400"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body">
              <h3 class="card-title">S. Ali</h3>
              <p class="card-text">Project Manager</p>
            </div>
          </div>
          <div class="card">
            <img
              src="https://placehold.co/400x400/ffedd5/c2410c?text=Team+Member"
              alt="Portrait of TechWizi team member"
              width="400"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body">
              <h3 class="card-title">M. Chen</h3>
              <p class="card-text">Solutions Architect</p>
            </div>
          </div>
          <div class="card">
            <img
              src="https://placehold.co/400x400/ffedd5/c2410c?text=Team+Member"
              alt="Portrait of TechWizi team member"
              width="400"
              height="400"
              class="card-media"
              loading="lazy"
            />
            <div class="card-body">
              <h3 class="card-title">N. Gomez</h3>
              <p class="card-text">Support Lead</p>
            </div>
          </div>
        </div>
      </section>

      <!-- ===== CTA ===== -->
      <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pb-16">
        <div
          class="rounded-2xl px-6 py-12 sm:px-12 text-center text-white"
          style="background: linear-gradient(135deg, #9a3412 0%, #c2410c 100%)"
        >
          <h2 class="text-2xl sm:text-3xl font-bold">Let’s work together</h2>
          <p class="mt-3 text-orange-50">
            Ready to start your next project? We’d love to hear from you.
          </p>
          <a
            href="{{ route('contact') }}"
            class="btn btn-lg bg-white text-primary-darker hover:bg-orange-100 mt-6"
            >Request a service</a
          >
        </div>
      </section>
    
</main>
@endsection
