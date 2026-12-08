<div align="center">

# F O R J

**Competitive Strength & Personal Record (PR) Tracker**

A Laravel-based strength tracking and competitive leaderboard web application featuring automatic **1RM estimation (Brzycki)**, a private progress gallery, and an admin verification workflow to maintain leaderboard integrity.

[**Live App (`forj.web.id`)**](https://forj.web.id)

[Features](#features) •
[Verification Flow](#verification-flow) •
[Local Setup](#local-setup) •
[Deployment](#deployment-vercel--neon--supabase) •
[Tech Stack](#tech-stack)

</div>

---

## Features

<table>
  <tr>
    <td width="50%" valign="top">
      <p>
        <img src="docs/illustrations/leaderboard.svg" width="48" align="left" hspace="10" alt="Leaderboard" />
        <b>Competitive Leaderboard</b><br/>
        <sub>Automated athlete rankings by highest estimated 1RM</sub>
      </p>
      <br clear="left"/>
      <ul>
        <li>Tab navigation for standard lifts (Squat, Bench Press, Deadlift, OHP) and custom exercises.</li>
        <li>Category filtering and optional lift proof links (<code>YouTube URL</code>).</li>
      </ul>
    </td>
    <td width="50%" valign="top">
      <p>
        <img src="docs/illustrations/calculator.svg" width="48" align="left" hspace="10" alt="1RM Calculator" />
        <b>1RM Calculation (Brzycki)</b><br/>
        <sub>Accurate estimation for the 1–10 rep range</sub>
      </p>
      <br clear="left"/>
      <ul>
        <li>Formula: <code>1RM = weight × 36 / (37 - reps)</code>.</li>
        <li>Persisted in the <code>calculated_1rm</code> column for fast database-level leaderboard sorting.</li>
      </ul>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <p>
        <img src="docs/illustrations/dashboard.svg" width="48" align="left" hspace="10" alt="Dashboard & Gallery" />
        <b>Athlete Dashboard & Gallery</b><br/>
        <sub>Track lift progression and private physique logs</sub>
      </p>
      <br clear="left"/>
      <ul>
        <li>Manage athlete profile details (gender, age, bodyweight) and profile photo (max <b>2MB</b>).</li>
        <li>Interactive progress charts (<b>Chart.js</b>), date picker (<b>Flatpickr</b>), and a private <b>Progress Gallery</b>.</li>
      </ul>
    </td>
    <td width="50%" valign="top">
      <p>
        <img src="docs/illustrations/admin.svg" width="48" align="left" hspace="10" alt="Admin Verification" />
        <b>Admin Moderation & Verification</b><br/>
        <sub>Ensures verified lifts on the public leaderboard</sub>
      </p>
      <br clear="left"/>
      <ul>
        <li>New PR submissions start with a <code>pending</code> status and notify administrators.</li>
        <li>Dedicated admin panel (<code>/admin/verifications</code>) to approve or reject submitted lifts.</li>
      </ul>
    </td>
  </tr>
</table>

---


## Verification Flow

1. **Athlete Logs PR**
   - Submit weight, reps, and video.

2. **Calculate 1RM**
   - Automatically calculate 1RM using the Brzycki Formula.

3. **Pending Verification**
   - Submission status changes to Pending.
   - Admin receives a notification.

4. **Admin Review**
   - **Approve:** PR is published on the leaderboard.
   - **Reject:** PR remains in the personal log only.

### Workflow Diagram

```text
+----------------------+
|   Athlete Logs PR    |
|  (Weight, Reps, Video)|
+----------------------+
           |
           v
+----------------------+
|    Calculate 1RM     |
|   Brzycki Formula    |
+----------------------+
           |
           v
+----------------------+
|   Pending Review     |
|  Admin Notification  |
+----------------------+
           |
           v
     +-----------+
     |   Admin   |
     |   Review  |
     +-----------+
       /       \
  Approve      Reject
     |           |
     v           v
+-----------+ +----------------+
| Published | | Personal Log   |
|    on     | |     Only       |
|Leaderboard| +----------------+
+-----------+
```

---


## Local Setup

**Prerequisites:** `PHP >= 8.4` • `Composer` • `MySQL / PostgreSQL`

```bash
# 1. Clone the repository
git clone <your-github-repo-url>
cd forj

# 2. Install PHP dependencies
composer install

# 3. Copy environment configuration and generate app key
cp .env.example .env
php artisan key:generate

# 4. Run database migrations and create storage symlink
php artisan migrate
php artisan storage:link

# 5. Start the development server
php artisan serve
```

<details>
<summary><b>Local <code>.env</code> Configuration (MySQL)</b></summary>

```env
APP_NAME=Forj
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=forj
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
```

</details>

---

## Deployment (Vercel + Neon + Supabase)

Container deployment files are included at the project root:
* `Dockerfile` — Built on `dunglas/frankenphp:php8.4-bookworm` with required PHP extensions (`pdo_pgsql`, `gd`, `zip`, `opcache`).
* `Caddyfile` — Caddy web server configuration listening dynamically on `$PORT`.
* `vercel.json` — Sets `"framework": "container"` for Vercel's container runtime.

<details>
<summary><b>Vercel Environment Variables</b></summary>

```env
APP_NAME=Forj
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://forj-nine.vercel.app

LOG_CHANNEL=stderr
SESSION_DRIVER=cookie
CACHE_STORE=array
QUEUE_CONNECTION=sync

# PostgreSQL Database (Neon)
DB_CONNECTION=pgsql
DB_HOST=your-neon-host.aws.neon.tech
DB_PORT=5432
DB_DATABASE=neondb
DB_USERNAME=neondb_owner
DB_PASSWORD=your-neon-password

# Cloud Storage (Supabase S3-Compatible)
FILESYSTEM_DISK=s3
SUPABASE_S3_KEY=your-supabase-s3-access-key-id
SUPABASE_S3_SECRET=your-supabase-s3-secret-access-key
AWS_DEFAULT_REGION=ap-southeast-1
AWS_BUCKET=forj-bucket
AWS_ENDPOINT=https://your-project-ref.storage.supabase.co/storage/v1/s3
AWS_URL=https://your-project-ref.supabase.co/storage/v1/object/public/forj-bucket
AWS_USE_PATH_STYLE_ENDPOINT=true
```

</details>

<details>
<summary><b>Granting Admin Role</b></summary>

Newly registered accounts default to `user`. To promote an account to `admin`, run:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your_email@example.com';
```

</details>

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend** | Laravel, PHP 8.4 |
| **Frontend** | Blade Templates, Tailwind CSS, DaisyUI, Chart.js, Flatpickr |
| **Database** | PostgreSQL (Neon) / MySQL (Local) |
| **Cloud Storage** | Supabase Storage (S3-Compatible via `league/flysystem-aws-s3-v3`) |
| **Deployment** | Vercel Container Runtime (Docker + FrankenPHP / Caddy) |

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=flat&logo=laravel&logoColor=white" height="20" alt="Laravel" />
  <img src="https://img.shields.io/badge/PHP_8.4-777BB4?style=flat&logo=php&logoColor=white" height="20" alt="PHP 8.4" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=flat&logo=tailwind-css&logoColor=white" height="20" alt="Tailwind CSS" />
  <img src="https://img.shields.io/badge/DaisyUI-5A0EF8?style=flat&logo=daisyui&logoColor=white" height="20" alt="DaisyUI" />
  <img src="https://img.shields.io/badge/Neon-00E599?style=flat&logo=postgresql&logoColor=black" height="20" alt="Neon" />
  <img src="https://img.shields.io/badge/Supabase-3ECF8E?style=flat&logo=supabase&logoColor=white" height="20" alt="Supabase" />
  <img src="https://img.shields.io/badge/Vercel-000000?style=flat&logo=vercel&logoColor=white" height="20" alt="Vercel" />
</p>
