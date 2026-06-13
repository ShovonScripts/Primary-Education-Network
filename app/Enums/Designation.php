<?php

namespace App\Enums;

enum Designation: string
{
    case AssistantTeacher = 'assistant_teacher';
    case HeadTeacher = 'head_teacher';
    case AssistantHeadTeacher = 'assistant_head_teacher';
    case Lecturer = 'lecturer';
    case AssociateProfessor = 'associate_professor';
    case Professor = 'professor';
    case Student = 'student';
    case Guardian = 'guardian';
    case Superintendent = 'superintendent';
    case UpazilaEducationOfficer = 'upazila_education_officer';
    case DistrictEducationOfficer = 'district_education_officer';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::AssistantTeacher => __('Assistant Teacher'),
            self::HeadTeacher => __('Head Teacher'),
            self::AssistantHeadTeacher => __('Assistant Head Teacher'),
            self::Lecturer => __('Lecturer'),
            self::AssociateProfessor => __('Associate Professor'),
            self::Professor => __('Professor'),
            self::Student => __('Student'),
            self::Guardian => __('Guardian'),
            self::Superintendent => __('Superintendent'),
            self::UpazilaEducationOfficer => __('Upazila Education Officer'),
            self::DistrictEducationOfficer => __('District Education Officer'),
            self::Other => __('Other'),
        };
    }
}
