<?php

namespace App\Support;

use Filament\Support\Colors\Color;

/**
 * Per-panel primary colour for each interface version.
 *
 * Desktop keeps the role identity documented in docs/AQAR_COLOR_SYSTEM_AR.md;
 * the mobile version shifts every role to a neighbouring hue so the two
 * interfaces are visibly distinct while roles stay distinguishable from each
 * other inside each version.
 */
class PanelPalette
{
    /** @var array<string, array{0: array, 1: array}> [desktop, mobile] */
    private const MAP = [
        'admin'      => [Color::Indigo, Color::Violet],
        'staff'      => [Color::Sky, Color::Cyan],
        'agent'      => [Color::Teal, Color::Emerald],
        'landlord'   => [Color::Violet, Color::Purple],
        'tenant'     => [Color::Emerald, Color::Lime],
        'buyer'      => [Color::Blue, Color::Sky],
        'seller'     => [Color::Amber, Color::Yellow],
        'contractor' => [Color::Orange, Color::Rose],
        'app'        => [Color::Fuchsia, Color::Pink],
    ];

    public static function primary(string $panel): array
    {
        $pair = self::MAP[$panel] ?? [Color::Blue, Color::Cyan];

        return UiMode::isMobile() ? $pair[1] : $pair[0];
    }
}
