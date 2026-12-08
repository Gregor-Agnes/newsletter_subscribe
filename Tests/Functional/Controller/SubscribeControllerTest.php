<?php

declare(strict_types=1);

namespace Zwo3\NewsletterSubscribe\Tests\Functional\Controller;

/*
 * End-to-end test for the confirm/unsubscribe-via-link workflow described in
 * the extension's own documentation (README.md, "Site config (for nicer link
 * in subscriber mails)"): a plain GET request to a route-enhanced URL, as it
 * is used inside a newsletter mail, must change/remove the matching
 * tt_address record.
 */

use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Yaml\Yaml;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequestContext;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Zwo3\NewsletterSubscribe\Domain\Repository\SubscriptionRepository;

final class SubscribeControllerTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['extbase', 'fluid', 'frontend', 'scheduler', 'install'];

    protected array $testExtensionsToLoad = [
        'typo3conf/ext/tt_address',
        'typo3conf/ext/newsletter_subscribe',
    ];

    private const BASE_URL = 'https://newsletter-subscribe.example/';

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/pages.csv');
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/sys_template.csv');
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/tt_content_subscribe_plugin.csv');
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/tt_address.csv');
        $this->writeSiteConfigurationWithRouteEnhancers();
    }

    /**
     * Mirrors the "Site config" example from README.md so the test exercises
     * the documented, recommended link format instead of raw plugin GET
     * parameters (which would hit TYPO3's cHash protection).
     */
    private function writeSiteConfigurationWithRouteEnhancers(): void
    {
        $siteConfigurationDirectory = self::getInstancePath() . '/typo3conf/sites/newsletter-subscribe-test';
        GeneralUtility::mkdir_deep($siteConfigurationDirectory);
        file_put_contents(
            $siteConfigurationDirectory . '/config.yaml',
            Yaml::dump([
                'rootPageId' => 1,
                'base' => self::BASE_URL,
                'languages' => [
                    [
                        'title' => 'English',
                        'enabled' => true,
                        'languageId' => 0,
                        'base' => '/',
                        'locale' => 'en_US.UTF-8',
                        'navigationTitle' => 'English',
                    ],
                ],
                'routeEnhancers' => [
                    'Subscribe' => [
                        'type' => 'Extbase',
                        'extension' => 'NewsletterSubscribe',
                        'plugin' => 'Subscribe',
                        'routes' => [
                            [
                                'routePath' => '/confirm/{confirm}/{uid}',
                                '_controller' => 'Subscribe::doConfirm',
                                '_arguments' => ['confirm' => 'subscriptionHash', 'uid' => 'uid'],
                            ],
                            [
                                'routePath' => '/unsubscribe/{unsubscribe}/{uid}',
                                '_controller' => 'Subscribe::unsubscribe',
                                '_arguments' => ['unsubscribe' => 'subscriptionHash', 'uid' => 'uid'],
                            ],
                        ],
                    ],
                ],
            ], 6, 2)
        );
    }

    #[Test]
    public function clickingTheUnsubscribeLinkWithAValidHashRemovesTheSubscription(): void
    {
        $response = $this->executeFrontendSubRequest(
            new InternalRequest(self::BASE_URL . 'unsubscribe/confirmed-hash/1'),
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
            new InternalRequest(self::BASE_URL . 'unsubscribe/not-the-right-hash/1'),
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
            new InternalRequest(self::BASE_URL . 'confirm/pending-hash/2'),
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
