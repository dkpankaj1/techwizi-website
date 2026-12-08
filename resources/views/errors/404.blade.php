@extends('layouts.app')

@section('title', 'Page not found — Wizi')
@section('description', 'The page you were looking for could not be found. Return to the TechWizi home page or browse our services and projects.')
@section('og_title', 'Page not found — Wizi')
@section('og_description', 'The page you were looking for could not be found.')
@section('og_type', 'website')

@section('content')
<main id="main">

      <!-- ===== 404 hero (REQ-070) ===== -->
      <section
        class="text-white"
        style="background: linear-gradient(135deg, #9a3412 0%, #c2410c 100%)"
        aria-labelledby="error-title"
      >
        <div
          class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-20 sm:py-24 text-center"
        >
          <p
            class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wide mb-5"
          >
            Error 404
          </p>
          <h1
            id="error-title"
            class="text-3xl sm:text-4xl lg:text-5xl font-bold"
          >
            Page not found
          </h1>
          <p class="mt-4 max-w-2xl mx-auto text-base sm:text-lg text-orange-50">
            The page you were looking for has moved or never existed. Nothing is
            broken on your side.
          </p>
          <a
            href="{{ route('home') }}"
            class="btn btn-lg bg-white text-primary-darker hover:bg-orange-100 mt-8"
            >Back to home</a
          >
        </div>
      </section>

      <!-- ===== Helpful links ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="helpful-title"
      >
        <div class="text-center max-w-2xl mx-auto">
          <h2 id="helpful-title" class="text-2xl sm:text-3xl font-bold">
            Looking for something?
          </h2>
          <p class="mt-3 text-slate">These pages are a good place to start.</p>
        </div>
        <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          <li class="card">
            <div class="card-body">
              <h3 class="card-title">Services</h3>
              <p class="card-text">
                What we do across web, software, mobile, security and IT.
              </p>
              <a
                href="{{ route('services.index') }}"
                class="btn btn-ghost btn-sm mt-4 self-start"
                >Browse services →</a
              >
            </div>
          </li>
          <li class="card">
            <div class="card-body">
              <h3 class="card-title">Projects</h3>
              <p class="card-text">
                Selected client work, filterable by service category.
              </p>
              <a
                href="{{ route('projects.index') }}"
                class="btn btn-ghost btn-sm mt-4 self-start"
                >See projects →</a
              >
            </div>
          </li>
          <li class="card">
            <div class="card-body">
              <h3 class="card-title">Contact</h3>
              <p class="card-text">
                Talk to us about a new project or an existing one.
              </p>
              <a
                href="{{ route('contact') }}"
                class="btn btn-ghost btn-sm mt-4 self-start"
                >Get in touch →</a
              >
            </div>
          </li>
        </ul>
      </section>
    
</main>
@endsection
