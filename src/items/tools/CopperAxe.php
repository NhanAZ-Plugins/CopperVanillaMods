<?php

declare(strict_types=1);

namespace refaltor\coppervanillamods\items\tools;

use pocketmine\item\Axe;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ToolTier;

final class CopperAxe extends Axe
{
    public function __construct(ItemIdentifier $identifier)
    {
        parent::__construct($identifier, 'item.copper:axe', ToolTier::COPPER);
    }

    public function getAttackPoints(): int
    {
        return 4;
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
