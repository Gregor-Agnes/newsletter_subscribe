<?php
declare(strict_types=1);

use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') || die();

// $pluginType = CType is passed explicitly: the CType=list / list_type subtype
// mechanism was removed in TYPO3 14 (see Configuration/TCA/Overrides/tt_content.php).
// Both plugins are registered as proper CTypes on 13.4 and 14.3+ alike.
ExtensionUtility::configurePlugin(
    'NewsletterSubscribe',
    'Subscribe',
    [
        \Zwo3\NewsletterSubscribe\Controller\SubscribeController::class => 'showForm, createConfirmation, unsubscribe, doConfirm, createUnsubscribeMail',
    ],
    // non-cacheable actions
    [
        \Zwo3\NewsletterSubscribe\Controller\SubscribeController::class => 'showForm, createConfirmation, unsubscribe, doConfirm, createUnsubscribeMail',
    ],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);
ExtensionUtility::configurePlugin(
    'NewsletterSubscribe',
    'Unsubscribe',
    [
        \Zwo3\NewsletterSubscribe\Controller\SubscribeController::class => 'showUnsubscribeForm, unsubscribe, createUnsubscribeMail',
    ],
    // non-cacheable actions
    [
        \Zwo3\NewsletterSubscribe\Controller\SubscribeController::class => 'showUnsubscribeForm, unsubscribe, createUnsubscribeMail',
    ],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);

foreach ([
             'tx_newslettersubscribe_subscribe[subscriptionHash]',
             'tx_newslettersubscribe_subscribe[uid]',
             'tx_newslettersubscribe_unsubscribe[subscriptionHash]',
             'tx_newslettersubscribe_unsubscribe[uid]'
         ] as $parameter) {
    $GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters'][] = $parameter;
}

$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['scheduler']['tasks'][\Zwo3\NewsletterSubscribe\SchedulerTask\DeleteUnvalidatedSubscribersTask::class] = [
    'extension' => 'newsletter_subscribe',
    'title' => 'LLL:EXT:newsletter_subscribe/Resources/Private/Language/locallang.xlf:schedulerDeleteUnvalidated.name',
    'description' => 'LLL:EXT:newsletter_subscribe/Resources/Private/Language/locallang.xlf:schedulerDeleteUnvalidated.description',
    'additionalFields' => \Zwo3\NewsletterSubscribe\SchedulerTask\DeleteUnvalidatedSubscribersTaskAdditionalFieldProvider::class
];