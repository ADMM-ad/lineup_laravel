<?php

namespace App\Enums;

enum PositionCode: string
{
    case GK = 'GK';
    case CB = 'CB';
    case LCB = 'LCB';
    case RCB = 'RCB';
    case LB = 'LB';
    case RB = 'RB';
    case DMF = 'DMF';
    case CMF = 'CMF';
    case LMF = 'LMF';
    case RMF = 'RMF';
    case AMF = 'AMF';
    case LWF = 'LWF';
    case RWF = 'RWF';
    case SS = 'SS';
    case CF = 'CF';

    /**
     * Get the tactical zone for this position.
     */
    public function zone(): string
    {
        return match ($this) {
            self::GK => 'goalkeeper',
            self::CB, self::LCB, self::RCB, self::LB, self::RB => 'defender',
            self::DMF, self::CMF, self::LMF, self::RMF, self::AMF => 'midfielder',
            self::LWF, self::RWF, self::SS, self::CF => 'forward',
        };
    }

    /**
     * Get the strict hex color tokens from the design system.
     *
     * @return array{background: string, text: string}
     */
    public function colors(): array
    {
        return match ($this->zone()) {
            'goalkeeper' => ['background' => '#FACC15', 'text' => '#0F172A'],
            'defender' => ['background' => '#3B82F6', 'text' => '#FFFFFF'],
            'midfielder' => ['background' => '#22C55E', 'text' => '#0F172A'],
            'forward' => ['background' => '#EF4444', 'text' => '#FFFFFF'],
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
