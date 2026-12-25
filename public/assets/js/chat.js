/**
 * TechWizi — chat.js
 * Floating chat widget behaviour (TASK-033…040, MOD-011).
 *
 * The launcher, panel shell, contact strip and composer HTML are server-rendered
 * by `resources/views/components/chat-widget.blade.php`, so no markup is duplicated
 * across pages. This file wires up behaviour: open/close, focus trap, contact-strip
 * hydration and — since the AI integration — real sending to POST /chat, which
 * returns a reply from the "techwizi" agent (DeepSeek via the Laravel AI SDK).
 *
 * Was previously part of main.js; extracted so the chat module loads and evolves
 * independently. REQ-123/124/125/126/127/129/130/132/133/134/135/136/137.
 */
(function () {
    "use strict";

    /* Focusable-element helper (local copy; main.js keeps its own for the drawers). */
    function getFocusable(container) {
        return Array.prototype.slice
            .call(
                container.querySelectorAll(
                    'a[href], button:not([disabled]), summary, input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])',
                ),
            )
            .filter(function (el) {
                return el.getClientRects().length > 0;
            });
    }

    var chatEl = null;
    var chatPanel = null;
    var chatLauncher = null;
    var chatBody = null;
    var chatStrip = null;
    var chatComposer = null;
    var chatStatus = null;
    var chatField = null;
    var chatSend = null;
    var chatOpen = false;
    var chatReturnFocus = null;
    var chatSending = false;

    /* Session persistence: the conversation UUID is stored in localStorage so
     the thread survives reloads and the model keeps multi-turn context. */
    var SESSION_KEY = "wizi-chat-session";

    function readSessionId() {
        try {
            return localStorage.getItem(SESSION_KEY) || null;
        } catch (err) {
            return null;
        }
    }

    function storeSessionId(id) {
        try {
            localStorage.setItem(SESSION_KEY, id);
        } catch (err) {
            /* Storage may be unavailable (private mode); history is best-effort. */
        }
    }

    function clearSessionId() {
        try {
            localStorage.removeItem(SESSION_KEY);
        } catch (err) {
            /* ignore */
        }
    }

    /* Initial greeting rendered when the panel first opens. The live assistant
     (techwizi) then answers follow-up questions via POST /chat. */
    var chatGreeting =
        "Hi, I'm techwizi — TechWizi's assistant. Ask me about our services, " +
        "contact details or how to get a quote.";

    function buildChat() {
        if (chatEl) return;

        chatLauncher = document.getElementById("chat-launcher");
        chatEl = document.getElementById("chat-widget");
        if (!chatLauncher || !chatEl) return;

        chatPanel = document.getElementById("chat-panel");
        chatBody = chatEl.querySelector("[data-chat-thread]");
        chatStrip = chatEl.querySelector("[data-chat-strip]");
        chatComposer = chatEl.querySelector("[data-chat-composer]");
        chatStatus = chatEl.querySelector("[data-chat-status]");

        chatField = chatComposer
            ? chatComposer.querySelector("#chat-field")
            : null;
        chatSend = chatComposer
            ? chatComposer.querySelector("#chat-send")
            : null;

        chatLauncher.addEventListener("click", function () {
            if (chatOpen) closeChat();
            else openChat();
        });
        chatEl.addEventListener("click", function (e) {
            if (e.target.closest("[data-chat-close]")) closeChat();
        });
    }

    /* Ask main.js to close any open bottom sheet so only one overlay is open
     (REQ-127). Decoupled via a custom DOM event to avoid a hard dependency on
     main.js internals (the navigation module lives there). */
    function closeSheet() {
        document.dispatchEvent(
            new CustomEvent("wizi:close-sheet", { bubbles: false }),
        );
    }

    /* Scripted chat content (TASK-034, REQ-125/126): no live agent, no input that could
     imply a message is sent, no storage. Links come from the centralized config (REQ-117)
     and the enquiry link reuses this page's own relative contact path so nested pages work. */
    function chatEnquiryHref() {
        var link = document.querySelector('a[href$="contact.html"]');
        var base = link ? link.getAttribute("href") : "contact.html";
        return base + "#enquiry";
    }

    /* Minimal, XSS-safe Markdown renderer. The AI replies with light Markdown
     (bold, italic, inline code, lists, links, line breaks). We escape ALL HTML
     first, then apply transformations to the escaped text, so untrusted or
     malformed input can never inject markup. */
    function escapeHtml(text) {
        return String(text)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;");
    }

    function renderInline(text) {
        var escaped = escapeHtml(text);
        /* Links first (so later marks don't touch the URL); http(s)/mailto/tel only. */
        escaped = escaped.replace(
            /\[([^\]]+)\]\((https?:\/\/[^\s)]+|mailto:[^\s)]+|tel:[^\s)]+)\)/g,
            '<a href="$2" target="_blank" rel="noopener noreferrer">$1</a>',
        );
        escaped = escaped
            .replace(/\*\*([^*]+)\*\*/g, "<strong>$1</strong>")
            .replace(/(^|[^*])\*([^*]+)\*/g, "$1<em>$2</em>")
            .replace(/`([^`]+)`/g, "<code>$1</code>");
        return escaped;
    }

    function renderMarkdown(text) {
        if (!text) return "";
        var lines = String(text).replace(/\r\n?/g, "\n").split("\n");
        var html = "";
        var inList = false;
        var inOrdered = false;
        var para = [];

        var closePara = function () {
            if (para.length) {
                html += "<p>" + para.map(renderInline).join(" ") + "</p>";
                para = [];
            }
        };
        var closeList = function () {
            if (inList) {
                html += inOrdered ? "</ol>" : "</ul>";
                inList = false;
                inOrdered = false;
            }
        };

        lines.forEach(function (line) {
            var trimmed = line.trim();

            if (trimmed === "") {
                closePara();
                closeList();
                return;
            }

            var bullet = trimmed.match(/^(?:[-*]|\d+\.)\s+(.*)$/);
            if (bullet) {
                closePara();
                var isOrdered = /^\d+\./.test(trimmed);
                if (!inList || inOrdered !== isOrdered) {
                    closeList();
                    inList = true;
                    inOrdered = isOrdered;
                    html += isOrdered ? "<ol>" : "<ul>";
                }
                html += "<li>" + renderInline(bullet[1]) + "</li>";
                return;
            }

            closeList();
            para.push(trimmed);
        });

        closePara();
        closeList();

        return html;
    }

    function renderBubble(who, text, markdown) {
        var row = document.createElement("div");
        row.className = "chat-row chat-row--" + who;

        var bubble = document.createElement("div");
        bubble.className = "chat-bubble chat-bubble--" + who;

        var msg = document.createElement("div");
        msg.className = "chat-bubble-text";
        if (markdown) {
            msg.innerHTML = renderMarkdown(text);
        } else {
            msg.textContent = text;
        }

        bubble.appendChild(msg);
        row.appendChild(bubble);
        chatBody.appendChild(row);

        if (chatBody) chatBody.scrollTop = chatBody.scrollHeight;
        return row;
    }

    /* Render the opening greeting / restored history on first open. */
    function renderChatContent() {
        if (!chatBody || chatBody.getAttribute("data-chat-rendered")) return;
        chatBody.setAttribute("data-chat-rendered", "true");
        renderChatStrip();
        renderChatComposer();
        restoreThread();
    }

    /* Restore the previous chat from the server (by session id) if one exists;
     otherwise show the initial greeting. */
    function restoreThread() {
        var sessionId = readSessionId();
        if (!sessionId) {
            renderBubble("team", chatGreeting, true);
            return;
        }

        renderBubble("team", "…", false);

        fetch("/chat/session/" + encodeURIComponent(sessionId), {
            headers: { Accept: "application/json" },
        })
            .then(function (res) {
                return res.json().catch(function () {
                    return { messages: [] };
                });
            })
            .then(function (data) {
                /* Remove the temporary loading bubble. */
                var loading = chatBody.querySelector(
                    ".chat-row--team .chat-bubble-text",
                );
                if (loading && loading.textContent === "…") {
                    loading.parentElement.parentElement.remove();
                }

                var messages =
                    data.messages && Array.isArray(data.messages)
                        ? data.messages
                        : [];

                if (!messages.length) {
                    renderBubble("team", chatGreeting, true);
                    return;
                }

                messages.forEach(function (m) {
                    var who = m.role === "assistant" ? "team" : "visitor";
                    renderBubble(who, m.content, m.role === "assistant");
                });
            })
            .catch(function () {
                clearSessionId();
                renderBubble("team", chatGreeting, true);
            });
    }

    /* Contact strip (TASK-039 / REQ-136): one compact row of >= 44px targets that
     replaces the three stacked quick-action buttons. Markup is server-rendered by
     the Blade component; this only hydrates hrefs from the centralized config
     (REQ-117). WhatsApp is revealed only when a number exists (D-09). */
    function renderChatStrip() {
        if (!chatStrip || chatStrip.getAttribute("data-chat-rendered")) return;
        chatStrip.setAttribute("data-chat-rendered", "true");
        var cfg = window.wiziConfig || {};

        var enquiry = chatStrip.querySelector("[data-chat-enquiry]");
        if (enquiry) enquiry.setAttribute("href", chatEnquiryHref());

        var email = chatStrip.querySelector("[data-chat-strip-email]");
        if (email) {
            if (cfg.email && cfg.email.href) {
                email.setAttribute("href", cfg.email.href);
            } else {
                email.hidden = true;
            }
        }

        var phone = chatStrip.querySelector("[data-chat-strip-phone]");
        if (phone) {
            if (cfg.phone && cfg.phone.href) {
                phone.setAttribute("href", cfg.phone.href);
            } else {
                phone.hidden = true;
            }
        }

        var whatsapp = chatStrip.querySelector("[data-chat-strip-whatsapp]");
        if (whatsapp) {
            if (cfg.whatsapp) {
                whatsapp.setAttribute("href", cfg.whatsapp);
                whatsapp.hidden = false;
            } else {
                whatsapp.hidden = true;
            }
        }

        /* Office-hours note is appended once below the strip row. */
        if (cfg.hours && !chatStrip.querySelector(".chat-strip-note")) {
            var note = document.createElement("p");
            note.className = "chat-strip-note";
            note.textContent = "Office hours: " + cfg.hours;
            chatStrip.appendChild(note);
        }

        Array.prototype.forEach.call(
            chatStrip.querySelectorAll(".chat-strip-link"),
            function (link) {
                link.addEventListener("click", function () {
                    closeChat();
                });
            },
        );

        chatStrip.hidden = false;
    }

    /* Composer (TASK-040 / MOD-011): the field and send button are server-rendered
     by the Blade component. This wires up real sending to POST /chat and Enter-key
     submission. No storage, no draft retention on the client. */
    function renderChatComposer() {
        if (!chatComposer || chatComposer.getAttribute("data-chat-rendered"))
            return;
        chatComposer.setAttribute("data-chat-rendered", "true");
        chatComposer.hidden = false;

        if (chatSend) {
            chatSend.addEventListener("click", function () {
                sendChatMessage();
            });
        }

        if (chatField) {
            chatField.addEventListener("keydown", function (e) {
                if (e.key === "Enter" && !e.shiftKey) {
                    e.preventDefault();
                    sendChatMessage();
                }
            });
        }
    }

    /* Post the visitor's message to the AI endpoint and render the reply. */
    function sendChatMessage() {
        if (!chatField || chatSending) return;
        var text = (chatField.value || "").trim();
        if (!text) return;

        renderBubble("visitor", text);
        chatField.value = "";

        /* Disable while awaiting the reply (no parallel sends, clear feedback). */
        chatSending = true;
        if (chatSend) chatSend.disabled = true;
        if (chatField) chatField.disabled = true;

        /* CSRF token is served in a <meta> by the layout for the same-origin POST. */
        var token = document.querySelector('meta[name="csrf-token"]');
        var headers = {
            "Content-Type": "application/json",
            Accept: "application/json",
        };
        if (token) headers["X-CSRF-TOKEN"] = token.getAttribute("content");

        var replyRow = renderBubble("team", "…");
        var replyTextEl = replyRow.querySelector(".chat-bubble-text");

        var payload = { message: text };
        var sessionId = readSessionId();
        if (sessionId) payload.session_id = sessionId;

        fetch("/chat", {
            method: "POST",
            headers: headers,
            body: JSON.stringify(payload),
        })
            .then(function (res) {
                return res
                    .json()
                    .catch(function () {
                        return { reply: null, session_id: null };
                    })
                    .then(function (data) {
                        return {
                            ok: res.ok,
                            reply: data.reply,
                            session_id: data.session_id,
                        };
                    });
            })
            .then(function (result) {
                if (result.session_id) {
                    storeSessionId(result.session_id);
                }
                if (replyTextEl) {
                    if (result.ok && result.reply) {
                        replyTextEl.innerHTML = renderMarkdown(result.reply);
                    } else {
                        replyTextEl.textContent =
                            "Sorry, something went wrong. Please email or call us instead.";
                    }
                }
            })
            .catch(function () {
                if (replyTextEl) {
                    replyTextEl.textContent =
                        "Sorry, something went wrong. Please email or call us instead.";
                }
            })
            .finally(function () {
                chatSending = false;
                if (chatSend) chatSend.disabled = false;
                if (chatField) {
                    chatField.disabled = false;
                    chatField.focus();
                }
            });
    }

    function openChat() {
        buildChat();
        closeSheet();
        renderChatContent();
        chatReturnFocus = document.activeElement;
        chatEl.hidden = false;
        chatOpen = true;
        /* Open at the newest message (REQ-137). Done after the panel is visible so the
       scroll container has a measurable height; instant scroll keeps reduced-motion
       users free of animation. */
        if (chatBody) chatBody.scrollTop = chatBody.scrollHeight;
        document.body.classList.add("chat-open");
        chatLauncher.setAttribute("aria-expanded", "true");
        var focusables = getFocusable(chatPanel);
        if (focusables.length) focusables[0].focus();
        else chatPanel.focus();
        document.addEventListener("keydown", onChatKeydown);
        chatStatus.textContent = "Chat opened";
    }

    function closeChat() {
        if (!chatEl || !chatOpen) return;
        chatEl.hidden = true;
        chatOpen = false;
        document.body.classList.remove("chat-open");
        chatLauncher.setAttribute("aria-expanded", "false");
        document.removeEventListener("keydown", onChatKeydown);
        var target = chatReturnFocus || chatLauncher;
        if (target && typeof target.focus === "function") target.focus();
        chatStatus.textContent = "Chat closed";
    }

    function onChatKeydown(e) {
        if (e.key === "Escape") {
            e.preventDefault();
            closeChat();
            return;
        }
        if (e.key !== "Tab") return;
        var f = getFocusable(chatPanel);
        if (!f.length) return;
        var first = f[0];
        var last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) {
            e.preventDefault();
            last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault();
            first.focus();
        }
    }

    buildChat();
})();
