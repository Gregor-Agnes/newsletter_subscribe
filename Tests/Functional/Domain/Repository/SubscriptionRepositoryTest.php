<?php

declare(strict_types=1);

namespace Zwo3\NewsletterSubscribe\Tests\Functional\Domain\Repository;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Zwo3\NewsletterSubscribe\Domain\Repository\SubscriptionRepository;

final class SubscriptionRepositoryTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['extbase', 'fluid', 'scheduler', 'install'];

    protected array $testExtensionsToLoad = [
        'typo3conf/ext/tt_address',
        'typo3conf/ext/newsletter_subscribe',
    ];

    private SubscriptionRepository $subject;

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../../Fixtures/pages.csv');
        $this->importCSVDataSet(__DIR__ . '/../../Fixtures/tt_address.csv');
        $this->setRelativeCrdates();

        $this->subject = $this->get(SubscriptionRepository::class);
    }

    /**
     * The CSV fixture ships placeholder crdate values; "old" vs. "recent" only
     * makes sense relative to the time the test actually runs.
     */
    private function setRelativeCrdates(): void
    {
        $connection = $this->getConnectionPool()->getConnectionForTable('tt_address');
        $connection->update('tt_address', ['crdate' => time() - 3600], ['uid' => 1]);
        $connection->update('tt_address', ['crdate' => time() - 3600], ['uid' => 2]);
        $connection->update('tt_address', ['crdate' => time() - 86400 * 90], ['uid' => 3]);
        $connection->update('tt_address', ['crdate' => time() - 3600], ['uid' => 4]);
    }

    #[Test]
    public function findOneByEmailFindsAVisibleConfirmedSubscription(): void
    {
        $subscription = $this->subject->findOneByEmail('confirmed@example.org', false);

        self::assertNotNull($subscription);
        self::assertSame('confirmed@example.org', $subscription->getEmail());
    }

    #[Test]
    public function findOneByEmailIgnoresDeletedRecords(): void
    {
        $subscription = $this->subject->findOneByEmail('deleted@example.org', false);

        self::assertNull($subscription);
    }

    #[Test]
    public function findOneByEmailReturnsNullForUnknownEmail(): void
    {
        self::assertNull($this->subject->findOneByEmail('nobody@example.org', false));
    }

    /**
     * Regression test for https://github.com/Gregor-Agnes/newsletter_subscribe/issues/106:
     * the same email address subscribed on two plugins with different storage pages must
     * not be confused with each other when a $pids restriction is given.
     */
    #[Test]
    public function findOneByEmailWithPidsOnlyMatchesTheGivenStoragePages(): void
    {
        $this->importCSVDataSet(__DIR__ . '/../../Fixtures/pages_second_storage_page.csv');
        $this->importCSVDataSet(__DIR__ . '/../../Fixtures/tt_address_second_storage_page.csv');

        $onFirstPage = $this->subject->findOneByEmail('confirmed@example.org', false, [1]);
        self::assertNotNull($onFirstPage);
        self::assertSame(1, $onFirstPage->getPid());

        $onSecondPage = $this->subject->findOneByEmail('confirmed@example.org', false, [2]);
        self::assertNotNull($onSecondPage);
        self::assertSame(2, $onSecondPage->getPid());
    }

    #[Test]
    public function findSubscriptionByUidIgnoresHiddenFlagWhenEnableFieldsNotRespected(): void
    {
        $subscription = $this->subject->findSubscriptionByUid(2, false);

        self::assertNotNull($subscription);
        self::assertSame('pending@example.org', $subscription->getEmail());
    }

    #[Test]
    public function findSubscriptionByUidReturnsNullForUnknownUid(): void
    {
        self::assertNull($this->subject->findSubscriptionByUid(999, false));
    }

    #[Test]
    public function findOldUnvalidatedOnlyReturnsHiddenRecordsOlderThanGivenDays(): void
    {
        $result = $this->subject->findOldUnvalidated(60, '1');
        $emails = array_map(static fn ($subscription) => $subscription->getEmail(), $result->toArray());

        self::assertContains('old@example.org', $emails);
        self::assertNotContains('pending@example.org', $emails);
        self::assertNotContains('confirmed@example.org', $emails);
    }
}
