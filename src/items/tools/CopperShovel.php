<?php

declare(strict_types=1);

namespace refaltor\coppervanillamods\items\tools;

use pocketmine\item\ItemIdentifier;
use pocketmine\item\Shovel;
use pocketmine\item\ToolTier;

final class CopperShovel extends Shovel
{
    public function __construct(ItemIdentifier $identifier)
    {
        parent::__construct($identifier, 'item.copper:shovel', ToolTier::COPPER);
    }

    public function getAttackPoints(): int
    {
        return 2;
    }

    protected function getBaseMiningEfficiency(): float
    {
        return 5;
    }

    public function getMaxDurability(): int
    {
        return 175;
    }
}
