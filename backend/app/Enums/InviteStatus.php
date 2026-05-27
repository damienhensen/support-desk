<?php

namespace App\Enums;

enum InviteStatus: string
{
    case PENDING = "Pending";
    case SENT = "Sent";
    case ACCEPTED = "Accepted";
}
