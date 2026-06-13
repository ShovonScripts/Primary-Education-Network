<?php

namespace App\Enums;

enum Specialization: string
{
    case PrimaryEducation = 'primary_education';
    case SecondaryEducation = 'secondary_education';
    case HigherSecondaryEducation = 'higher_secondary_education';
    case TechnicalEducation = 'technical_education';
    case MadrasahEducation = 'madrasah_education';
    case ChildEducation = 'child_education';
    case SpecialEducation = 'special_education';
    case EducationAdministration = 'education_administration';
    case EducationResearch = 'education_research';

    public function label(): string
    {
        return match ($this) {
            self::PrimaryEducation => __('Primary Education'),
            self::SecondaryEducation => __('Secondary Education'),
            self::HigherSecondaryEducation => __('Higher Secondary Education'),
            self::TechnicalEducation => __('Technical Education'),
            self::MadrasahEducation => __('Madrasah Education'),
            self::ChildEducation => __('Child Education'),
            self::SpecialEducation => __('Special Education'),
            self::EducationAdministration => __('Education Administration'),
            self::EducationResearch => __('Education Research'),
        };
    }
}
