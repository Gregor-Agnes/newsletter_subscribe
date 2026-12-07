<?php

declare(strict_types=1);

namespace Zwo3\NewsletterSubscribe\Tests\Functional\Controller;

/*
 * End-to-end test for the unsubscribe-via-link workflow described in the
 * extension's own documentation: a plain GET request (as it is used inside
 * a newsletter mail) must deactivate/remove the matching tt_address record.
 *
 * NOTE: written without a local PHP/TYPO3 runtime available to execute it.
 * Run `composer test:functional` in the project's ddev environment first
 * and double-check the result before relying on it.
 */

use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequestContext;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Zwo3\NewsletterSubscribe\Domain\Repository\SubscriptionRepository;

final class SubscribeControllerTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['extbase', 'fluid', 'frontend'];

    protected array $testExtensionsToLoad = [
        'typo3conf/ext/newsletter_subscribe',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../../Fixtures/pages.csv');
        $this->importCSVDataSet(__DIR__ . '/../../Fixtures/sys_template.csv');
        $this->importCSVDataSet(__DIR__ . '/../../Fixtures/tt_content_unsubscribe_plugin.csv');
        $this->importCSVDataSet(__DIR__ . '/../../Fixtures/tt_address.csv');

        $this->writeSiteConfiguration(
            'newsletter-subscribe-test',
            $this->buildSiteConfiguration(1, 'https://newsletter-subscribe.example/')
        );
    }

    #[Test]
    public function clickingTheUnsubscribeLinkWithAValidHashRemovesTheSubscription(): void
    {
        $response = $this->executeFrontendSubRequest(
            (new InternalRequest('https://newsletter-subscribe.example/'))
                ->withPageId(1)
                ->withQueryParameters([
                    'tx_newslettersubscribe_unsubscribe' => [
                        'controller' => 'Subscribe',
                        'action' => 'unsubscribe',
                        'uid' => 1,
                        'subscriptionHash' => 'confirmed-hash',
                    ],
                ]),
            new InternalRequestContext()
        );

        self::assertSame(200, $response->getStatusCode());

        /** @var SubscriptionRepository $repository */
        $repository = $this->get(SubscriptionRepository::class);
        self::assertNull($repository->findSubscriptionByUid(1, false), 'subscription must be removed after a valid unsubscribe link click');
    }

    #[Test]
    public function clickingTheUnsubscribeLinkWithAWrongHashDoesNotRemoveTheSubscription(): void
    {
        $response = $this->executeFrontendSubRequest(
            (new InternalRequest('https://newsletter-subscribe.example/'))
                ->withPageId(1)
                ->withQueryParameters([
                    'tx_newslettersubscribe_unsubscribe' => [
                        'controller' => 'Subscribe',
                        'action' => 'unsubscribe',
                        'uid' => 1,
                        'subscriptionHash' => 'not-the-right-hash',
                    ],
                ]),
            new InternalRequestContext()
        );

        self::assertSame(200, $response->getStatusCode());

        /** @var SubscriptionRepository $repository */
        $repository = $this->get(SubscriptionRepository::class);
        self::assertNotNull($repository->findSubscriptionByUid(1, false), 'subscription must survive an unsubscribe attempt with a wrong hash');
    }

    #[Test]
    public function confirmingWithAValidHashUnhidesThePendingSubscription(): void
    {
        $response = $this->executeFrontendSubRequest(
            (new InternalRequest('https://newsletter-subscribe.example/'))
                ->withPageId(1)
                ->withQueryParameters([
                    'tx_newslettersubscribe_unsubscribe' => [
                        'controller' => 'Subscribe',
                        'action' => 'doConfirm',
                        'uid' => 2,
                        'subscriptionHash' => 'pending-hash',
                    ],
                ]),
            new InternalRequestContext()
        );

        self::assertSame(200, $response->getStatusCode());

        /** @var SubscriptionRepository $repository */
        $repository = $this->get(SubscriptionRepository::class);
        $subscription = $repository->findSubscriptionByUid(2, false);
        self::assertNotNull($subscription);
        self::assertFalse($subscription->isHidden(), 'subscription must be unhidden after confirming with the correct hash');
    }
}
