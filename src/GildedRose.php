<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const QUALITY_MAX = 50;
    private const QUALITY_MIN = 0;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $item->sellIn -= 1;
            switch (true) {
                case str_contains($item->name, 'Aged Brie'):
                    // Aged Brie logic
                    $item->quality = $this->defaultUpdateQuality($item,1);
                    break;

                case str_contains($item->name, 'Sulfuras'):
                    // Sulfuras never changes
                    break;

                case str_contains($item->name, 'Backstage passes'):
                    // Backstage passes logic
                    $item->quality = $this->backStageUpdateQuality($item);
                    break;

                case str_contains($item->name, 'Conjured'):
                    // Conjured items degrade twice as fast
                    $item->quality = $this->defaultUpdateQuality($item, -2);
                    break;

                default:
                    // Normal items
                    $item->quality = $this->defaultUpdateQuality($item);
                    break;
            }
        }
    }
    private function backStageUpdateQuality($item): int 
    {   
        if ($item->sellIn < 0) {
            return self::QUALITY_MIN; // Quality drops to 0 after concert
        }
        
        $valueAdjustment = match (true) {
            $item->sellIn <= 5 => 3,
            $item->sellIn <= 10 => 2,
            default => 1,
        };
        
        return $this->applyQualityLimits($item->quality + $valueAdjustment);
    }

    private function defaultUpdateQuality($item, $valueAdjustment = -1): int 
    {   
        if($valueAdjustment < 0 && $item->sellIn < 0) {
            $valueAdjustment *= 2;
        }
        return $this->applyQualityLimits(quality: $item->quality + $valueAdjustment);
    }

    private function applyQualityLimits(int $quality): int
    {
        if ($quality < self::QUALITY_MIN) {
            return self::QUALITY_MIN;
        }
        if ($quality > self::QUALITY_MAX) {
            return self::QUALITY_MAX;
        }
        return $quality;
    }
}
