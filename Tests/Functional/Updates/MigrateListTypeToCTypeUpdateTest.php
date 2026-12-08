<?php

declare(strict_types=1);

namespace Zwo3\NewsletterSubscribe\Tests\Functional\Updates;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Zwo3\NewsletterSubscribe\Updates\MigrateListTypeToCTypeUpdate;

/**
 * TYPO3 14 removed the "list_type" column from tt_content entirely, so a
 * fresh TYPO3 14 schema never has it. In a real upgrade from TYPO3 13 the
 * column (and be_groups.explicit_allowdeny entries referencing it) still
 * physically exist as leftover data until the Database Analyzer step drops
 * them - upgrade wizards always run before that. This test simulates that
 * leftover-column situation by adding/filling the legacy columns manually
 * instead of relying on the (now schema-invalid) CSV fixture import.
 */
final class MigrateListTypeToCTypeUpdateTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['extbase', 'fluid', 'scheduler', 'install', 'backend'];

    protected array $testExtensionsToLoad = [
        'typo3conf/ext/tt_address',
        'typo3conf/ext/newsletter_subscribe',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/pages.csv');
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/tt_content_legacy_list_type.csv');
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/be_groups_legacy_list_type.csv');
        $this->simulateLeftoverListTypeColumns();
    }

    private function simulateLeftoverListTypeColumns(): void
    {
        $contentConnection = $this->getConnectionPool()->getConnectionForTable('tt_content');
        if (!$contentConnection->createSchemaManager()->introspectTable('tt_content')->hasColumn('list_type')) {
            $contentConnection->executeStatement("ALTER TABLE tt_content ADD list_type varchar(255) DEFAULT '' NOT NULL");
        }
        $contentConnection->update('tt_content', ['list_type' => 'newslettersubscribe_subscribe'], ['uid' => 1]);
        $contentConnection->update('tt_content', ['list_type' => 'newslettersubscribe_unsubscribe'], ['uid' => 2]);
        $contentConnection->update('tt_content', ['list_type' => 'some_other_plugin'], ['uid' => 3]);

        $beGroupsConnection = $this->getConnectionPool()->getConnectionForTable('be_groups');
        $beGroupsConnection->update(
            'be_groups',
            ['explicit_allowdeny' => 'tt_content:list_type:newslettersubscribe_subscribe,tt_content:list_type:some_other_plugin'],
            ['uid' => 1]
        );
    }

    #[Test]
    public function updateIsNecessaryWhenLegacyRecordsExist(): void
    {
        self::assertTrue($this->get(MigrateListTypeToCTypeUpdate::class)->updateNecessary());
    }

    #[Test]
    public function executeUpdateMigratesContentElementsAndBackendGroupPermissions(): void
    {
        $subject = $this->get(MigrateListTypeToCTypeUpdate::class);

        self::assertTrue($subject->executeUpdate());

        $contentConnection = $this->getConnectionPool()->getConnectionForTable('tt_content');

        $subscribeRow = $contentConnection->select(['CType', 'list_type'], 'tt_content', ['uid' => 1])->fetchAssociative();
        self::assertSame('newslettersubscribe_subscribe', $subscribeRow['CType']);
        self::assertSame('', $subscribeRow['list_type']);

        $unsubscribeRow = $contentConnection->select(['CType', 'list_type'], 'tt_content', ['uid' => 2])->fetchAssociative();
        self::assertSame('newslettersubscribe_unsubscribe', $unsubscribeRow['CType']);
        self::assertSame('', $unsubscribeRow['list_type']);

        // an unrelated plugin's list_type record must not be touched
        $otherRow = $contentConnection->select(['CType', 'list_type'], 'tt_content', ['uid' => 3])->fetchAssociative();
        self::assertSame('list', $otherRow['CType']);
        self::assertSame('some_other_plugin', $otherRow['list_type']);

        $beGroupsConnection = $this->getConnectionPool()->getConnectionForTable('be_groups');
        $group = $beGroupsConnection->select(['explicit_allowdeny'], 'be_groups', ['uid' => 1])->fetchAssociative();
        $allowDenyFields = explode(',', $group['explicit_allowdeny']);
        self::assertContains('tt_content:CType:newslettersubscribe_subscribe', $allowDenyFields);
        self::assertContains('tt_content:list_type:some_other_plugin', $allowDenyFields, 'unrelated permission entry must survive');
        self::assertNotContains('tt_content:list_type:newslettersubscribe_subscribe', $allowDenyFields);

        self::assertFalse($this->get(MigrateListTypeToCTypeUpdate::class)->updateNecessary(), 'wizard must be idempotent');
    }
}
