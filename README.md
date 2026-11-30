# BNMAMS: Broadcast Newsroom & Media Asset Management System

A Laravel + MySQL demo platform for a TV newsroom: story workflow, media archive, and a full editorial audit trail.

> Independent demonstration project. All news and media data are dummy data.

## Status

- [x] Phase 0: Design and schema foundation
- [ ] Phase 1: Auth and role-based access
- [ ] Phase 2: Newsroom management
- [ ] Phase 3: Editorial audit trail
- [ ] Phase 4: Media asset management
- [ ] Phase 5: Notifications and real-time
- [ ] Phase 6: Security hardening
- [ ] Phase 7: Stretch modules
- [ ] Phase 8: Tests, deployment, docs

## Stack

Laravel, MySQL, Blade + Bootstrap, Redis (queues), PHPUnit, Docker.

## Docs

- [Database design](docs/erd.md)
- [Story workflow](docs/story-workflow.md)

## Local setup

```powershell
composer install
copy .env.example .env
php artisan key:generate
# set DB_* values in .env, then:
php artisan migrate
php artisan test
```
