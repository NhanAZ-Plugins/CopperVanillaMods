# CopperVanillaMods

CopperVanillaMods adds custom copper tools and armor to an Axolotl-PM server. The items use native Axolotl-PM `Tool` and `Armor` behavior, Customies item definitions, and a bundled resource pack.

## Features

- Copper helmet, chestplate, leggings, and boots.
- Copper axe, hoe, pickaxe, shovel, and sword.
- Native durability, armor, mining, attack, enchantment, and block-breaking behavior.
- Crafting recipes for every item, including the two vanilla armor recipes.
- Resource-pack registration through ResourcePackManager.
- Standalone PHAR builds through AxolotlBucketLabs DevTools.

## Requirements

| Component | Version or requirement |
| --- | --- |
| Axolotl-PM | API `5.0.0`, development target `5.51.3` |
| PHP | `^8.4` |
| Customies | AxolotlBucketLabs `main` branch with the `ItemDefinition` API |
| DevTools | `4.1.3` or a compatible `v4` release channel |
| PHP extensions | `zip` for resource-pack compilation and PHAR builds |

The repository does not claim compatibility with upstream `pmmp/PocketMine-MP`. Axolotl-PM is the maintained server target.

## Installation

1. Install the current Customies plugin into the server's `plugins/` directory.
2. Install the DevTools PHAR as `plugins/DevTools.phar`.
3. Clone this repository as `plugins/CopperVanillaMods`.
4. Keep the included `virions/ResourcePackManager` source with the project, or install the same virion source in the server's shared `virions/` directory.
5. Restart the server. DevTools must load ResourcePackManager before CopperVanillaMods.

For a folder-plugin installation, the expected layout is:

```text
plugins/
  Customies/
  CopperVanillaMods/
    plugin.yml
    devtools.yml
    resources/CopperVanillaMods/
    src/
    virions/ResourcePackManager/
  DevTools.phar
```

## Development and builds

Run these commands from the plugin directory when DevTools is installed on the server:

```text
/devtools status
/devtools doctor CopperVanillaMods
/devtools build CopperVanillaMods
```

The generated PHAR is written to the server's `build/` directory. The build shades ResourcePackManager into the plugin artifact. It does not embed the external Customies plugin because Customies remains a required runtime dependency.

Local quality checks use PHP 8.4 and PHPStan Level Max:

```sh
composer install --no-scripts --no-plugins
composer phpstan
composer lint
```

GitHub Actions checks the plugin build, resource-pack packaging, PHPStan Level Max, and the exact Axolotl-PM source revision selected by the workflow.

## Compatibility notes

The migration targets the current Customies registry API. Items are registered through `AxolotlBucketLabs\Customies\Registry\ItemRegistry` and `ItemDefinition`, not the removed `customiesdevs\customies\item\CustomiesItemFactory` API.

Resource packs are compiled from `resources/CopperVanillaMods/` and unregistered when the plugin disables. The resource-pack UUID and content version remain the responsibility of the pack manifest.

## License

The upstream license file is preserved in the repository. License review is outside this compatibility migration.
