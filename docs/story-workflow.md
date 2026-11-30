# Story Workflow

The single source of truth for transitions is `App\Enums\StoryStatus::allowedTransitions()`.

```mermaid
stateDiagram-v2
    [*] --> Draft
    Draft --> Submitted: reporter submits
    Submitted --> InReview: editor picks up
    InReview --> Approved: editor approves
    InReview --> Rejected: editor rejects (reason required)
    Rejected --> Draft: reporter revises
    Approved --> Scheduled: producer schedules
    Approved --> Published: publish now / breaking news
    Scheduled --> Published: scheduled time reached
    Published --> Archived
    Archived --> [*]
```

## Who may trigger what (enforced with policies in Phase 1-2)

| Transition | Role |
|---|---|
| Draft → Submitted | Reporter (own stories) |
| Submitted → In Review | Editor, Sub-editor |
| In Review → Approved / Rejected | Editor |
| Rejected → Draft | Reporter (own stories) |
| Approved → Scheduled / Published | Producer, Editor |
| Published → Archived | Admin, Editor |

Every transition writes an `audit_logs` row (Phase 3).
