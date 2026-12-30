<?php

declare(strict_types=1);

// Free-Lizenz: Schalter, Version, Kurztext, Dienste
// Mini-Stubs statt Shopware
namespace Shopware\Core\System\SystemConfig { if (!class_exists(SystemConfigService::class)) { class SystemConfigService {} } }
namespace Doctrine\DBAL { if (!class_exists(Connection::class)) { class Connection {} } }
namespace {
$root = dirname(__DIR__);
$fail = 0;
$check = static function (bool $ok, string $name) use (&$fail): void {
    echo ($ok ? 'OK   ' : 'FAIL ') . $name . "\n";
    $fail += $ok ? 0 : 1;
};
// alter Schalter war ab Werk an und hätte automatische Updates von selbst eingeschaltet > muss weg bleiben
// Klassen bleiben als leere Hülle: der alte Container im Cache lädt sie noch beim plugin:update (sonst Abbruch, gesehen auf der Demo)
require_once $root . '/src/InstallReport/InstallReporter.php';
if (!interface_exists(\Symfony\Component\EventDispatcher\EventSubscriberInterface::class)) { eval('namespace Symfony\\Component\\EventDispatcher; interface EventSubscriberInterface { public static function getSubscribedEvents(): array; }'); }
require_once $root . '/src/InstallReport/InstallSwitchSubscriber.php';
$alt = new MgdBarrierefrei\InstallReport\InstallReporter(new stdClass(), new stdClass());
$sub = new MgdBarrierefrei\InstallReport\InstallSwitchSubscriber($alt);
$sub->onChange(new stdClass());
$check($sub::getSubscribedEvents() === [], 'alte Klassen sind da, tun aber nichts');
$check(!preg_match('/setEnabled|InstallClient|ping\(/', (string) file_get_contents($root . '/src/InstallReport/InstallReporter.php')), 'alte Klasse meldet nichts mehr');
$check(!str_contains((string) file_get_contents($root . '/src/Resources/config/services.xml'), 'InstallReport\\'), 'alte Dienste nicht mehr angemeldet');
$check(!str_contains((string) file_get_contents($root . '/src/Resources/config/config.xml'), 'installReport'), 'kein zweiter Schalter in der Plugin-Konfig');
$plugin = (string) file_get_contents($root . '/src/MgdBarrierefrei.php');
$check(!str_contains($plugin, 'setEnabled') && substr_count($plugin, '->reportNow()') === 1, 'Lifecycle schaltet nichts ein, meldet nur mit eingeschalteten Updates');
$composer = json_decode((string) file_get_contents($root . '/composer.json'), true);
$kurz = 'Automatische Updates sind ab Werk aus. Nur wenn du sie einschaltest, meldet sich das Plugin höchstens einmal am Tag bei theme.michael-gahn.de (Plugin, Version, Shopsystem, Domain, zufällige ID).';
$check(str_contains($composer['description'], $kurz) && str_contains($composer['extra']['description']['de-DE'], $kurz), 'Kurztext in composer.json');
$services = (string) file_get_contents($root . '/src/Resources/config/services.xml');
$kitServices = (string) file_get_contents($root . '/src/Kit/Platform/Shopware/Resources/config/services.xml');
$check(!str_contains($services, 'InstallReportTask') && str_contains($kitServices, 'PingTask') && str_contains($kitServices, 'shopware.scheduled.task'), 'tägliche Meldung per Kit-PingTask, eigener Task raus');
$check(!str_contains((string) file_get_contents($root . '/src/Kit/Install/Settings.php'), 'ENTWURF'), 'Produktname wie Update-Datei, Hinweistext freigegeben');
exit($fail === 0 ? 0 : 1);
}
