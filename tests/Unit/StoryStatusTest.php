<?php

namespace Tests\Unit;

use App\Enums\StoryStatus;
use PHPUnit\Framework\TestCase;

class StoryStatusTest extends TestCase
{
    public function test_happy_path_from_draft_to_archived(): void
    {
        $path = [
            StoryStatus::Draft,
            StoryStatus::Submitted,
            StoryStatus::InReview,
            StoryStatus::Approved,
            StoryStatus::Scheduled,
            StoryStatus::Published,
            StoryStatus::Archived,
        ];

        for ($i = 0; $i < count($path) - 1; $i++) {
            $this->assertTrue(
                $path[$i]->canTransitionTo($path[$i + 1]),
                "{$path[$i]->value} should move to {$path[$i + 1]->value}"
            );
        }
    }

    public function test_review_cannot_be_skipped(): void
    {
        $this->assertFalse(StoryStatus::Draft->canTransitionTo(StoryStatus::Approved));
        $this->assertFalse(StoryStatus::Submitted->canTransitionTo(StoryStatus::Published));
    }

    public function test_rejected_story_goes_back_to_draft_only(): void
    {
        $this->assertSame([StoryStatus::Draft], StoryStatus::Rejected->allowedTransitions());
    }

    public function test_breaking_news_can_publish_straight_from_approved(): void
    {
        $this->assertTrue(StoryStatus::Approved->canTransitionTo(StoryStatus::Published));
    }

    public function test_archived_is_terminal_and_nothing_else_is(): void
    {
        foreach (StoryStatus::cases() as $status) {
            $this->assertSame(
                $status === StoryStatus::Archived,
                $status->isTerminal(),
                "{$status->value} terminal state is wrong"
            );
        }
    }

    public function test_no_status_can_transition_to_itself(): void
    {
        foreach (StoryStatus::cases() as $status) {
            $this->assertFalse($status->canTransitionTo($status));
        }
    }
}
