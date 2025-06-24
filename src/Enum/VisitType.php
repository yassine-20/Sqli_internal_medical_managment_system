<?php

namespace App\Enum;

enum VisitType: string
{
    case Annual = 'annual';
    case Spontaneous = 'spontaneous';
    case Hiring = 'hiring';
    case ProlongedAbsence = 'prolonged_absence';
    case Maternity = 'maternity';
    case WorkAccident = 'work_accident';

    public function label(): string
    {
        return match ($this) {
            self::Annual => 'Visite annuelle',
            self::Spontaneous => 'Visite spontanée',
            self::Hiring => 'Visite dembauche',
            self::ProlongedAbsence => 'Absence prolongée',
            self::Maternity => 'Congé maternité',
            self::WorkAccident => 'Accident de travail',
        };
    }

    public static function choices(): array
    {
        return array_combine(
            array_map(fn (self $type) => $type->label(), self::cases()),
            array_map(fn (self $type) => $type->value, self::cases())
        );
    }

}
