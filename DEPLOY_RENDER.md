# Deploying Sakura Restaurant to Render

The app is a **Docker web service** (Render has no native PHP runtime). The
`Dockerfile`, `.dockerignore`, `.htaccess`, and `render.yaml` in this repo make it
deploy-ready. The one thing Render can't give you on the free plan is a **MySQL
database** — Render's free managed DB is PostgreSQL only — so the database lives on
a free external MySQL host.

---

## Architecture

```
   Visitor ─▶ Render (Docker: PHP 8.2 + Apache)  ──HTTPS──▶  Groq API (AI)
                        │
                        └──────────────────────▶  External free MySQL (data)
```

---

## Prerequisites

- A **Groq API key** (console.groq.com) — already needed for the AI features.
- A **GitHub repo** for this project (Render deploys from GitHub).
- A **free cloud MySQL** database (see Step 2).

---

## Step 1 — Export your local database

Your schema + data currently exist only in local XAMPP. Export them to a file.
Run this in the session prompt with a leading `!` (it runs in your shell):

```
! & "C:\xampp\mysql\bin\mysqldump.exe" -u root signuptrial > sakura_dump.sql
```

This captures all tables **and the `r_asc` view** the booking pages rely on.
(`sakura_dump.sql` is gitignored — it won't be committed.)

---

## Step 2 — Create a free cloud MySQL and import the dump

Pick a provider (see the recommendation when you're asked), create a MySQL database,
then import:

```
! & "C:\xampp\mysql\bin\mysql.exe" -h <CLOUD_HOST> -u <CLOUD_USER> -p<CLOUD_PASS> <CLOUD_DB> < sakura_dump.sql
```

Note the host, database name, user, and password — you'll set them as Render env vars.

---

## Step 3 — Push to GitHub

```
git remote add origin https://github.com/<you>/sakura-restaurant.git
git push -u origin main
```

---

## Step 4 — Create the Render web service

1. Render dashboard → **New** → **Web Service** → connect your GitHub repo.
2. Render auto-detects `render.yaml` (Blueprint) or the `Dockerfile`. Choose:
   - **Runtime:** Docker
   - **Plan:** Free
3. Click **Create**. The first build takes a few minutes.

---

## Step 5 — Set environment variables

In the service's **Environment** tab, add (these override the local defaults in
`config.php`):

| Key | Value |
|-----|-------|
| `DB_HOST` | your cloud MySQL host |
| `DB_NAME` | your cloud MySQL database name |
| `DB_USER` | your cloud MySQL user |
| `DB_PASS` | your cloud MySQL password |
| `GROQ_API_KEY` | your Groq key |
| `A2A_BASE_URL` | `https://<your-service>.onrender.com` (fill in after Step 6) |
| `SMTP_USER` / `SMTP_PASS` | only if you want reservation emails to send |

Save → Render redeploys automatically.

---

## Step 6 — Set the A2A base URL

After the first deploy, Render gives you a URL like
`https://sakura-restaurant.onrender.com`. Put that in the `A2A_BASE_URL` env var
(Step 5) so the agent card advertises the correct endpoint. Redeploy.

---

## Step 7 — Verify

- **Site:** open `https://<your-service>.onrender.com` → homepage loads, chatbot
  bubble responds.
- **Agent card:** `https://<your-service>.onrender.com/.well-known/agent.json`
  → returns the card with the correct production `url`.
- **A2A call:**
  ```
  curl -X POST https://<your-service>.onrender.com/api/a2a.php \
    -H "Content-Type: application/json" \
    -d '{"jsonrpc":"2.0","id":"1","method":"message/send","params":{"message":{"role":"user","messageId":"m1","parts":[{"kind":"text","text":"What are your hours?"}]}}}'
  ```

---

## Notes

- **Free tier cold starts:** the free Render service sleeps after ~15 min idle; the
  first request after that takes ~30–50s to wake. Fine for a portfolio demo.
- **Secrets:** never commit real keys. `config.php` only holds placeholders; the real
  values come from Render env vars.
- **Schema changes later:** re-run the mysqldump/import, or connect to the cloud DB
  directly with a MySQL client.
- **Local Docker test (optional):** start Docker Desktop, then
  `docker build -t sakura . && docker run -p 8080:80 -e PORT=80 sakura` and open
  `http://localhost:8080` (DB must be reachable from the container).
