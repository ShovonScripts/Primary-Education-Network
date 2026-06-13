<?php

namespace App\Enums;

enum EventStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Cancelled = 'cancelled';
    case Ongoing = 'ongoing';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Draft => __('Draft'),
            self::Published => __('Published'),
            self::Cancelled => __('Cancelled'),
            self::Ongoing => __('Ongoing'),
            self::Completed => __('Completed'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'neutral',
            self::Published => 'success',
            self::Cancelled => 'error',
            self::Ongoing => 'info',
            self::Completed => 'neutral',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Draft => 'edit',
            self::Published => 'check-circle',
            self::Cancelled => 'x-circle',
            self::Ongoing => 'activity',
            self::Completed => 'check',
        };
    }
}
