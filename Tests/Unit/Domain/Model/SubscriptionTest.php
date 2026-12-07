<?php

declare(strict_types=1);

namespace Zwo3\NewsletterSubscribe\Tests\Unit\Domain\Model;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;
use Zwo3\NewsletterSubscribe\Domain\Model\Subscription;

final class SubscriptionTest extends UnitTestCase
{
    #[Test]
    public function newSubscriptionHasSafeDefaults(): void
    {
        $subscription = new Subscription();

        self::assertSame('', $subscription->getEmail());
        self::assertFalse($subscription->isHidden());
        self::assertFalse($subscription->isDataProtectionAccepted());
        self::assertNull($subscription->getSubscriptionHash());
    }

    #[Test]
    public function settersAndGettersRoundTrip(): void
    {
        $subscription = new Subscription();
        $subscription->setFirstName('Erika');
        $subscription->setLastName('Mustermann');
        $subscription->setEmail('erika@example.org');
        $subscription->setGender('f');
        $subscription->setDataProtectionAccepted(true);
        $subscription->setHidden(true);
        $subscription->setSubscriptionHash('abc123');

        self::assertSame('Erika', $subscription->getFirstName());
        self::assertSame('Mustermann', $subscription->getLastName());
        self::assertSame('erika@example.org', $subscription->getEmail());
        self::assertSame('f', $subscription->getGender());
        self::assertTrue($subscription->isDataProtectionAccepted());
        self::assertTrue($subscription->isHidden());
        self::assertSame('abc123', $subscription->getSubscriptionHash());
    }

    #[Test]
    public function hitNumberAndLastHitTrackThrottlingState(): void
    {
        $subscription = new Subscription();

        self::assertSame(0, $subscription->getHitNumber());
        self::assertSame(0, $subscription->getLastHit());

        $subscription->setHitNumber(3);
        $subscription->setLastHit(1700000000);

        self::assertSame(3, $subscription->getHitNumber());
        self::assertSame(1700000000, $subscription->getLastHit());
    }
}
