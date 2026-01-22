<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    // Normal Items Tests
    public function testNormalItemDecreasesQualityByOne(): void
    {
        $items = [new Item('Normal Item', 10, 20)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(19, $items[0]->quality);
        $this->assertSame(9, $items[0]->sellIn);
    }

    public function testNormalItemDecreasesQualityTwiceAsFastAfterSellIn(): void
    {
        $items = [new Item('Normal Item', 0, quality: 20)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(18, $items[0]->quality); //
        $this->assertSame(-1, $items[0]->sellIn);
    }

    public function testNormalItemQualityNeverNegative(): void
    {
        $items = [new Item('Normal Item', 5, 0)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(0, $items[0]->quality);
    }

    // Aged Brie Tests
    public function testAgedBrieIncreasesQuality(): void
    {
        $items = [new Item('Aged Brie', 10, 20)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(21, $items[0]->quality);
        $this->assertSame(9, $items[0]->sellIn);
    }

    public function testAgedBrieIncreasesQualityFasterAfterSellIn(): void
    {
        $items = [new Item('Aged Brie', 0, 20)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(21, $items[0]->quality); // +2 because sellIn was 0
    }

    public function testAgedBrieQualityNeverExceedsFifty(): void
    {
        $items = [new Item('Aged Brie', 10, 50)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(50, $items[0]->quality);
    }

    // Sulfuras Tests
    public function testSulfurasNeverChanges(): void
    {
        $items = [new Item('Sulfuras, Hand of Ragnaros', 10, 80)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(80, $items[0]->quality);
        $this->assertSame(9, $items[0]->sellIn); // SellIn still decrements
    }

    public function testSulfurasWithAnySellIn(): void
    {
        $items = [new Item('Sulfuras', -1, 80)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(80, $items[0]->quality);
    }

    // Backstage Passes Tests
    public function testBackstagePassesIncreasesQualityByOneWhenMoreThanTenDays(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(21, $items[0]->quality);
    }

    public function testBackstagePassesIncreasesQualityByTwoWhenTenDaysOrLess(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 10, 20)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(22, $items[0]->quality);
    }

    public function testBackstagePassesIncreasesQualityByThreeWhenFiveDaysOrLess(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 5, 20)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(23, $items[0]->quality);
    }

    public function testBackstagePassesQualityDropsToZeroAfterConcert(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 0, 20)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(0, $items[0]->quality);
    }

    public function testBackstagePassesQualityNeverExceedsFifty(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(50, $items[0]->quality);
    }

    // Conjured Items Tests
    public function testConjuredItemDecreasesQualityTwiceAsFast(): void
    {
        $items = [new Item('Conjured Mana Cake', 10, 20)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(18, $items[0]->quality); // -2
        $this->assertSame(9, $items[0]->sellIn);
    }

    public function testConjuredItemDecreasesQualityFourTimesAfterSellIn(): void
    {
        $items = [new Item('Conjured Mana Cake', 0, 20)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(16, $items[0]->quality); // -4 (doubled -2)
    }

    public function testConjuredItemQualityNeverNegative(): void
    {
        $items = [new Item('Conjured Sword', 5, 1)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(0, $items[0]->quality);
    }

    // Multiple Items Test
    public function testMultipleItemsUpdateCorrectly(): void
    {
        $items = [
            new Item('Normal Item', 10, 20),
            new Item('Aged Brie', 5, 10),
            new Item('Sulfuras', 0, 80),
            new Item('Backstage passes', 5, 20),
            new Item('Conjured Item', 10, 20)
        ];
        
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        
        $this->assertSame(19, $items[0]->quality); // Normal -1
        $this->assertSame(11, $items[1]->quality); // Aged Brie +1
        $this->assertSame(80, $items[2]->quality); // Sulfuras unchanged
        $this->assertSame(23, $items[3]->quality); // Backstage +3
        $this->assertSame(18, $items[4]->quality); // Conjured -2
    }
}
