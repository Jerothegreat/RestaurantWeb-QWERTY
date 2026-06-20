# Sakura Restaurant — AI Agent Architecture Plan

## Hosting Recommendation (Free Tier)
**Railway.app** — best free option for PHP + MySQL with external API calls.
- Free $5/month credit (enough for portfolio demos)
- Auto-detects PHP via Nixpacks (no Docker needed)
- Add MySQL as a Railway service — update `config.php` with Railway env vars
- GitHub deploy: push → auto-deploys
- Outbound HTTP allowed (needed for Groq API calls)
- Alternative: **Render.com** (Docker-based, more setup)

---

## Agent Registry

### Agent 0 — Groq Client Foundation
**File:** `includes/groq.php`
**Purpose:** Single reusable function all agents call. Handles model selection, token limits, error handling.
**Model routing:**
- Simple tasks (validation, routing, classification) → `llama-3.1-8b-instant` (~$0, very fast)
- Complex tasks (chatbot responses, recommendations) → `llama-3.3-70b-versatile` (free tier)
**Interface:**
```php
groq_chat(messages: array, model: string, max_tokens: int): string
groq_tool_call(messages: array, tools: array, model: string): array
```
**Token budget per call:**
| Task | Model | Max tokens in | Max tokens out |
|------|-------|--------------|----------------|
| Validation | 8b | 200 | 50 |
| Chatbot | 70b | 1500 | 400 |
| Recommendations | 70b | 800 | 200 |
| Booking parse | 8b | 300 | 100 |
| Description gen | 70b | 150 | 150 |

---

### Agent 1 — Validator / Router Agent (Cost Control)
**File:** `includes/validator.php`
**Purpose:** Lightweight pre-check before any expensive model call. Runs first on every user input.
**Model:** `llama-3.1-8b-instant` (fast, cheap)
**What it does:**
1. **Intent classification** — detects what the user wants (menu/booking/recommendation/off-topic)
2. **Safety check** — rejects prompt injection, off-topic abuse, PII in inputs
3. **Rate limiting** — checks session-based call count before hitting Groq
4. **Routing decision** — returns `{ intent, safe, model_needed }` JSON

**Flow:**
```
User input
    ↓
Validator (8b, ~50 tokens) → { intent: "booking", safe: true, model: "8b" }
    ↓
Route to correct agent with correct model
    ↓
Return response
```

**Rejects without calling big model when:**
- Input > 500 chars
- Detected off-topic (not restaurant-related)
- Prompt injection patterns detected
- Session has made > 20 AI calls (soft cap)

---

### Agent 2 — Chatbot Agent
**File:** `api/chat.php`
**Purpose:** Customer-facing chat widget. Answers menu questions, hours, location, guides to booking.
**Model:** Validator first (8b) → response (70b)
**System context includes:**
- Restaurant info from `config.php`
- Full menu fetched from DB (via `includes/menu_context.php`)
- Current date/time for hours accuracy
**Tools (function calling):**
- `get_menu(category?)` — fetch live menu items
- `check_hours()` — return today's hours
- `initiate_booking()` — redirect signal to reservation page
**Token guards:**
- Conversation history capped at last 6 messages
- System prompt cached (static per session)
- Max response: 400 tokens

**Input:** `POST { messages: [{role, content}] }`
**Output:** `{ reply: string, intent: string, action?: string }`

---

### Agent 3 — Recommendation Agent
**File:** `api/recommend.php`
**Purpose:** When user adds item to cart, suggest 2–3 AI-curated pairings with a one-line reason.
**Model:** `llama-3.3-70b-versatile`
**Flow:**
1. Receive `{ product_id }`
2. Fetch selected product + all other products from DB
3. Format as compact list (name + category only, not full descriptions — saves tokens)
4. Prompt: "Given [item], pick 2-3 pairings from [list] with a short reason"
5. Parse response → return `[{ id, name, reason }]`
**Token guards:**
- Product list trimmed to name + category only (not descriptions)
- Max 3 recommendations
- Max response: 200 tokens
**Cache:** Same product → same recommendations for 1 hour (PHP session cache)

**Input:** `POST { product_id: int }`
**Output:** `[{ id, name, reason }]`

---

### Agent 4 — Booking Parser Agent
**File:** `api/parse-booking.php`
**Purpose:** Parse natural language reservation intent into structured form fields.
**Model:** `llama-3.1-8b-instant` (simple extraction task, 8b is sufficient)
**Flow:**
1. Receive `{ text: "Book for 4 this Friday at 7pm" }`
2. Validator checks safety first
3. 8b model extracts: `{ date, time, guests, message }`
4. Date is resolved to absolute (e.g. "Friday" → "2026-06-26")
5. Return partial JSON — only fills fields it's confident about
**Token guards:**
- Input capped at 200 chars
- Output is structured JSON only, no prose
- Max response: 100 tokens

**Input:** `POST { text: string }`
**Output:** `{ date?: string, time?: string, guests?: int, message?: string }`

---

### Agent 5 — Description Generator Agent
**File:** `api/generate-description.php`
**Purpose:** Admin CMS helper — generates appetizing 2-sentence menu description from item name + category.
**Model:** `llama-3.3-70b-versatile`
**Security:** Requires valid admin session (`$_SESSION['admin_id']`)
**Flow:**
1. Admin fills product name + category in CMS form
2. Clicks "Generate ✨"
3. AJAX → endpoint → Groq → fills description textarea
**Token guards:**
- Max input: name (50 chars) + category only
- Output: exactly 2 sentences, max 150 tokens

