<?php

declare(strict_types=1);

namespace GildedRose;

class Item implements \Stringable
{
    public function __construct(
        public string $name,
        public int $sellIn,
        public int $quality,
        private int $valueAdjustment,
    ) {
    }

    public function __toString(): string
    {
        return (string) "{$this->name}, {$this->sellIn}, {$this->quality}";
    }
    public function decrementExpiryDays(): void
    {
        $this->sellIn -= 1;
    }

    public function updateQualityItem(): void
    {
        $adjustment = $this->valueAdjustment;
        if ($this->sellIn == 0) {
            $adjustment *= 2;
        }
        $this->quality += $adjustment;
        if ($this->quality < 0) {
            $this->quality = 0;
        }
    }
}
