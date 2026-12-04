<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Editor = 'editor';
    case Reporter = 'reporter';
    case SubEditor = 'sub-editor';
    case Producer = 'producer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Editor => 'News Editor',
            self::Reporter => 'Reporter',
            self::SubEditor => 'Sub-editor',
            self::Producer => 'Producer',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Admin => 'Manage accounts, roles, and system-wide settings.',
            self::Editor => 'Review, approve or reject stories, and decide what goes on air.',
            self::Reporter => 'Write stories, attach media, and submit them for review.',
            self::SubEditor => 'Pick up submitted stories and prepare them for the editor.',
            self::Producer => 'Schedule approved stories and manage what gets published.',
        };
    }
}
