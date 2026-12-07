<?php

declare(strict_types=1);

namespace Zwo3\NewsletterSubscribe\Tests\Functional\Domain\Repository;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Zwo3\NewsletterSubscribe\Domain\Repository\SubscriptionRepository;

final class SubscriptionRepositoryTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['extbase', 'fluid'];

    protected array $testExtensionsToLoad = [
        'typo3conf/ext/newsletter_subscribe',
    ];

    private SubscriptionRepository $subject;

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../../Fixtures/pages.csv');
        $this->importCSVDataSet(__DIR__ . '/../../Fixtures/tt_address.csv');

        $this->subject = $this->get(SubscriptionRepository::class);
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
