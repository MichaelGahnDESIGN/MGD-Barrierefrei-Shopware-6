<?php

declare(strict_types=1);

namespace MgdBarrierefrei;

use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\ActivateContext;
use Shopware\Core\Framework\Plugin\Context\InstallContext;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Shopware\Core\Framework\Plugin\Context\UpdateContext;
use Shopware\Core\System\SystemConfig\SystemConfigService;

/** Einstiegspunkt; Einstellungen und Storefront bleiben bewusst getrennt. */
final class MgdBarrierefrei extends Plugin
{
    // Automatische Updates: meldet nur, wenn der Kunde sie auf der Plugin-Seite eingeschaltet hat (Kit 1.37)
    public function postInstall(InstallContext $installContext): void
    {
        parent::postInstall($installContext);
        $this->report($installContext);
    }

    public function activate(ActivateContext $activateContext): void
    {
        parent::activate($activateContext);
        $this->report($activateContext);
    }

    public function postUpdate(UpdateContext $updateContext): void
    {
        parent::postUpdate($updateContext);
        $this->report($updateContext);
    }

    // Deinstallieren: bei theme.michael-gahn.de abmelden, Kit-Daten nur bei "Daten löschen" weg
    public function uninstall(UninstallContext $uninstallContext): void
    {
        parent::uninstall($uninstallContext);
        \MgdBarrierefrei\Kit\Platform\Shopware\ShopwareKit::forUninstall($uninstallContext, $this->container->get(SystemConfigService::class), 'mgd-barrierefrei-shopware')?->uninstall($uninstallContext);
    }

    // reportNow = ping(true), nur mit eingeschalteten Updates. Lifecycle darf nie scheitern
    private function report(InstallContext $context): void
    {
        try {
            if ($this->container === null) {
                return;
            }
            \MgdBarrierefrei\Kit\Platform\Shopware\ShopwareKit::forLifecycle($context, $this->container->get(SystemConfigService::class), 'mgd-barrierefrei-shopware')?->reportNow();
        } catch (\Throwable) {
        }
    }
}
