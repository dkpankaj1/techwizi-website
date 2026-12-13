@extends('layouts.app')

@section('title', 'Contact — TechWizi | Web, Software &amp; IT Solutions')
@section('description',
    'Contact TechWizi — phone, email, address and directions, plus an enquiry form for web,
    software, mobile, security and IT projects.')
@section('og_title', 'Contact — Wizi')
@section('og_description', 'Get in touch with TechWizi — phone, email, directions and enquiry form.')
@section('og_type', 'website')

@section('content')
    <main id="main" data-animate="auto">

        <!-- ===== Page hero ===== -->
        <section class="relative overflow-hidden bg-ink text-white" aria-labelledby="contact-title">
            <div class="hero-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-primary/25 blur-3xl"
                aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-primary-darker/40 blur-3xl"
                aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-10 text-center sm:px-6 sm:py-12 lg:px-8">
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-orange-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    Contact
                </p>
                <h1 id="contact-title"
                    class="mx-auto mt-4 max-w-4xl text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl lg:text-5xl">
                    Let’s talk about <span class="text-primary">your project</span>
                </h1>
                <p class="mx-auto mt-4 max-w-2xl text-base text-orange-100/80 sm:text-lg">
                    Call, email or send an enquiry — we usually reply within one working
                    day.
                </p>
                <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="#enquiry" class="btn btn-lg bg-primary text-ink hover:bg-primary-dark">Send an enquiry →</a>
                    <a href="#" class="btn btn-lg border border-white/25 bg-white/5 text-white hover:bg-white/10"
                        data-site-href="phone">Call <span data-site="phone"></span></a>
                </div>
            </div>
        </section>

        <!-- ===== Contact details + enquiry form (REQ-058…062, REQ-050…057) ===== -->
        <section class="border-y border-border bg-cloud" aria-labelledby="contact-details-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-5 lg:gap-12">
                    <!-- Details column -->
                    <div class="lg:col-span-2">
                        <p class="section-eyebrow">Get in touch</p>
                        <h2 id="contact-details-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                            Contact details
                        </h2>
                        <p class="mt-4 text-base text-slate sm:text-lg">
                            Prefer a direct line? Use the details below, or send us the
                            enquiry form.
                        </p>

                        <address class="mt-8 not-italic space-y-4 text-slate">
                            <div class="flex gap-4 rounded-2xl border border-border bg-surface p-4 shadow-sm">
                                <span
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                                    aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 10c0 7-9 12-9 12S3 17 3 10a9 9 0 1 1 18 0z"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                </span>
                                <span>
                                    <span
                                        class="block text-xs font-semibold uppercase tracking-widest text-muted">Address</span>
                                    <span class="mt-1 block">
                                        <span data-site="address-line1"></span><br />
                                        <span data-site="address-line2"></span>
                                    </span>
                                </span>
                            </div>

                            <div class="flex gap-4 rounded-2xl border border-border bg-surface p-4 shadow-sm">
                                <span
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                                    aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.62 2.63a2 2 0 0 1-.45 2.11L8 9.72a16 16 0 0 0 6 6l1.26-1.26a2 2 0 0 1 2.11-.45c.85.29 1.73.5 2.63.62A2 2 0 0 1 22 16.92z">
                                        </path>
                                    </svg>
                                </span>
                                <span>
                                    <span
                                        class="block text-xs font-semibold uppercase tracking-widest text-muted">Phone</span>
                                    <a href="#"
                                        class="mt-1 block break-words font-semibold text-primary-darker underline hover:text-primary-dark"
                                        data-site="phone"></a>
                                </span>
                            </div>

                            <div class="flex gap-4 rounded-2xl border border-border bg-surface p-4 shadow-sm">
                                <span
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                                    aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                        <polyline points="22,6 12,13 2,6"></polyline>
                                    </svg>
                                </span>
                                <span>
                                    <span
                                        class="block text-xs font-semibold uppercase tracking-widest text-muted">Email</span>
                                    <a href="#"
                                        class="mt-1 block break-words font-semibold text-primary-darker underline hover:text-primary-dark"
                                        data-site="email"></a>
                                </span>
                            </div>

                            <div class="flex gap-4 rounded-2xl border border-border bg-surface p-4 shadow-sm">
                                <span
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                                    aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <polyline points="12 7 12 12 16 14"></polyline>
                                    </svg>
                                </span>
                                <span>
                                    <span class="block text-xs font-semibold uppercase tracking-widest text-muted">Opening
                                        hours</span>
                                    <span class="mt-1 block" data-site="hours"></span>
                                </span>
                            </div>
                        </address>

                        <a href="#" class="btn btn-secondary mt-6" data-site="maps" target="_blank"
                            rel="noopener noreferrer">Get directions
                            <span class="sr-only">(opens Google Maps in a new tab)</span></a>

                        <div class="mt-8 rounded-2xl border border-border bg-surface p-4 shadow-sm">
                            <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-ink">
                                Follow us
                            </h3>
                            <ul class="mt-3 flex gap-3">
                                <li>
                                    <a class="footer-social bg-ink text-white" data-site-social="facebook"
                                        aria-label="TechWizi on Facebook" target="_blank" rel="noopener noreferrer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path
                                                d="M13.5 22v-8h2.7l.4-3.1h-3.1V8.9c0-.9.3-1.5 1.6-1.5h1.7V4.6c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.1H8v3.1h3.1V22h2.4z" />
                                        </svg>
                                    </a>
                                </li>
                                <li>
                                    <a class="footer-social bg-ink text-white" data-site-social="instagram"
                                        aria-label="TechWizi on Instagram" target="_blank" rel="noopener noreferrer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path
                                                d="M12 8.4A3.6 3.6 0 1 0 15.6 12 3.6 3.6 0 0 0 12 8.4zm0 5.9A2.3 2.3 0 1 1 14.3 12 2.3 2.3 0 0 1 12 14.3zm5.7-6a.9.9 0 1 1-.9-.9.9.9 0 0 1 .9.9z" />
                                        </svg>
                                    </a>
                                </li>
                                <li>
                                    <a class="footer-social bg-ink text-white" data-site-social="linkedin"
                                        aria-label="TechWizi on LinkedIn" target="_blank" rel="noopener noreferrer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path
                                                d="M6.9 8.5H3.6V21h3.3V8.5zM5.3 3.4a1.9 1.9 0 1 0 0 3.8 1.9 1.9 0 0 0 0-3.8zM20.4 21v-6.9c0-3.6-1.9-5.3-4.5-5.3a3.9 3.9 0 0 0-3.5 1.9V8.5H9.1V21h3.3v-6.6c0-1.7.9-2.6 2.2-2.6s2 .9 2 2.6V21h3.8z" />
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Enquiry form column -->
                    <div class="lg:col-span-3">
                        <div class="enquiry-card rounded-2xl border border-border bg-surface p-5 shadow-lg sm:p-6">
                            <p class="section-eyebrow">Project enquiry</p>
                            <h2 class="text-2xl font-bold sm:text-3xl">Send an enquiry</h2>
                            <p class="mt-2 text-slate">
                                Fields marked with <span aria-hidden="true">*</span><span class="sr-only">an
                                    asterisk</span> are required.
                            </p>

                            <!-- Static-phase notice (REQ-057) -->
                            <p class="alert alert-info mt-3" data-static-notice>
                                This site is in a static phase: the form validates your entry
                                but does <strong>not</strong> send or store anything.
                            </p>

                            <!-- Error summary (REQ-055) -->
                            <div class="alert alert-error mt-3" role="alert" tabindex="-1" data-form-summary hidden>
                                <p class="font-semibold">
                                    Please fix the following before continuing:
                                </p>
                                <ul class="mt-2 list-disc pl-5 space-y-1" data-form-errors></ul>
                            </div>

                            <!-- Success feedback (REQ-055, REQ-057) -->
                            <div class="alert alert-success mt-3" role="status" tabindex="-1" data-form-success hidden>
                                <p class="font-semibold">
                                    Thank you — your enquiry is valid.
                                </p>
                                <p class="mt-1">
                                    This is a demo form, so nothing was sent. In the live site
                                    your message would now be on its way to our team.
                                </p>
                            </div>

                            <form class="enquiry-form mt-4 scroll-mt-24 space-y-3" id="enquiry" novalidate
                                data-enquiry-form>
                                <div class="form-group">
                                    <label class="form-label" for="enquiry-name">Full name <span
                                            aria-hidden="true">*</span></label>
                                    <input class="form-control" id="enquiry-name" name="name" type="text"
                                        autocomplete="name" placeholder="Your full name" required minlength="2"
                                        maxlength="100" aria-describedby="enquiry-name-error" />
                                    <p class="form-error" id="enquiry-name-error" hidden></p>
                                </div>

                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div class="form-group">
                                        <label class="form-label" for="enquiry-email">Email <span
                                                aria-hidden="true">*</span></label>
                                        <input class="form-control" id="enquiry-email" name="email" type="email"
                                            autocomplete="email" placeholder="you@example.com" required maxlength="254"
                                            aria-describedby="enquiry-email-error" />
                                        <p class="form-error" id="enquiry-email-error" hidden></p>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label" for="enquiry-phone">Phone <span
                                                aria-hidden="true">*</span></label>
                                        <input class="form-control" id="enquiry-phone" name="phone" type="tel"
                                            autocomplete="tel" placeholder="e.g. +1 555 010 2030" required
                                            aria-describedby="enquiry-phone-hint enquiry-phone-error" />
                                        <span class="form-hint" id="enquiry-phone-hint">Digits with optional + ( ) - and
                                            spaces.</span>
                                        <p class="form-error" id="enquiry-phone-error" hidden></p>
                                    </div>
                                </div>

                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div class="form-group">
                                        <label class="form-label" for="enquiry-service">Service</label>
                                        <select class="form-control" id="enquiry-service" name="service"
                                            aria-describedby="enquiry-service-error">
                                            <option value="">Select a service (optional)</option>
                                            <option value="web-development">Web Development</option>
                                            <option value="custom-software-development">
                                                Custom Software Development
                                            </option>
                                            <option value="mobile-app-development">
                                                Mobile App Development
                                            </option>
                                            <option value="cctv-security-solutions">
                                                CCTV &amp; Security Solutions
                                            </option>
                                            <option value="it-solutions">IT Solutions</option>
                                            <option value="other">Something else</option>
                                        </select>
                                        <p class="form-error" id="enquiry-service-error" hidden></p>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label" for="enquiry-subject">Subject</label>
                                        <input class="form-control" id="enquiry-subject" name="subject" type="text"
                                            placeholder="How can we help?" maxlength="150"
                                            aria-describedby="enquiry-subject-error" />
                                        <p class="form-error" id="enquiry-subject-error" hidden></p>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="enquiry-message">Message <span
                                            aria-hidden="true">*</span></label>
                                    <textarea class="form-control" id="enquiry-message" name="message" rows="5" required minlength="10"
                                        maxlength="2000" placeholder="Tell us about your project, goals and timeline..."
                                        aria-describedby="enquiry-message-hint enquiry-message-error"></textarea>
                                    <span class="form-hint" id="enquiry-message-hint">10–2000 characters. Please do not
                                        include passwords or
                                        card details.</span>
                                    <p class="form-error" id="enquiry-message-error" hidden></p>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-full sm:w-auto">
                                    Send enquiry
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
