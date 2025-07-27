<?php

namespace App\Doctor\Report\Command\Handler;

use App\Doctor\Report\Command\ReportCommandInterface;
use App\DTO\Report;

class CreateReportHandler implements ReportCommandHandlerInterface
{
    public function handle(ReportCommandInterface $command, Report $input): void
    {
        $command->execute($input);
    }
}
