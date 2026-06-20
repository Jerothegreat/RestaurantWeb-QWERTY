# A2A Reuse Guide

How the Agent-to-Agent (A2A) setup in this project works, and how to drop it into
your other projects (portfolio-web, etc.) so a single orchestrator can discover and
talk to all of them.

---

## What A2A is (in one paragraph)

A2A is a small HTTP convention that lets one agent **discover** and **call** another:

1. **Discovery** — every agent publishes an *agent card* (JSON) describing its name,
   skills, and endpoint URL. By convention it lives at `/.well-known/agent.json`.
2. **Communication** — a caller sends a JSON-RPC 2.0 request to the agent's `url`
   using the `message/send` method. The agent does the work and returns a *task*
   containing one or more *artifacts* (the answer).

That's it. No SDK required — it's just HTTP + JSON.

---

## Files in this project

| File | Portable? | Role |
|------|-----------|------|
| `includes/a2a_server.php` | ✅ **Copy as-is** | JSON-RPC plumbing + A2A response builders. Project-agnostic. |
| `api/a2a.php` | ⚙️ **Adapt** | The node itself: defines *skills* + routes messages to them. |
| `api/agent-card.php` | ⚙️ **Adapt** | Generates the agent card from config (deploy-safe). |
| `.well-known/agent.json` | ⚙️ **Adapt** | Static card for local discovery (no rewrite needed). |
| `config.php` | ⚙️ | Holds `A2A_BASE_URL` + `A2A_AGENT_NAME`. |

**The only truly reusable file is `includes/a2a_server.php`.** Everything else is
"what skills does *this* agent have" — which is different per project.

---

## How this node routes a request

```
Orchestrator → POST /api/a2a.php  (message/send: "what pairs with ramen?")
                       │
                       ▼
         groq_tool_call() picks a skill   ← uses the 4 tools as a router
                       │
        ┌──────────────┼───────────────┬────────────────────┐
        ▼              ▼               ▼                    ▼
   get_info()     get_menu()   check_availability()  get_recommendation()
        │              │               │                    │
        └──────────────┴───────────────┴────────────────────┘
                       │
                       ▼
            a2a_task(answer) → JSON-RPC result
```

If the model picks no tool, the node falls back to a plain answer using restaurant
info + menu as context. Nothing crashes on an off-topic message.

---

## Test it locally

Start your PHP server (XAMPP/Laragon) so the project is served at `http://localhost`.

**1. Discovery — fetch the agent card:**
```bash
curl http://localhost/api/agent-card.php
```

**2. Call a skill via natural language:**
```bash
curl -X POST http://localhost/api/a2a.php \
  -H "Content-Type: application/json" \
  -d '{
    "jsonrpc": "2.0",
    "id": "1",
    "method": "message/send",
    "params": {
      "message": {
        "role": "user",
        "messageId": "m1",
        "parts": [{ "kind": "text", "text": "What lunch items do you have?" }]
      }
    }
  }'
```

Expected: a JSON-RPC result with `result.artifacts[0].parts[0].text` containing the
menu. (Requires a valid `GROQ_API_KEY` in `config.php` and a running MySQL DB.)

---

## Reuse in another project (e.g. portfolio-web)

1. **Copy** `includes/a2a_server.php` into the other project unchanged.
2. **Create** that project's `api/a2a.php`:
   - `require` the portable helper + your project's own data sources.
   - Write skill functions that return strings (e.g. `skill_list_projects()`,
     `skill_get_resume()`, `skill_contact_info()`).
   - Define a `tools` array describing those skills.
   - Route with `groq_tool_call()` exactly like this project does.
3. **Create** that project's agent card (`api/agent-card.php` + `.well-known/agent.json`)
   with its own skills and `url`.
4. **Set** `A2A_BASE_URL` in that project's config to its deployed URL.

Because every node speaks the same `message/send` protocol, one orchestrator can call
all of them with identical code — only the discovered `url` changes.

---

## The portfolio orchestrator (future)

Your `portfolio-web` site becomes the orchestrator:

```
portfolio-web orchestrator
   ├── GET  https://sakura.onrender.com/.well-known/agent.json   → discovers restaurant agent
   ├── GET  https://project-2.example.com/.well-known/agent.json → discovers next agent
   └── POST message/send to whichever agent matches the visitor's question
```

A visitor asks the portfolio chatbot "show me the restaurant's menu" → the orchestrator
recognizes it should delegate to the Sakura agent → sends `message/send` → relays the
artifact back. You demonstrate **multi-agent orchestration across real deployed apps** —
a strong portfolio signal.

---

## Production notes (defer to the Security phase)

- The A2A endpoint is currently **open** (no auth) so it's easy to demo. Before relying
  on it for anything sensitive, add a shared-secret header check in `api/a2a.php`.
- It enforces a 500-char message cap and only supports `message/send` (no streaming /
  push notifications) — intentionally minimal. Extend as you learn.
