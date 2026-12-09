<?php

declare(strict_types=1);

namespace Zwo3\NewsletterSubscribe\Tests\Functional\Utility;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Zwo3\NewsletterSubscribe\Domain\Repository\SubscriptionRepository;
use Zwo3\NewsletterSubscribe\Utility\DeleteUnvalidatedSubscribers;

final class DeleteUnvalidatedSubscribersTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['extbase', 'fluid', 'scheduler', 'install'];

    protected array $testExtensionsToLoad = [
        'typo3conf/ext/tt_address',
        'typo3conf/ext/newsletter_subscribe',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/pages.csv');
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/tt_address.csv');
        $this->setRelativeCrdates();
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
    public function runRemovesOnlyOldUnconfirmedSubscriptions(): void
    {
        GeneralUtility::makeInstance(DeleteUnvalidatedSubscribers::class)->run(60, '1');

        /** @var SubscriptionRepository $repository */
        $repository = $this->get(SubscriptionRepository::class);

        self::assertNull($repository->findSubscriptionByUid(3, false), 'old unconfirmed subscription should have been removed');
        self::assertNotNull($repository->findSubscriptionByUid(1, false), 'confirmed subscription must survive cleanup');
        self::assertNotNull($repository->findSubscriptionByUid(2, false), 'recent, still pending subscription must survive cleanup');
    }

    #[Test]
    public function runClampsDaysToAMinimumOfSeven(): void
    {
        GeneralUtility::makeInstance(DeleteUnvalidatedSubscribers::class)->run(1, '1');

        /** @var SubscriptionRepository $repository */
        $repository = $this->get(SubscriptionRepository::class);

        self::assertNotNull($repository->findSubscriptionByUid(2, false), 'subscription created "now" must not be removed even with a too-low days value');
    }
}
