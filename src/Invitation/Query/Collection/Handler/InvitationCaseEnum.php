<?php

namespace App\Invitation\Query\Collection\Handler;

enum InvitationCaseEnum: string
{
    case PENDING = 'pending';

    case CONFIRMED = 'confirmed';

    case WAITING_DOCTOR_CONFIRMATION = 'waiting_doctor_confirmation';
}
