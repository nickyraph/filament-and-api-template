# AI Implementation Guide (Filament Admin & API Template)

Use this document whenever you ask an LLM (Claude, GPT, etc.) to work on projects cloned from this template. It contains the authoritative conventions; if anything conflicts with the repository, update both the code and this file. The human-facing overview now lives in `README.md`—skim it for context, then follow the rules below exactly.

---

## 1. Non-Negotiable Rules
- **Never create migrations to tweak existing schemas.** Always edit the original migration and then run `php artisan migrate:fresh --seed` (or whatever reset command the task specifies).
- Mass assignment is globally disabled via `Model::unguard()`. Do **not** add `$fillable` to models.
- Every Eloquent call must start with `Model::query()` (e.g., `User::query()->first()`), no static shortcuts.
- Keep implementations small, clear, and pragmatic. Favor actions or dedicated classes for repeatable logic.
- Do **not** introduce tests or run linters unless explicitly instructed.

---

## 2. JSON-First APIs
- All controllers extend `App\Http\Controllers\Controller`, which mixes in `HasJsonResponses`. Use `$this->format(message, data, errors, status)` for responses.
- Pagination data must follow the helper’s structure (`currentPage`, `lastPage`, `perPage`, `total`, `links`).
- `bootstrap/app.php` decorates exceptions to return JSON. When throwing domain errors, prefer `App\Exceptions\JsonException` so the handler can format payloads predictably.

---

## 3. Data Modeling & Migrations
- Prefer relational tables/pivots over JSON columns when modeling associations.
- Use string-backed enums when persisting status-like values; store the enum string in the database column.
- After editing a migration, immediately refresh the database with `php artisan migrate:fresh --seed` (unless the task explicitly says otherwise).
- When altering schema, keep the migration file ordering intact so downstream projects stay in sync with this template.

---

## 4. Enums & Filament 4 Helpers
Implement enums that satisfy Filament’s helper contracts whenever statuses appear in the UI.

```php
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum PaymentStatus: string implements HasColor, HasIcon, HasLabel
{
    case Pending = 'pending';
    case Successful = 'successful';
    case Failed = 'failed';
    case Cancelled = 'cancelled';

    public function getLabel(): string { /* ... */ }
    public function getColor(): string|array|null { /* ... */ }
    public function getIcon(): ?string { /* ... */ }
}
```

Use enums directly inside Filament components:

```php
BadgeColumn::make('status')
    ->label('Status')
    ->formatStateUsing(fn ($state) => PaymentStatus::from($state)->getLabel())
    ->color(fn ($state) => PaymentStatus::from($state)->getColor())
    ->icon(fn ($state) => PaymentStatus::from($state)->getIcon());
```

---

## 5. Laravel Boost & MCps
- Install and configure Laravel Boost via Artisan commands:
  ```bash
  php artisan boost:install
  php artisan vendor:publish --tag=boost-config
  php artisan cache:clear && php artisan config:clear
  ```
- Confirm the correct documentation version for Boost/MCps (`https://<docs-domain>/v<version>/`).
- Troubleshoot MCps visibility by clearing caches and ensuring middleware/guards aren’t hiding routes (`php artisan optimize:clear` then `php artisan config:cache`).

---

## 6. Actions for Shared Logic
Generate actions for any reusable workflow:

```bash
php artisan make:action ProcessPaymentAction
```

Keep actions focused and idempotent when possible.

---

## 7. Documentation & Tracking
- Update `AGENTS.md` (and other LLM-facing docs like `CLAUDE.md`) with every significant change: new resources, enums, actions, schema edits, Boost/MCps adjustments, or deliberate deviations from these guidelines.
- Log entries with timestamps and concise bullet lists of what changed.

Example entry:
```markdown
## 2025-10-24
- Added PaymentStatus enum (string-backed) with Filament helper contracts.
- Enforced `Model::query()` usage across payment logic.
- Refreshed DB after migration edits.
```

---

## 8. Quick Checklist Before Finishing a Task
- [ ] Queries use `Model::query()`
- [ ] No models define `$fillable`
- [ ] JSON responses flow through `HasJsonResponses`
- [ ] Enum-backed statuses implement Filament contracts
- [ ] Shared workflows extracted to actions
- [ ] Relationship tables preferred over JSON columns
- [ ] No patch migrations created; DB refreshed after edits
- [ ] Boost/MCps configured & documented
- [ ] `AGENTS.md` (and other LLM docs) updated
- [ ] No unsolicited tests or linting changes

Follow this list and the resulting projects will align perfectly with the template.
