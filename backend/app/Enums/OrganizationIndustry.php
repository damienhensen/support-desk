<?php

namespace App\Enums;

enum OrganizationIndustry: string
{
    case TECHNOLOGY = "Technology";
    case HEALTHCARE = "Healthcare";
    case FINANCE = "Finance";
    case EDUCATION = "Education";
    case RETAIL = "Retail";
    case MANUFACTURING = "Manufacturing";
    case CONSTRUCTION = "Construction";
    case HOSPITALITY = "Hospitality";
    case GOVERNMENT = "Government / Public Sector";
    case NONPROFIT = "Nonprofit";
    case PROFESSIONAL = "Professional Services";
    case LOGISTICS = "Logistics / Transportation";
    case REALESTATE = "Real Estate";
    case MEDIA = "Media Entertainment";
    case OTHER = "Other";
    case UNKNOWN = "Unknown";
}
