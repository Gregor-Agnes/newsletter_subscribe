<?php
declare(strict_types=1);

namespace Zwo3\NewsletterSubscribe\Domain\Repository;

use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;
use Zwo3\NewsletterSubscribe\Domain\Model\Subscription;

/**
 * Class SubscriptionRepository
 *
 * @package Zwo3\NewsletterSubscribe\Domain\Repository
 * @extends Repository<Subscription>
 */
class SubscriptionRepository extends Repository
{
    public function findSubscriptionByUid(int $uid, bool $respectEnableFields = true): ?Subscription
    {
        $query = $this->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(false);
        $query->getQuerySettings()->setRespectSysLanguage(false);
        $query->getQuerySettings()->setIgnoreEnableFields(!$respectEnableFields);

        /** @var Subscription|null */
        return $query->matching(
            $query->logicalAnd(
                $query->equals('uid', $uid),
                $query->equals('deleted', 0)
            )
        )->execute()->getFirst();
    }

    /**
     * @param array<int> $pids restrict the lookup to these storage pages; empty means "any page". Pass
     *                         the current plugin's configured storage page(s) here - the fallback
     *                         (no frontend request, e.g. direct repository use) always resolves to [0],
     *                         which would otherwise hide every real-world record.
     */
    public function findOneByEmail(string $email, bool $respectEnableFields = true, array $pids = []): ?Subscription
    {
        $query = $this->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(false);
        $query->getQuerySettings()->setRespectSysLanguage(false);
        $query->getQuerySettings()->setIgnoreEnableFields(!$respectEnableFields);

        $constraints = [
            $query->equals('email', $email),
            $query->equals('deleted', 0),
        ];
        if ($pids !== []) {
            $constraints[] = $query->in('pid', $pids);
        }

        /** @var Subscription|null */
        return $query->matching($query->logicalAnd(...$constraints))->execute()->getFirst();
    }

    /**
     * @return QueryResultInterface<Subscription>
     */
    public function findOldUnvalidated(int $days, string $pids): QueryResultInterface
    {
        $query = $this->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(false);
        $query->getQuerySettings()->setIgnoreEnableFields(true);
        $query->matching(
            $query->logicalAnd(
                $query->lessThan('crdate', time() - 86400 * $days),
                $query->equals('hidden', true),
                $query->in('pid', GeneralUtility::intExplode(',', $pids, true)),
            )
        );
        $query->setLimit(10);

        return $query->execute();
    }
}