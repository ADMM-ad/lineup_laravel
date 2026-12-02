<?php

namespace App\Enums;

enum FormationTemplate: string
{
    case F_4_3_3 = '4-3-3';
    case F_4_2_1_3 = '4-2-1-3';
    case F_4_2_2_2 = '4-2-2-2';
    case F_3_2_3_2 = '3-2-3-2';

    /**
     * Generate exactly 11 initial tactical slots with normalized coordinates (0.0000 - 1.0000).
     *
     * @return list<array{slot_index: int, position_code: PositionCode, x: string, y: string}>
     */
    public function initialSlots(): array
    {
        return match ($this) {
            self::F_4_3_3 => [
                ['slot_index' => 1, 'position_code' => PositionCode::GK, 'x' => '0.5000', 'y' => '0.9000'],
                ['slot_index' => 2, 'position_code' => PositionCode::LB, 'x' => '0.1600', 'y' => '0.7300'],
                ['slot_index' => 3, 'position_code' => PositionCode::LCB, 'x' => '0.3800', 'y' => '0.7600'],
                ['slot_index' => 4, 'position_code' => PositionCode::RCB, 'x' => '0.6200', 'y' => '0.7600'],
                ['slot_index' => 5, 'position_code' => PositionCode::RB, 'x' => '0.8400', 'y' => '0.7300'],
                ['slot_index' => 6, 'position_code' => PositionCode::DMF, 'x' => '0.5000', 'y' => '0.5600'],
                ['slot_index' => 7, 'position_code' => PositionCode::CMF, 'x' => '0.3000', 'y' => '0.4600'],
                ['slot_index' => 8, 'position_code' => PositionCode::CMF, 'x' => '0.7000', 'y' => '0.4600'],
                ['slot_index' => 9, 'position_code' => PositionCode::LWF, 'x' => '0.1800', 'y' => '0.2200'],
                ['slot_index' => 10, 'position_code' => PositionCode::CF, 'x' => '0.5000', 'y' => '0.1500'],
                ['slot_index' => 11, 'position_code' => PositionCode::RWF, 'x' => '0.8200', 'y' => '0.2200'],
            ],
            self::F_4_2_1_3 => [
                ['slot_index' => 1, 'position_code' => PositionCode::GK, 'x' => '0.5000', 'y' => '0.9000'],
                ['slot_index' => 2, 'position_code' => PositionCode::LB, 'x' => '0.1600', 'y' => '0.7300'],
                ['slot_index' => 3, 'position_code' => PositionCode::LCB, 'x' => '0.3800', 'y' => '0.7600'],
                ['slot_index' => 4, 'position_code' => PositionCode::RCB, 'x' => '0.6200', 'y' => '0.7600'],
                ['slot_index' => 5, 'position_code' => PositionCode::RB, 'x' => '0.8400', 'y' => '0.7300'],
                ['slot_index' => 6, 'position_code' => PositionCode::DMF, 'x' => '0.3600', 'y' => '0.5600'],
                ['slot_index' => 7, 'position_code' => PositionCode::DMF, 'x' => '0.6400', 'y' => '0.5600'],
                ['slot_index' => 8, 'position_code' => PositionCode::AMF, 'x' => '0.5000', 'y' => '0.3800'],
                ['slot_index' => 9, 'position_code' => PositionCode::LWF, 'x' => '0.1800', 'y' => '0.2200'],
                ['slot_index' => 10, 'position_code' => PositionCode::CF, 'x' => '0.5000', 'y' => '0.1500'],
                ['slot_index' => 11, 'position_code' => PositionCode::RWF, 'x' => '0.8200', 'y' => '0.2200'],
            ],
            self::F_4_2_2_2 => [
                ['slot_index' => 1, 'position_code' => PositionCode::GK, 'x' => '0.5000', 'y' => '0.9000'],
                ['slot_index' => 2, 'position_code' => PositionCode::LB, 'x' => '0.1600', 'y' => '0.7300'],
                ['slot_index' => 3, 'position_code' => PositionCode::LCB, 'x' => '0.3800', 'y' => '0.7600'],
                ['slot_index' => 4, 'position_code' => PositionCode::RCB, 'x' => '0.6200', 'y' => '0.7600'],
                ['slot_index' => 5, 'position_code' => PositionCode::RB, 'x' => '0.8400', 'y' => '0.7300'],
                ['slot_index' => 6, 'position_code' => PositionCode::DMF, 'x' => '0.3600', 'y' => '0.5600'],
                ['slot_index' => 7, 'position_code' => PositionCode::DMF, 'x' => '0.6400', 'y' => '0.5600'],
                ['slot_index' => 8, 'position_code' => PositionCode::AMF, 'x' => '0.2800', 'y' => '0.3700'],
                ['slot_index' => 9, 'position_code' => PositionCode::AMF, 'x' => '0.7200', 'y' => '0.3700'],
                ['slot_index' => 10, 'position_code' => PositionCode::CF, 'x' => '0.3800', 'y' => '0.1700'],
                ['slot_index' => 11, 'position_code' => PositionCode::CF, 'x' => '0.6200', 'y' => '0.1700'],
            ],
            self::F_3_2_3_2 => [
                ['slot_index' => 1, 'position_code' => PositionCode::GK, 'x' => '0.5000', 'y' => '0.9000'],
                ['slot_index' => 2, 'position_code' => PositionCode::LCB, 'x' => '0.2600', 'y' => '0.7500'],
                ['slot_index' => 3, 'position_code' => PositionCode::LCB, 'x' => '0.5000', 'y' => '0.7600'],
                ['slot_index' => 4, 'position_code' => PositionCode::RCB, 'x' => '0.7400', 'y' => '0.7500'],
                ['slot_index' => 5, 'position_code' => PositionCode::DMF, 'x' => '0.3600', 'y' => '0.5600'],
                ['slot_index' => 6, 'position_code' => PositionCode::DMF, 'x' => '0.6400', 'y' => '0.5600'],
                ['slot_index' => 7, 'position_code' => PositionCode::LMF, 'x' => '0.1600', 'y' => '0.4000'],
                ['slot_index' => 8, 'position_code' => PositionCode::AMF, 'x' => '0.5000', 'y' => '0.3800'],
                ['slot_index' => 9, 'position_code' => PositionCode::RMF, 'x' => '0.8400', 'y' => '0.4000'],
                ['slot_index' => 10, 'position_code' => PositionCode::CF, 'x' => '0.3800', 'y' => '0.1700'],
                ['slot_index' => 11, 'position_code' => PositionCode::CF, 'x' => '0.6200', 'y' => '0.1700'],
            ],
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
