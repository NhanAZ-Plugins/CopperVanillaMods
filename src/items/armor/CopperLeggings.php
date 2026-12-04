<?php

declare(strict_types=1);

namespace refaltor\coppervanillamods\items\armor;

use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Armor;
use pocketmine\item\ArmorTypeInfo;
use pocketmine\item\enchantment\ItemEnchantmentTags as EnchantmentTags;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\VanillaArmorMaterials;

final class CopperLeggings extends Armor
{
    public function __construct(ItemIdentifier $identifier)
    {
        parent::__construct(
            $identifier,
            'item.copper:legs',
            new ArmorTypeInfo(
                defensePoints: 3,
                maxDurability: 150,
                armorSlot: ArmorInventory::SLOT_LEGS,
                material: VanillaArmorMaterials::COPPER(),
            ),
            [EnchantmentTags::LEGGINGS],
        );
    }
}
