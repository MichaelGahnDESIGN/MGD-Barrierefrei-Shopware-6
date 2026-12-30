<?php

declare(strict_types=1);

namespace MgdBarrierefrei\InstallReport;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/** Leere Hülle für den alten Container im Cache, Grund siehe InstallReporter. */
final class InstallSwitchSubscriber implements EventSubscriberInterface
{
    public function __construct(mixed ...$alt)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [];
    }

    public function onChange(object $event): void
    {
    }
}
