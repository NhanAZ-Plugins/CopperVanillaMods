<?php

declare(strict_types=1);

namespace refaltor\coppervanillamods\items;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Item\ItemComponents;
use AxolotlBucketLabs\Customies\Item\ItemDefinition;
use AxolotlBucketLabs\Customies\Registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\ItemIdentifier;
use refaltor\coppervanillamods\IdsCustom;
use refaltor\coppervanillamods\items\armor\CopperBoots;
use refaltor\coppervanillamods\items\armor\CopperChestplate;
use refaltor\coppervanillamods\items\armor\CopperHelmet;
use refaltor\coppervanillamods\items\armor\CopperLeggings;
use refaltor\coppervanillamods\items\tools\CopperAxe;
use refaltor\coppervanillamods\items\tools\CopperHoe;
use refaltor\coppervanillamods\items\tools\CopperPickaxe;
use refaltor\coppervanillamods\items\tools\CopperShovel;
use refaltor\coppervanillamods\items\tools\CopperSword;
use refaltor\coppervanillamods\utils\Utils;

final class ItemsManager
{
    public static function register(ItemRegistry $items): void
    {
        $items->register(new ItemDefinition(
            identifier: IdsCustom::COPPER_HELMET,
            factory: static fn(int $typeId): CopperHelmet => new CopperHelmet(new ItemIdentifier($typeId)),
            components: static fn(CopperHelmet $item): ItemComponents => ItemComponents::forArmor($item)
                ->icon(IdsCustom::COPPER_HELMET),
            creativeInfo: self::creativeInfo('itemGroup.name.helmet'),
        ));
        $items->register(new ItemDefinition(
            identifier: IdsCustom::COPPER_CHESTPLATE,
            factory: static fn(int $typeId): CopperChestplate => new CopperChestplate(new ItemIdentifier($typeId)),
            components: static fn(CopperChestplate $item): ItemComponents => ItemComponents::forArmor($item)
                ->icon(IdsCustom::COPPER_CHESTPLATE),
            creativeInfo: self::creativeInfo('itemGroup.name.chestplate'),
        ));
        $items->register(new ItemDefinition(
            identifier: IdsCustom::COPPER_LEGGINGS,
            factory: static fn(int $typeId): CopperLeggings => new CopperLeggings(new ItemIdentifier($typeId)),
            components: static fn(CopperLeggings $item): ItemComponents => ItemComponents::forArmor($item)
                ->icon(IdsCustom::COPPER_LEGGINGS),
            creativeInfo: self::creativeInfo('itemGroup.name.leggings'),
        ));
        $items->register(new ItemDefinition(
            identifier: IdsCustom::COPPER_BOOTS,
            factory: static fn(int $typeId): CopperBoots => new CopperBoots(new ItemIdentifier($typeId)),
            components: static fn(CopperBoots $item): ItemComponents => ItemComponents::forArmor($item)
                ->icon(IdsCustom::COPPER_BOOTS),
            creativeInfo: self::creativeInfo('itemGroup.name.boots'),
        ));

        self::registerTool(
            $items,
            IdsCustom::COPPER_AXE,
            'itemGroup.name.axe',
            static fn(int $typeId): CopperAxe => new CopperAxe(new ItemIdentifier($typeId)),
        );
        self::registerTool(
            $items,
            IdsCustom::COPPER_HOE,
            'itemGroup.name.hoe',
            static fn(int $typeId): CopperHoe => new CopperHoe(new ItemIdentifier($typeId)),
        );
        self::registerTool(
            $items,
            IdsCustom::COPPER_PICKAXE,
            'itemGroup.name.pickaxe',
            static fn(int $typeId): CopperPickaxe => new CopperPickaxe(new ItemIdentifier($typeId)),
        );
        self::registerTool(
            $items,
            IdsCustom::COPPER_SHOVEL,
            'itemGroup.name.shovel',
            static fn(int $typeId): CopperShovel => new CopperShovel(new ItemIdentifier($typeId)),
        );
        self::registerTool(
            $items,
            IdsCustom::COPPER_SWORD,
            'itemGroup.name.sword',
            static fn(int $typeId): CopperSword => new CopperSword(new ItemIdentifier($typeId)),
        );
    }

    /** @param \Closure(int): \pocketmine\item\Tool $factory */
    private static function registerTool(ItemRegistry $items, string $identifier, string $groupName, \Closure $factory): void
    {
        $items->register(new ItemDefinition(
            identifier: $identifier,
            factory: $factory,
            components: static function (\pocketmine\item\Tool $item) use ($identifier): ItemComponents {
                return Utils::toolComponents($item, $identifier);
            },
            creativeInfo: self::creativeInfo($groupName),
        ));
    }

    private static function creativeInfo(string $groupName): CreativeInventoryInfo
    {
        return new CreativeInventoryInfo(
            category: CreativeCategory::EQUIPMENT,
            groupName: $groupName,
        );
    }
}
