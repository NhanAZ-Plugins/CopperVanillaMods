<?php

declare(strict_types=1);

namespace refaltor\coppervanillamods;

use AxolotlBucketLabs\Customies\Customies;
use AxolotlBucketLabs\ResourcePackManager\ResourcePackManager;
use pocketmine\plugin\DisablePluginException;
use pocketmine\plugin\PluginBase;
use refaltor\coppervanillamods\items\ItemsManager;
use refaltor\coppervanillamods\recipes\RecipesManager;

final class Main extends PluginBase
{
    protected function onEnable(): void
    {
        $customies = $this->getServer()->getPluginManager()->getPlugin('Customies');
        if (!$customies instanceof Customies) {
            throw new DisablePluginException('CopperVanillaMods requires Customies to be enabled.');
        }

        if (!ResourcePackManager::compileAndRegister($this)) {
            throw new DisablePluginException('CopperVanillaMods could not register its resource pack.');
        }

        ItemsManager::register($customies->getItems());
        (new RecipesManager())->register();
    }

    protected function onDisable(): void
    {
        ResourcePackManager::unregister($this);
    }
}
