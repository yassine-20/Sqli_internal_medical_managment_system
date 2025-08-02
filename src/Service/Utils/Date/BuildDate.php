<?php

declare(strict_types=1);

namespace App\Service\Utils\Date;

class BuildDate
{
    public function buildDatetimeFrom(\DateTime $baseDay, \DateTime $time): \DateTime
    {
        return \DateTime::createFromFormat(
            'Y-m-d H:i',
            $baseDay->format('Y-m-d').' '.$time->format('H:i'),
        );
    }
}
