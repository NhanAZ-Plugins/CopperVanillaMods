<?php

declare(strict_types=1);

namespace refaltor\coppervanillamods\items\tools;

use pocketmine\item\ItemIdentifier;
use pocketmine\item\Sword;
use pocketmine\item\ToolTier;

final class CopperSword extends Sword
{
    public function __construct(ItemIdentifier $identifier)
    {
        parent::__construct($identifier, 'item.copper:sword', ToolTier::COPPER);
    }

    public function getAttackPoints(): int
    {
        return 5;
    }

    public function getMiningEfficiency(bool $isCorrectTool): float
    {
        return 1.0;
    }

    public function getMaxDurability(): int
    {
        return 175;
    }
}
