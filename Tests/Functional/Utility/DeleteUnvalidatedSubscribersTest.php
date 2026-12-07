<?php

declare(strict_types=1);

namespace Zwo3\NewsletterSubscribe\Tests\Functional\Utility;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Zwo3\NewsletterSubscribe\Domain\Repository\SubscriptionRepository;
use Zwo3\NewsletterSubscribe\Utility\DeleteUnvalidatedSubscribers;

final class DeleteUnvalidatedSubscribersTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['extbase', 'fluid'];

    protected array $testExtensionsToLoad = [
        'typo3conf/ext/newsletter_subscribe',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../../Fixtures/pages.csv');
        $this->importCSVDataSet(__DIR__ . '/../../Fixtures/tt_address.csv');
    }

    #[Test]
    public function runRemovesOnlyOldUnconfirmedSubscriptions(): void
    {
        $this->get(DeleteUnvalidatedSubscribers::class)->run(60, '1');

        /** @var SubscriptionRepository $repository */
        $repository = $this->get(SubscriptionRepository::class);

        self::assertNull($repository->findSubscriptionByUid(3, false), 'old unconfirmed subscription should have been removed');
        self::assertNotNull($repository->findSubscriptionByUid(1, false), 'confirmed subscription must survive cleanup');
        self::assertNotNull($repository->findSubscriptionByUid(2, false), 'recent, still pending subscription must survive cleanup');
    }

    #[Test]
    public function runClampsDaysToAMinimumOfSeven(): void
    {
        $this->get(DeleteUnvalidatedSubscribers::class)->run(1, '1');

        /** @var SubscriptionRepository $repository */
        $repository = $this->get(SubscriptionRepository::class);

        self::assertNotNull($repository->findSubscriptionByUid(2, false), 'subscription created "now" must not be removed even with a too-low days value');
    }
}
