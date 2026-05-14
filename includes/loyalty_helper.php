<?php
// includes/loyalty_helper.php

function get_loyalty_tier($points) {
    if ($points >= 5000) return ['name' => 'ELITE', 'color' => '#f59e0b', 'bg' => 'rgba(245, 158, 11, 0.1)', 'icon' => 'fa-crown'];
    if ($points >= 2500) return ['name' => 'PLATINUM', 'color' => '#94a3b8', 'bg' => 'rgba(148, 163, 184, 0.1)', 'icon' => 'fa-gem'];
    if ($points >= 1000) return ['name' => 'GOLD', 'color' => '#fbbf24', 'bg' => 'rgba(251, 191, 36, 0.1)', 'icon' => 'fa-award'];
    if ($points >= 500) return ['name' => 'SILVER', 'color' => '#64748b', 'bg' => 'rgba(100, 116, 139, 0.1)', 'icon' => 'fa-medal'];
    return ['name' => 'BRONZE', 'color' => '#92400e', 'bg' => 'rgba(146, 64, 14, 0.1)', 'icon' => 'fa-shield-halved'];
}

function get_next_tier_progress($points) {
    $tiers = [
        ['name' => 'SILVER', 'min' => 500],
        ['name' => 'GOLD', 'min' => 1000],
        ['name' => 'PLATINUM', 'min' => 2500],
        ['name' => 'ELITE', 'min' => 5000],
    ];
    
    foreach ($tiers as $tier) {
        if ($points < $tier['min']) {
            $prev_min = 0;
            // Find current tier min
            if ($tier['name'] == 'SILVER') $prev_min = 0;
            elseif ($tier['name'] == 'GOLD') $prev_min = 500;
            elseif ($tier['name'] == 'PLATINUM') $prev_min = 1000;
            elseif ($tier['name'] == 'ELITE') $prev_min = 2500;
            
            $range = $tier['min'] - $prev_min;
            $current = $points - $prev_min;
            $percent = min(100, max(0, ($current / $range) * 100));
            
            return [
                'next_tier' => $tier['name'],
                'points_needed' => $tier['min'] - $points,
                'percent' => round($percent)
            ];
        }
    }
    
    return ['next_tier' => 'MAXED', 'points_needed' => 0, 'percent' => 100];
}
