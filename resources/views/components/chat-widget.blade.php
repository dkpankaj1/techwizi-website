{{-- Floating chat widget (TASK-033…040, MOD-011).
     REQ-123/124/125/126/127/129/130/132/133/134/135/136/137.

     Moved from a 100% JS-built widget (main.js) into a Blade component so the
     launcher, panel shell, contact strip and composer are server-rendered once and
     shared across every page, replacing the duplicated DOM construction. The demo
     thread (10 illustrative messages) is still hydrated by chat.js from
     `window.wiziConfig` — it is data, not markup.

     With JS disabled the launcher and panel are built but inert: the panel carries
     `hidden`, so nothing dead renders (EC-21). --}}

{{-- Launcher --}}
<button type="button" class="chat-launcher" id="chat-launcher" aria-label="Chat with us" aria-haspopup="dialog"
    aria-controls="chat-panel" aria-expanded="false">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path
            d="M21 11.5a8.4 8.4 0 0 1-9 8.4 9.5 9.5 0 0 1-3.4-.6L3.5 21l1.7-4.5A8.4 8.4 0 0 1 4 11.5 8.4 8.4 0 0 1 12.4 3 8.4 8.4 0 0 1 21 11.5Z" />
    </svg>
</button>

{{-- Widget shell --}}
<div class="chat-widget" id="chat-widget" hidden>
    <div class="chat-backdrop" data-chat-close></div>

    <div class="chat-panel" id="chat-panel" role="dialog" aria-modal="true" aria-labelledby="chat-title"
        tabindex="-1">
        {{-- Header / identity block --}}
        <div class="chat-head">
            <span class="chat-avatar" aria-hidden="true">W</span>
            <div class="chat-head-text">
                <h2 class="chat-title" id="chat-title" data-chat-title>techwizi Assistant</h2>
                <p class="chat-demo-label" id="chat-demo-label">AI assistant — answers from our business info</p>
            </div>
            <button type="button" class="chat-close" data-chat-close aria-label="Close chat">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>

        {{-- Demo thread (hydrated by chat.js) --}}
        <div class="chat-thread" data-chat-thread role="group" aria-label="Example conversation" tabindex="0"></div>

        {{-- Contact strip (REQ-136) --}}
        <div class="chat-strip" data-chat-strip hidden>
            <div class="chat-strip-row">
                <a class="chat-strip-link" data-chat-enquiry href="#enquiry">Send enquiry</a>
                <a class="chat-strip-link" data-chat-strip-email href="#">Email</a>
                <a class="chat-strip-link" data-chat-strip-phone href="#">Call</a>
                <a class="chat-strip-link" data-chat-strip-whatsapp href="#" target="_blank"
                    rel="noopener noreferrer" hidden>WhatsApp</a>
            </div>
        </div>

        {{-- AI composer (REQ-135/133) — real send wired by chat.js to POST /chat --}}
        <div class="chat-composer" data-chat-composer hidden>
            <div class="chat-attach-chip" data-chat-file-chip hidden>
                <span class="chat-attach-name" data-chat-file-name></span>
                <button type="button" class="chat-attach-clear" data-chat-file-clear
                    aria-label="Remove selected file">&times;</button>
            </div>

            <div class="chat-composer-bar">
                <input type="text" class="chat-field" id="chat-field" placeholder="Ask techwizi…" maxlength="500"
                    aria-label="Ask the techwizi assistant" aria-describedby="chat-send-note" />
                <button type="button" class="chat-send" id="chat-send"
                    aria-label="Send message to techwizi">Send</button>
            </div>

            <p class="chat-send-note" id="chat-send-note">techwizi answers from our business information.</p>
            <p class="chat-attach-note" id="chat-file-note" hidden>Attachments are not supported yet — describe your
                question in words instead.</p>
        </div>

        <p class="sr-only" role="status" data-chat-status></p>
    </div>
</div>
