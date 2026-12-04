<?php

declare(strict_types=1);

namespace refaltor\coppervanillamods\recipes;

use AxolotlBucketLabs\Customies\Crafting\ShapedRecipeFactory;
use AxolotlBucketLabs\Customies\Customies;
use AxolotlBucketLabs\Customies\Registry\ItemRegistry;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\Server;
use refaltor\coppervanillamods\IdsCustom;

final class RecipesManager
{
    public function register(): void
    {
        $customies = Server::getInstance()->getPluginManager()->getPlugin('Customies');
        if (!$customies instanceof Customies) {
            throw new \LogicException('Customies must be enabled before CopperVanillaMods recipes are registered.');
        }

        $items = $customies->getItems();
        $copperIngot = VanillaItems::COPPER_INGOT();
        $stick = VanillaItems::STICK();

        $this->registerToolRecipes(
            $items,
            $copperIngot,
            $stick,
            $items->get(IdsCustom::COPPER_PICKAXE),
            $items->get(IdsCustom::COPPER_SWORD),
            $items->get(IdsCustom::COPPER_HOE),
            $items->get(IdsCustom::COPPER_SHOVEL),
            $items->get(IdsCustom::COPPER_AXE),
        );
        $this->registerArmorRecipes(
            $items,
            $copperIngot,
            $items->get(IdsCustom::COPPER_HELMET),
            $items->get(IdsCustom::COPPER_CHESTPLATE),
            $items->get(IdsCustom::COPPER_LEGGINGS),
            $items->get(IdsCustom::COPPER_BOOTS),
        );
    }

    private function registerArmorRecipes(
        ItemRegistry $items,
        Item $copperIngot,
        Item $helmet,
        Item $chestplate,
        Item $leggings,
        Item $boots,
    ): void {
        $this->registerCraft([
            [$copperIngot, $copperIngot, $copperIngot],
            [$copperIngot, null, $copperIngot],
            [null, null, null],
        ], $helmet);
        $this->registerCraft([
            [null, null, null],
            [$copperIngot, $copperIngot, $copperIngot],
            [$copperIngot, null, $copperIngot],
        ], $helmet);
        $this->registerCraft([
            [$copperIngot, null, $copperIngot],
            [$copperIngot, $copperIngot, $copperIngot],
            [$copperIngot, $copperIngot, $copperIngot],
        ], $chestplate);
        $this->registerCraft([
            [$copperIngot, $copperIngot, $copperIngot],
            [$copperIngot, null, $copperIngot],
            [$copperIngot, null, $copperIngot],
        ], $leggings);
        $this->registerCraft([
            [null, null, null],
            [$copperIngot, null, $copperIngot],
            [$copperIngot, null, $copperIngot],
        ], $boots);
        $this->registerCraft([
            [$copperIngot, null, $copperIngot],
            [$copperIngot, null, $copperIngot],
            [null, null, null],
        ], $boots);
    }

    private function registerToolRecipes(
        ItemRegistry $items,
        Item $copperIngot,
        Item $stick,
        Item $pickaxe,
        Item $sword,
        Item $hoe,
        Item $shovel,
        Item $axe,
    ): void {
        $this->registerCraft([
            [$copperIngot, $copperIngot, $copperIngot],
            [null, $stick, null],
            [null, $stick, null],
        ], $pickaxe);
        $this->registerCraft([
            [null, $copperIngot, $copperIngot],
            [null, $stick, null],
            [null, $stick, null],
        ], $hoe);
        $this->registerCraft([
            [$copperIngot, $copperIngot, null],
            [null, $stick, null],
            [null, $stick, null],
        ], $hoe);
        $this->registerCraft([
            [null, $copperIngot, $copperIngot],
            [null, $stick, $copperIngot],
            [null, $stick, null],
        ], $axe);
        $this->registerCraft([
            [$copperIngot, $copperIngot, null],
            [$copperIngot, $stick, null],
            [null, $stick, null],
        ], $axe);
        $this->registerCraft([
            [null, $copperIngot, null],
            [null, $stick, null],
            [null, $stick, null],
        ], $shovel);
        $this->registerCraft([
            [null, $copperIngot, null],
            [null, $copperIngot, null],
            [null, $stick, null],
        ], $sword);
    }

    /** @param list<list<Item|null>> $grid */
    private function registerCraft(array $grid, Item $result): void
    {
        Server::getInstance()->getCraftingManager()->registerShapedRecipe(
            ShapedRecipeFactory::fromGrid($grid, [$result]),
        );
    }
}
