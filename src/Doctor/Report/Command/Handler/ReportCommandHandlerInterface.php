<?php

namespace App\Doctor\Report\Command\Handler;

use App\Doctor\Report\Command\ReportCommandInterface;
use App\DTO\Report;

interface ReportCommandHandlerInterface
{
    public function handle(ReportCommandInterface $command, Report $input): void;
}
