<?php
declare(strict_types=1);

namespace Zwo3\NewsletterSubscribe\Utility;

use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;
use Zwo3\NewsletterSubscribe\Domain\Repository\SubscriptionRepository;

class DeleteUnvalidatedSubscribers
{
    protected SubscriptionRepository $subscriptionRepository;

    protected PersistenceManager $persistenceManager;

    public function run(int $days, string $pids): void
    {
        if ($days < 7) {
            $days = 7;
        }

        $this->subscriptionRepository = GeneralUtility::makeInstance(SubscriptionRepository::class);
        $this->persistenceManager = GeneralUtility::makeInstance(PersistenceManager::class);
        $query = $this->subscriptionRepository->createQuery();
        $querySettings = $query->getQuerySettings();
        $querySettings->setRespectStoragePage(false);
        $querySettings->setIgnoreEnableFields(true);
        $this->subscriptionRepository->setDefaultQuerySettings($querySettings);

        $addresses = $this->subscriptionRepository->findOldUnvalidated($days, $pids);

        foreach ($addresses as $address) {
            $this->subscriptionRepository->remove($address);
        }

        $this->persistenceManager->persistAll();
    }
}