# Filament Admin & API Template

This repository is the starter kit we reuse whenever we need a Filament 4 admin dashboard paired with a Laravel JSON API that can serve web or mobile clients. Use it as the "source of truth" template—clone it, follow the steps below, and then layer on project-specific code.

> **Note:** This README speaks to humans. Automation instructions for LLMs live in `ai.md` and should be referenced whenever generating files like `CLAUDE.md`, `AGENTS.md`, etc.

## What's Included
- **Filament-ready backend:** Composer dependencies, configuration stubs, and helpers tuned for building Filament panels quickly.
- **Consistent JSON APIs:** Every controller extends a shared responder so API payloads, pagination, and error shapes stay uniform.
- **Opinionated conventions:** Helper traits, exception handling, and route scaffolding make sure every project starts the same way.

## Default Customizations in This Template
- `app/Http/Controllers/Controller.php` mixes in `App\Traits\HasJsonResponses`, so every controller can call `$this->format()` for consistent API replies.
- `bootstrap/app.php` registers a global JSON exception renderer that wraps unexpected errors inside `App\Exceptions\JsonException`, keeping API consumers happy even when things go wrong.
- `routes/api.php` ships with a versioned `v1` group so new endpoints drop into a predictable namespace from day one.

These defaults are part of the template—keep them unless you have a strong reason not to.

## Getting Started After Cloning
1. Install PHP dependencies:
   ```bash
   composer install
   ```
2. Copy environment variables and generate an app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Install frontend tooling (needed for Filament assets):
   ```bash
   npm install
   npm run build # or `npm run dev` while developing
   ```
4. Refresh the database so migrations line up with the template:
   ```bash
   php artisan migrate:fresh --seed
   ```
5. Serve the app:
   ```bash
   php artisan serve
   ```

## Working With This Template
- Keep README changes human-friendly; document anything a developer needs before customizing.
- For AI-focused workflows (LLM prompts, doc generation, etc.), keep `ai.md` authoritative and up to date.
- Follow the conventions outlined in `ai.md`, especially regarding enums, queries, actions, and migrations.

Happy building!
