# Database Design (ERD)

```mermaid
erDiagram
    USERS ||--o{ STORIES : "reports"
    USERS ||--o{ STORIES : "reviews (editor)"
    CATEGORIES ||--o{ STORIES : groups
    STORIES ||--o{ STORY_VERSIONS : "has history"
    USERS ||--o{ STORY_VERSIONS : "edited by"
    USERS ||--o{ ASSETS : uploads
    CATEGORIES ||--o{ ASSETS : classifies
    ASSETS }o--o{ TAGS : "asset_tag"
    ASSETS }o--o{ STORIES : "asset_story"
    ASSETS ||--o{ ASSET_ACCESS_LOGS : tracked
    USERS ||--o{ ASSET_ACCESS_LOGS : performs
    USERS ||--o{ AUDIT_LOGS : "acts in"

    USERS {
        bigint id PK
        string name
        string email
        boolean is_active
    }
    STORIES {
        bigint id PK
        bigint reporter_id FK
        bigint editor_id FK
        bigint category_id FK
        string title
        string status
        boolean is_breaking
        timestamp published_at
    }
    STORY_VERSIONS {
        bigint id PK
        bigint story_id FK
        int version_number
        longtext body
    }
    ASSETS {
        bigint id PK
        bigint uploaded_by FK
        string type
        string path
        string mime_type
        bigint size_bytes
        char checksum_sha256
        boolean is_archived
    }
    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string event
        string auditable_type
        bigint auditable_id
        json old_values
        json new_values
    }
```

## Notes

- **Roles and permissions** (Admin, Editor, Reporter, Sub-editor, Producer) are added in Phase 1 with `spatie/laravel-permission`, so they are not in this diagram yet.
- **Notifications** use Laravel's built-in `notifications` table (`php artisan make:notifications-table`) in Phase 5.
- `audit_logs` is polymorphic (`auditable_type` / `auditable_id`), so it covers stories, assets, and users with one table.
- Files live on a private disk. The database stores only the path, MIME type, size, and a SHA-256 checksum.
