<?php

namespace App\Enums;

enum OrganizationSize: string
{
    case ONE_TO_TEN = "1-10";
    case ELEVEN_TO_FIFTY = "11-50";
    case FIFTY_ONE_TO_TWO_HUNDRED = "51-200";
    case TWO_HUNDRED_ONE_TO_FIVE_HUNDRED = "201-500";
    case FIVE_HUNDRED_ONE_TO_ONE_THOUSAND = "501-1000";
    case ONE_THOUSAND_PLUS = "1000+";
    case UNKNOWN = "Unknown";
}
