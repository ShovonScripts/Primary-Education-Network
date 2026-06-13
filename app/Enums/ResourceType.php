<?php

namespace App\Enums;

enum ResourceType: string
{
    case PDF = 'pdf';
    case DOCX = 'docx';
    case PPTX = 'pptx';
    case XLSX = 'xlsx';
    case Image = 'image';
    case ZIP = 'zip';
    case Video = 'video';

    public function label(): string
    {
        return match ($this) {
            self::PDF => 'PDF',
            self::DOCX => 'DOCX',
            self::PPTX => 'PPTX',
            self::XLSX => 'XLSX',
            self::Image => __('Image'),
            self::ZIP => 'ZIP',
            self::Video => __('Video Link'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PDF => 'error',
            self::DOCX => 'info',
            self::PPTX => 'warning',
            self::XLSX => 'success',
            self::Image => 'neutral',
            self::ZIP => 'neutral',
            self::Video => 'info',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::PDF => 'file-text',
            self::DOCX => 'file',
            self::PPTX => 'monitor',
            self::XLSX => 'grid',
            self::Image => 'image',
            self::ZIP => 'archive',
            self::Video => 'video',
        };
    }

    public function mimes(): string
    {
        return match ($this) {
            self::PDF => 'pdf',
            self::DOCX => 'docx',
            self::PPTX => 'pptx',
            self::XLSX => 'xlsx',
            self::Image => 'jpeg,png,jpg,gif,webp',
            self::ZIP => 'zip',
            self::Video => '',
        };
    }

    public function maxSize(): int
    {
        return match ($this) {
            self::PDF => 20480,
            self::DOCX => 10240,
            self::PPTX => 20480,
            self::XLSX => 10240,
            self::Image => 5120,
            self::ZIP => 51200,
            self::Video => 0,
        };
    }
}
