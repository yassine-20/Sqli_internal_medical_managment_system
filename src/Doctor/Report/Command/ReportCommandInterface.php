<?php

namespace App\Doctor\Report\Command;

use App\DTO\Report;

interface ReportCommandInterface
{
    public function execute(Report $input): void;
}
