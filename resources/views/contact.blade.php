@extends('layouts.app')

@section('title', 'Contact — TechWizi | Web, Software &amp; IT Solutions')
@section('description', 'Contact TechWizi — phone, email, address and directions, plus an enquiry form for web, software, mobile, security and IT projects.')
@section('og_title', 'Contact — Wizi')
@section('og_description', 'Get in touch with TechWizi — phone, email, directions and enquiry form.')
@section('og_type', 'website')

@section('content')
<main id="main">

      <!-- ===== Page hero ===== -->
      <section
        class="text-white"
        style="background: linear-gradient(135deg, #9a3412 0%, #c2410c 100%)"
        aria-labelledby="contact-title"
      >
        <div
          class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-20 sm:py-24 text-center"
        >
          <p
            class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wide mb-5"
          >
            Contact
          </p>
          <h1
            id="contact-title"
            class="text-3xl sm:text-4xl lg:text-5xl font-bold"
          >
            Let’s talk about your project
          </h1>
          <p class="mt-4 max-w-2xl mx-auto text-base sm:text-lg text-orange-50">
            Call, email or send an enquiry — we usually reply within one working
            day.
          </p>
        </div>
      </section>

      <!-- ===== Contact details + enquiry form (REQ-058…062, REQ-050…057) ===== -->
      <section
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16"
        aria-labelledby="contact-details-title"
      >
        <div class="grid gap-10 lg:grid-cols-5">
          <!-- Details column -->
          <div class="lg:col-span-2">
            <h2
              id="contact-details-title"
              class="text-2xl sm:text-3xl font-bold"
            >
              Contact details
            </h2>
            <address class="mt-6 not-italic space-y-4 text-slate">
              <p class="flex gap-3">
                <span class="text-primary-darker" aria-hidden="true">■</span>
                <span>
                  <span class="block font-semibold text-ink">Address</span>
                  <span data-site="address-line1"></span><br />
                  <span data-site="address-line2"></span>
                </span>
              </p>
              <p class="flex gap-3">
                <span class="text-primary-darker" aria-hidden="true">■</span>
                <span>
                  <span class="block font-semibold text-ink">Phone</span>
                  <a
                    href="#"
                    class="font-semibold text-primary-darker underline"
                    data-site="phone"
                  ></a>
                </span>
              </p>
              <p class="flex gap-3">
                <span class="text-primary-darker" aria-hidden="true">■</span>
                <span>
                  <span class="block font-semibold text-ink">Email</span>
                  <a
                    href="#"
                    class="font-semibold text-primary-darker underline"
                    data-site="email"
                  ></a>
                </span>
              </p>
              <p class="flex gap-3">
                <span class="text-primary-darker" aria-hidden="true">■</span>
                <span>
                  <span class="block font-semibold text-ink"
                    >Opening hours</span
                  >
                  <span data-site="hours"></span>
                </span>
              </p>
            </address>

            <a
              href="#"
              class="btn btn-secondary mt-6"
              data-site="maps"
              target="_blank"
              rel="noopener noreferrer"
              >Get directions
              <span class="sr-only">(opens Google Maps in a new tab)</span></a
            >

            <div class="mt-8">
              <h3
                class="font-heading text-sm font-semibold uppercase tracking-wider text-ink"
              >
                Follow us
              </h3>
              <ul class="mt-3 flex gap-3">
                <li>
                  <a
                    class="footer-social bg-ink text-white"
                    data-site-social="facebook"
                    aria-label="TechWizi on Facebook"
                    target="_blank"
                    rel="noopener noreferrer"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="20"
                      height="20"
                      viewBox="0 0 24 24"
                      fill="currentColor"
                      aria-hidden="true"
                    >
                      <path
                        d="M13.5 22v-8h2.7l.4-3.1h-3.1V8.9c0-.9.3-1.5 1.6-1.5h1.7V4.6c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.1H8v3.1h3.1V22h2.4z"
                      />
                    </svg>
                  </a>
                </li>
                <li>
                  <a
                    class="footer-social bg-ink text-white"
                    data-site-social="instagram"
                    aria-label="TechWizi on Instagram"
                    target="_blank"
                    rel="noopener noreferrer"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="20"
                      height="20"
                      viewBox="0 0 24 24"
                      fill="currentColor"
                      aria-hidden="true"
                    >
                      <path
                        d="M12 8.4A3.6 3.6 0 1 0 15.6 12 3.6 3.6 0 0 0 12 8.4zm0 5.9A2.3 2.3 0 1 1 14.3 12 2.3 2.3 0 0 1 12 14.3zm5.7-6a.9.9 0 1 1-.9-.9.9.9 0 0 1 .9.9z"
                      />
                    </svg>
                  </a>
                </li>
                <li>
                  <a
                    class="footer-social bg-ink text-white"
                    data-site-social="linkedin"
                    aria-label="TechWizi on LinkedIn"
                    target="_blank"
                    rel="noopener noreferrer"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="20"
                      height="20"
                      viewBox="0 0 24 24"
                      fill="currentColor"
                      aria-hidden="true"
                    >
                      <path
                        d="M6.9 8.5H3.6V21h3.3V8.5zM5.3 3.4a1.9 1.9 0 1 0 0 3.8 1.9 1.9 0 0 0 0-3.8zM20.4 21v-6.9c0-3.6-1.9-5.3-4.5-5.3a3.9 3.9 0 0 0-3.5 1.9V8.5H9.1V21h3.3v-6.6c0-1.7.9-2.6 2.2-2.6s2 .9 2 2.6V21h3.8z"
                      />
                    </svg>
                  </a>
                </li>
              </ul>
            </div>
          </div>

          <!-- Enquiry form column -->
          <div class="lg:col-span-3">
            <div class="card">
              <div class="card-body">
                <h2 class="text-2xl font-bold">Send an enquiry</h2>
                <p class="card-text">
                  Fields marked with <span aria-hidden="true">*</span
                  ><span class="sr-only">an asterisk</span> are required.
                </p>

                <!-- Static-phase notice (REQ-057) -->
                <p class="alert alert-info mt-4" data-static-notice>
                  This site is in a static phase: the form validates your entry
                  but does <strong>not</strong> send or store anything.
                </p>

                <!-- Error summary (REQ-055) -->
                <div
                  class="alert alert-error mt-4"
                  role="alert"
                  tabindex="-1"
                  data-form-summary
                  hidden
                >
                  <p class="font-semibold">
                    Please fix the following before continuing:
                  </p>
                  <ul
                    class="mt-2 list-disc pl-5 space-y-1"
                    data-form-errors
                  ></ul>
                </div>

                <!-- Success feedback (REQ-055, REQ-057) -->
                <div
                  class="alert alert-success mt-4"
                  role="status"
                  tabindex="-1"
                  data-form-success
                  hidden
                >
                  <p class="font-semibold">
                    Thank you — your enquiry is valid.
                  </p>
                  <p class="mt-1">
                    This is a demo form, so nothing was sent. In the live site
                    your message would now be on its way to our team.
                  </p>
                </div>

                <form
                  class="mt-6 space-y-5"
                  id="enquiry"
                  novalidate
                  data-enquiry-form
                >
                  <div class="form-group">
                    <label class="form-label" for="enquiry-name"
                      >Full name <span aria-hidden="true">*</span></label
                    >
                    <input
                      class="form-control"
                      id="enquiry-name"
                      name="name"
                      type="text"
                      autocomplete="name"
                      required
                      minlength="2"
                      maxlength="100"
                      aria-describedby="enquiry-name-error"
                    />
                    <p class="form-error" id="enquiry-name-error" hidden></p>
                  </div>

                  <div class="grid gap-5 sm:grid-cols-2">
                    <div class="form-group">
                      <label class="form-label" for="enquiry-email"
                        >Email <span aria-hidden="true">*</span></label
                      >
                      <input
                        class="form-control"
                        id="enquiry-email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        required
                        maxlength="254"
                        aria-describedby="enquiry-email-error"
                      />
                      <p class="form-error" id="enquiry-email-error" hidden></p>
                    </div>

                    <div class="form-group">
                      <label class="form-label" for="enquiry-phone"
                        >Phone <span aria-hidden="true">*</span></label
                      >
                      <input
                        class="form-control"
                        id="enquiry-phone"
                        name="phone"
                        type="tel"
                        autocomplete="tel"
                        required
                        aria-describedby="enquiry-phone-hint enquiry-phone-error"
                      />
                      <span class="form-hint" id="enquiry-phone-hint"
                        >Digits with optional + ( ) - and spaces.</span
                      >
                      <p class="form-error" id="enquiry-phone-error" hidden></p>
                    </div>
                  </div>

                  <div class="grid gap-5 sm:grid-cols-2">
                    <div class="form-group">
                      <label class="form-label" for="enquiry-service"
                        >Service</label
                      >
                      <select
                        class="form-control"
                        id="enquiry-service"
                        name="service"
                        aria-describedby="enquiry-service-error"
                      >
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
                      <p
                        class="form-error"
                        id="enquiry-service-error"
                        hidden
                      ></p>
                    </div>

                    <div class="form-group">
                      <label class="form-label" for="enquiry-subject"
                        >Subject</label
                      >
                      <input
                        class="form-control"
                        id="enquiry-subject"
                        name="subject"
                        type="text"
                        maxlength="150"
                        aria-describedby="enquiry-subject-error"
                      />
                      <p
                        class="form-error"
                        id="enquiry-subject-error"
                        hidden
                      ></p>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="form-label" for="enquiry-message"
                      >Message <span aria-hidden="true">*</span></label
                    >
                    <textarea
                      class="form-control"
                      id="enquiry-message"
                      name="message"
                      rows="6"
                      required
                      minlength="10"
                      maxlength="2000"
                      aria-describedby="enquiry-message-hint enquiry-message-error"
                    ></textarea>
                    <span class="form-hint" id="enquiry-message-hint"
                      >10–2000 characters. Please do not include passwords or
                      card details.</span
                    >
                    <p class="form-error" id="enquiry-message-error" hidden></p>
                  </div>

                  <button type="submit" class="btn btn-primary btn-lg">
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
