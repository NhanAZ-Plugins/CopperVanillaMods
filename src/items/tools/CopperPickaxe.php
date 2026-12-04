<?php

declare(strict_types=1);

namespace refaltor\coppervanillamods\items\tools;

use pocketmine\item\ItemIdentifier;
use pocketmine\item\Pickaxe;
use pocketmine\item\ToolTier;

final class CopperPickaxe extends Pickaxe
{
    public function __construct(ItemIdentifier $identifier)
    {
        parent::__construct($identifier, 'item.copper:pickaxe', ToolTier::COPPER);
    }

    public function getAttackPoints(): int
    {
        return 3;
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
