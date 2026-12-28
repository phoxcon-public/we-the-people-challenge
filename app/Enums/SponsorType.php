<?php

namespace App\Enums;

enum SponsorType: string
{
    case COMMUNITY_PARTNERS = 'community';
    case IMPACT_SPONSORS = 'impact';
    case STRATEGIC_PARTNERS = 'strategic';

    public function label(): string
    {
        return match ($this) {
            self::COMMUNITY_PARTNERS => 'Community Partners',
            self::IMPACT_SPONSORS => 'Impact Sponsors',
            self::STRATEGIC_PARTNERS => 'Strategic Partners',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::COMMUNITY_PARTNERS => 'groups',
            self::IMPACT_SPONSORS => 'verified',
            self::STRATEGIC_PARTNERS => 'star',
        };
    }
}
