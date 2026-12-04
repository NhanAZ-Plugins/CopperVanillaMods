<?php

declare(strict_types=1);

namespace refaltor\coppervanillamods\items\armor;

use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Armor;
use pocketmine\item\ArmorTypeInfo;
use pocketmine\item\enchantment\ItemEnchantmentTags as EnchantmentTags;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\VanillaArmorMaterials;

final class CopperHelmet extends Armor
{
    public function __construct(ItemIdentifier $identifier)
    {
        parent::__construct(
            $identifier,
            'item.copper:head',
            new ArmorTypeInfo(
                defensePoints: 2,
                maxDurability: 110,
                armorSlot: ArmorInventory::SLOT_HEAD,
                material: VanillaArmorMaterials::COPPER(),
            ),
            [EnchantmentTags::HELMET],
        );
    }
}
