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
            self::Annual => 'VISITE ANNUELLE',
            self::Spontaneous => 'VISITE SPONTANÉE',
            self::Hiring => 'VISITE D\'EMBAUCHE',
            self::ProlongedAbsence => 'ABSENCE PROLONGÉE',
            self::Maternity => 'CONGÉ MATERNITÉ',
            self::WorkAccident => 'ACCIDENT DE TRAVAIL',
        };
    }

    public static function choices(): array
    {
        return array_combine(
            array_map(fn (self $type) => $type->label(), self::cases()),
            array_map(fn (self $type) => $type->value, self::cases())
        );
    }

    public static function valueFromLabel(string $label): ?string
    {
        $choices = self::choices();

        return $choices[$label] ?? null;
    }

    public function color(): string
    {
        return match ($this) {
            self::Annual => '#16232E',
            self::Spontaneous => '#BDA523',
            self::Hiring => '#CC8D1A',
            self::ProlongedAbsence => '#164C45',
            self::Maternity => '#E3C75F',
            self::WorkAccident => '#0593A2',
        };
    }
}
