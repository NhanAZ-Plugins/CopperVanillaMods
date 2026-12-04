<?php

declare(strict_types=1);

namespace refaltor\coppervanillamods\utils;

use AxolotlBucketLabs\Customies\Item\DiggerComponent;
use AxolotlBucketLabs\Customies\Item\DiggerDestroySpeed;
use AxolotlBucketLabs\Customies\Item\ItemComponents;
use pocketmine\block\BlockToolType;
use pocketmine\item\Tool;

final class Utils
{
    public static function toolComponents(Tool $item, string $identifier): ItemComponents
    {
        $components = ItemComponents::forTool($item)
            ->icon($identifier)
            ->maxStackSize(1)
            ->handEquipped();
        $digger = self::getDiggerComponent($item);

        return $digger === null ? $components : $components->digger($digger);
    }

    private static function getDiggerComponent(Tool $item): ?DiggerComponent
    {
        $tags = match ($item->getBlockToolType()) {
            BlockToolType::AXE => ['wood', 'log', 'wooden', 'axe_diggable'],
            BlockToolType::HOE => ['dirt', 'grass', 'sand', 'gravel', 'hoe_diggable'],
            BlockToolType::PICKAXE => ['stone', 'metal', 'cobblestone', 'bricks', 'iron_pick_diggable'],
            BlockToolType::SHOVEL => ['dirt', 'sand', 'gravel', 'snow', 'snow_diggable'],
            default => null,
        };
        if ($tags === null) {
            return null;
        }

        return new DiggerComponent([
            DiggerDestroySpeed::matchingTags($tags, (int) $item->getMiningEfficiency(true)),
        ]);
    }
}
