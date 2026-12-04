<?php

declare(strict_types=1);

namespace refaltor\coppervanillamods\items\armor;

use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Armor;
use pocketmine\item\ArmorTypeInfo;
use pocketmine\item\enchantment\ItemEnchantmentTags as EnchantmentTags;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\VanillaArmorMaterials;

final class CopperChestplate extends Armor
{
    public function __construct(ItemIdentifier $identifier)
    {
        parent::__construct(
            $identifier,
            'item.copper:chest',
            new ArmorTypeInfo(
                defensePoints: 5,
                maxDurability: 160,
                armorSlot: ArmorInventory::SLOT_CHEST,
                material: VanillaArmorMaterials::COPPER(),
            ),
            [EnchantmentTags::CHESTPLATE],
        );
    }
}
