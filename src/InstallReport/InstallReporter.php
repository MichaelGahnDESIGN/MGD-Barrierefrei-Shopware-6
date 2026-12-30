<?php

declare(strict_types=1);

namespace MgdBarrierefrei\InstallReport;

/**
 * Leere Hülle, meldet nichts mehr (macht der Baukasten, ab Werk aus).
 * NICHT löschen: beim Update von <= 2.5.11 läuft noch der alte Shopware-Container
 * aus dem Cache und lädt diese Klasse. Fehlt sie, bricht plugin:update ab.
 */
final class InstallReporter
{
    public function __construct(mixed ...$alt)
    {
    }

    public function run(bool $force = false): void
    {
    }
}
