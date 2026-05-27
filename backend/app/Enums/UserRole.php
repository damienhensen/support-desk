<?php

namespace App\Enums;

enum UserRole: string
{
    case CLIENT = "Client";
    case SUPPORT_AGENT = "Support Agent";
    case ADMIN = "Admin";
}
