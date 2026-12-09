<?php

declare(strict_types=1);

namespace Zwo3\NewsletterSubscribe\Updates;

use TYPO3\CMS\Install\Attribute\UpgradeWizard;
use TYPO3\CMS\Install\Updates\AbstractListTypeToCTypeUpdate;

/**
 * Both plugins used to be registered as CType=list content elements with a
 * "list_type" subtype (newslettersubscribe_subscribe / newslettersubscribe_unsubscribe).
 * TYPO3 14 removed the "list_type" field/mechanism entirely, so the plugins
 * are now registered as proper CTypes instead (see
 * Configuration/TCA/Overrides/tt_content.php). This wizard migrates existing
 * tt_content records (and be_groups explicit allow/deny permissions) from
 * the old to the new value, so previously placed plugins keep rendering.
 */
#[UpgradeWizard('newsletterSubscribeListTypeToCTypeMigration')]
final class MigrateListTypeToCTypeUpdate extends AbstractListTypeToCTypeUpdate
{
    protected function getListTypeToCTypeMapping(): array
    {
        return [
            'newslettersubscribe_subscribe' => 'newslettersubscribe_subscribe',
            'newslettersubscribe_unsubscribe' => 'newslettersubscribe_unsubscribe',
        ];
    }

    public function getTitle(): string
    {
        return 'Migrate "Newsletter Subscribe" plugins to content elements.';
    }

    public function getDescription(): string
    {
        return 'The "newsletter_subscribe" Subscribe/Unsubscribe plugins used to be registered via '
            . 'CType=list with a "list_type" subtype. That mechanism was removed in TYPO3 14. This update '
            . 'migrates existing content elements (and backend user group permissions referencing the old '
            . 'list_type) to the new CType values, so already placed plugins keep working after the upgrade.';
    }
}
