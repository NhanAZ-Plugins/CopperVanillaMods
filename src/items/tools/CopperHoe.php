<?php

declare(strict_types=1);

namespace refaltor\coppervanillamods\items\tools;

use pocketmine\item\Hoe;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ToolTier;

final class CopperHoe extends Hoe
{
    public function __construct(ItemIdentifier $identifier)
    {
        parent::__construct($identifier, 'item.copper:hoe', ToolTier::COPPER);
    }

    public function getAttackPoints(): int
    {
        return 1;
    }

    protected function getBaseMiningEfficiency(): float
    {
        return 1;
    }

    public function getMaxDurability(): int
    {
        return 175;
    }
}
