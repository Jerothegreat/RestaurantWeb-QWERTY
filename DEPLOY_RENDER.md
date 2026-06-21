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

## Step 2 — Create the Aiven MySQL and import the dump

1. At [aiven.io](https://aiven.io), create a **MySQL** service (free plan).
2. From the service **Overview**, note the connection details:
   - **Host** (e.g. `mysql-xxxx.aivencloud.com`)
   - **Port** (Aiven uses a non-standard port, e.g. `12345`)
   - **User** (`avnadmin`), **Password**, **Database** (`defaultdb`)
3. Download the **CA certificate** (`ca.pem`) from the same page — Aiven requires TLS.
4. Import your dump (Aiven enforces SSL, so pass `--ssl-mode=REQUIRED` and the port):

```
! & "C:\xampp\mysql\bin\mysql.exe" -h <AIVEN_HOST> -P <AIVEN_PORT> -u avnadmin -p<AIVEN_PASS> --ssl-mode=REQUIRED defaultdb < sakura_dump.sql
```

You'll set the host/port/user/password/database as Render env vars in Step 5, and the
CA cert as a Render **Secret File** in Step 5a.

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
| `DB_HOST` | Aiven host (e.g. `mysql-xxxx.aivencloud.com`) |
| `DB_PORT` | Aiven port (e.g. `12345`) |
| `DB_NAME` | `defaultdb` |
| `DB_USER` | `avnadmin` |
| `DB_PASS` | Aiven password |
| `DB_SSL_CA` | `/etc/secrets/aiven-ca.pem` (see Step 5a) |
| `GROQ_API_KEY` | your Groq key |
| `A2A_BASE_URL` | `https://<your-service>.onrender.com` (fill in after Step 6) |
| `SMTP_USER` / `SMTP_PASS` | only if you want reservation emails to send |

### Step 5a — Add the Aiven CA cert as a Secret File

Aiven requires TLS, and the app reads the CA cert path from `DB_SSL_CA`. In the
service's **Environment** tab → **Secret Files** → add a file:

- **Filename:** `aiven-ca.pem`
- **Contents:** paste the `ca.pem` you downloaded from Aiven

Render mounts it at `/etc/secrets/aiven-ca.pem`, which is exactly what `DB_SSL_CA`
points to above. (The cert never goes in git this way.)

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
