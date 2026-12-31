# RecruitForm

Dynamic form builder for recruitment teams — API-only backend.

## Tech Stack

- Laravel 12
- PHP 8.2+
- MySQL 8.2
- Sanctum (auth — coming soon)
- Pest (testing)

## Requirements

- PHP 8.2+
- Composer 2.x
- MySQL 8.2+
- Node.js (optional, for frontend later)

## Setup

\`\`\`bash
git clone https://github.com/USERNAME/recruitform.git
cd recruitform
composer install
cp .env.example .env
php artisan key:generate
# create database "recruitform" in MySQL
php artisan migrate
php artisan serve
\`\`\`

## API Base URL

\`http://localhost:8000/api\`

## Endpoints

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | `/api/health` | No | Service health check |

## Testing

\`\`\`bash
php artisan test
\`\`\`

## Status

- [x] Week 1 — Setup + Health endpoint
- [ ] Week 2 — Forms CRUD
- [ ] Week 3 — Fields + Duplicate Form
- [ ] Week 4 — Conditional Logic
- [ ] Week 5 — Public Submission
- [ ] Week 6 — Submissions + Tags/Status
- [ ] Week 7 — Filtering
- [ ] Week 8 — CSV Export
- [ ] Week 9 — OpenAPI + Security Audit
- [ ] Week 10 — Tests + Refactor
- [ ] Week 11 — Deployment
- [ ] Week 12 — CV + Interview Prep

## Architecture Decisions

_(will be filled as project progresses)_
