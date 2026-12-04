<?php

declare(strict_types=1);

namespace refaltor\coppervanillamods\items\armor;

use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Armor;
use pocketmine\item\ArmorTypeInfo;
use pocketmine\item\enchantment\ItemEnchantmentTags as EnchantmentTags;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\VanillaArmorMaterials;

final class CopperBoots extends Armor
{
    public function __construct(ItemIdentifier $identifier)
    {
        parent::__construct(
            $identifier,
            'item.copper:feet',
            new ArmorTypeInfo(
                defensePoints: 1,
                maxDurability: 130,
                armorSlot: ArmorInventory::SLOT_FEET,
                material: VanillaArmorMaterials::COPPER(),
            ),
            [EnchantmentTags::BOOTS],
        );
    }
}