**Input:** `POST { name, japanese_name, category }` (+ session check)
**Output:** `{ description: string }`

---

### Agent 6 — A2A Agent *(Phase 7 — ✅ DONE)*
**Files:** `includes/a2a_server.php` (portable core), `api/a2a.php` (node), `api/agent-card.php` (dynamic card), `.well-known/agent.json` (static card)
**Purpose:** Expose this restaurant app as an A2A-compatible node so your portfolio site's orchestrator can discover and interact with it.
**Implemented design:**
- `includes/a2a_server.php` — PROJECT-AGNOSTIC JSON-RPC 2.0 plumbing + A2A task/artifact builders. Copy into any project to reuse.
- `api/a2a.php` — handles `message/send`; routes the incoming message to one of 4 skills via `groq_tool_call()` (the tool-calling helper built in Phase 2). Falls back to a plain answer if no tool matches.
- `api/agent-card.php` — generates the agent card from config (deploy-safe URL).
- `.well-known/agent.json` — static card for local discovery without rewrites.
- See `A2A_REUSE_GUIDE.md` for how to port this to portfolio-web and other projects.
- Guards: 500-char message cap; only `message/send` supported (no streaming/push — intentionally minimal).

**Skills exposed via A2A:**
```json
{
  "skills": [
    { "id": "get_menu",           "description": "Returns current menu items" },
    { "id": "check_availability", "description": "Returns open reservation slots" },
    { "id": "get_recommendation", "description": "AI food pairing suggestions" },
    { "id": "get_info",           "description": "Hours, address, contact info" }
  ]
}
```

**Portfolio ecosystem vision:**
```
sofitech.ai (your portfolio site)
    └── Portfolio Orchestrator Agent
            ├── GET /.well-known/agent.json → discovers Sakura Restaurant agent
            ├── GET /.well-known/agent.json → discovers [next project] agent
            └── Coordinates between them on behalf of visitors
```

**Learning note:** A2A is a discovery + communication protocol — each project registers itself (agent card), and any A2A-compatible orchestrator can find and use it. Start simple: expose the skills above, add more as you learn.

---

### Agent 7 — Security Agent *(Production — Future)*
**Purpose:** Harden the app before going live. Run as a review checklist + automated scanner.

**Checklist (to implement before production):**
- [ ] Move `config.php` secrets to environment variables (Railway env vars)
- [ ] Add CSRF tokens to all forms (reservation, admin CMS)
- [ ] Rate limit all `api/*.php` endpoints (IP-based, session-based)
- [ ] Sanitize all Groq outputs before rendering (XSS via AI response)
- [ ] Add `Content-Security-Policy` headers
- [ ] Restrict `admin/` and `api/generate-description.php` to admin session only
- [ ] Add input length hard limits on all API endpoints (prevent prompt injection)
- [ ] Validate file uploads in admin CMS (MIME type, not just extension)
- [ ] Add SQL injection audit (PDO prepared statements — already done, verify all)
- [ ] Add `.htaccess` to block direct access to `includes/`, `config.php`
- [ ] Enable HTTPS (Railway provides this automatically)
- [ ] Rotate Groq API key before go-live (never commit to git)

**Files to create:**
- `.htaccess` — block direct access to sensitive directories
- `includes/rate_limiter.php` — session + IP based rate limiting
- `includes/csrf.php` — CSRF token generation and validation

---

## Implementation Order (Phases 2–7)

| Phase | Feature | Agent File | Model | Subagent |
|-------|---------|-----------|-------|---------|
| 2 | Groq client + Validator | `includes/groq.php`, `includes/validator.php` | 8b+70b | PHP-backend agent |
| 3 | Chatbot widget | `api/chat.php`, `includes/chatbot.php` | 70b | PHP-backend + Frontend agent |
| 4 | Recommendations | `api/recommend.php` | 70b | PHP-backend agent |
| 5 | Booking parser | `api/parse-booking.php` | 8b | PHP-backend agent |
| 6 | Description generator | `api/generate-description.php` | 70b | PHP-backend agent |
| 7 | A2A endpoint | `api/a2a.php`, `.well-known/agent.json` | — | PHP-backend agent |
| — | Security hardening | `.htaccess`, rate limiter, CSRF | — | Security agent (future) |

---

## Token Usage Budget (Monthly Estimate — Groq Free Tier)

Groq free tier: **30 req/min**, **6,000 tokens/min**, **500,000 tokens/day**

| Feature | Avg tokens/call | Calls/day (est.) | Daily tokens |
|---------|----------------|-----------------|-------------|
| Chatbot | ~500 | 20 | 10,000 |
| Recommendations | ~300 | 10 | 3,000 |
| Booking parser | ~150 | 5 | 750 |
| Description gen | ~250 | 3 | 750 |
| Validator overhead | ~80 | 38 | 3,040 |
| **Total** | | | **~17,540/day** |

Well within free tier. Validator saves ~40% token cost by rejecting off-topic calls early.

---

## Subagent Execution Plan

Each phase spawns a focused subagent:

| Subagent | Responsibility | Validates |
|----------|---------------|----------|
| `backend-agent` | Write PHP endpoint + logic | Syntax, DB queries, session checks |
| `frontend-agent` | Write HTML/CSS/JS widget | Renders, no broken paths |
| `checker-agent` | Review output of each agent | Token efficiency, security, correctness |

**Checker agent runs after each phase** and verifies:
1. No hardcoded secrets
2. Validator is called before any 70b model call
3. Input length limits present
4. Session checks in place for admin endpoints
5. No XSS vectors in rendered AI output
