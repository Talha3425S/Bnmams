# Phase 2 setup: newsroom stories and workflow

No new migrations: the Phase 0 tables (`stories`, `story_versions`, `categories`) are used as they are.

## 1. Copy the files into the same paths in your project

New files:

- `app/Models/Story.php`, `StoryVersion.php`, `Category.php`
- `app/Policies/StoryPolicy.php`
- `app/Services/StoryService.php`, `StoryWorkflow.php`
- `app/Exceptions/InvalidStoryTransition.php`
- `app/Console/Commands/PublishDueStories.php`
- `app/Http/Controllers/StoryController.php`, `StoryTransitionController.php`
- `database/factories/StoryFactory.php`
- `database/seeders/CategorySeeder.php`, `DemoStoriesSeeder.php`
- `resources/views/stories/` (index, create, edit, show, _form)
- `resources/views/components/story-status-badge.blade.php`
- `tests/Feature/StoryWorkflowTest.php`

Replace these (they are Phase 1 files with additions):

- `routes/web.php` (adds the story routes)
- `app/Http/Controllers/DashboardController.php` (cards now link to the story lists)
- `resources/views/dashboards/role.blade.php` (cards can carry filters)
- `resources/views/layouts/navigation.blade.php` (adds the "Stories" link)
- `database/seeders/DatabaseSeeder.php` (adds categories and demo stories)

## 2. One small edit: schedule the publisher

Open `routes/console.php` and add:

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('stories:publish-due')->everyMinute();
```

(The `use` line goes at the top with the other imports.)

Optional: set `APP_TIMEZONE` in `.env` to your own timezone (it defaults to UTC),
so the scheduling box and "published at" times match your clock.

## 3. Run it

```powershell
php artisan optimize:clear
php artisan db:seed
npm run build
php artisan test
```

To try it by hand, run these in separate terminals (MySQL must be running):

```powershell
npm run dev
php artisan serve
php artisan schedule:work
```

Demo accounts (password `password`): admin@, editor@, reporter@, subeditor@, producer@ `bnmams.test`.
Suggested walk-through: reporter writes a story and submits it, sub-editor picks it up,
editor approves, producer schedules it for a minute from now and watches it publish.

## 4. Commit

```powershell
git add .
git commit -m "feat: phase 2 newsroom stories, review workflow, versions, scheduling"
git tag v0.2-workflow
```
