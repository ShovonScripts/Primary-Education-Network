<?php

namespace App\Enums;

enum ActivityType: string
{
    case Created = 'created';
    case Updated = 'updated';
    case Deleted = 'deleted';
    case OpinionSubmitted = 'opinion_submitted';
    case OpinionApproved = 'opinion_approved';
    case OpinionRejected = 'opinion_rejected';
    case OpinionPublished = 'opinion_published';
    case CommentAdded = 'comment_added';
    case Liked = 'liked';
    case UserRegistered = 'user_registered';
    case ProfileUpdated = 'profile_updated';
    case StatusChanged = 'status_changed';
    case EventCreated = 'event_created';
    case EventPublished = 'event_published';
    case EventCancelled = 'event_cancelled';
    case EventRegistered = 'event_registered';
    case EventUnregistered = 'event_unregistered';
    case ResourceUploaded = 'resource_uploaded';
    case ResourceDownloaded = 'resource_downloaded';
    case ResourcePublished = 'resource_published';

    public function label(): string
    {
        return match ($this) {
            self::Created => __('Created'),
            self::Updated => __('Updated'),
            self::Deleted => __('Deleted'),
            self::OpinionSubmitted => __('Opinion Submitted'),
            self::OpinionApproved => __('Opinion Approved'),
            self::OpinionRejected => __('Opinion Rejected'),
            self::OpinionPublished => __('Opinion Published'),
            self::CommentAdded => __('Comment Added'),
            self::Liked => __('Liked'),
            self::UserRegistered => __('New Member Registered'),
            self::ProfileUpdated => __('Profile Updated'),
            self::StatusChanged => __('Status Changed'),
            self::EventCreated => __('Event Created'),
            self::EventPublished => __('Event Published'),
            self::EventCancelled => __('Event Cancelled'),
            self::EventRegistered => __('Registered for Event'),
            self::EventUnregistered => __('Unregistered from Event'),
            self::ResourceUploaded => __('Resource Uploaded'),
            self::ResourceDownloaded => __('Resource Downloaded'),
            self::ResourcePublished => __('Resource Published'),
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Created => 'plus-circle',
            self::Updated => 'edit',
            self::Deleted => 'trash-2',
            self::OpinionSubmitted => 'send',
            self::OpinionApproved => 'check-circle',
            self::OpinionRejected => 'x-circle',
            self::OpinionPublished => 'globe',
            self::CommentAdded => 'message-square',
            self::Liked => 'thumbs-up',
            self::UserRegistered => 'user-plus',
            self::ProfileUpdated => 'user',
            self::StatusChanged => 'refresh-cw',
            self::EventCreated => 'calendar',
            self::EventPublished => 'calendar',
            self::EventCancelled => 'x-octagon',
            self::EventRegistered => 'user-check',
            self::EventUnregistered => 'user-x',
            self::ResourceUploaded => 'upload-cloud',
            self::ResourceDownloaded => 'download-cloud',
            self::ResourcePublished => 'globe',
        };
    }
}
