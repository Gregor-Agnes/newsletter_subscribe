<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') || die();

/*
 * Registered as proper CTypes (not the removed CType=list / list_type mechanism,
 * see https://docs.typo3.org/c/typo3/cms-core/main/en-us/Changelog/14.0/Important-105538-ListTypeAndSubTypes.html)
 * so both plugins keep working on TYPO3 13.4 and 14.3+.
 */
$newsletterSubscribePlugins = [
    'newslettersubscribe_subscribe' => [
        'label' => 'LLL:EXT:newsletter_subscribe/Resources/Private/Language/locallang_db.xlf:tx_zwo3_newslettersubscribe_subscribe.name',
        'description' => 'LLL:EXT:newsletter_subscribe/Resources/Private/Language/locallang_db.xlf:tx_zwo3_newslettersubscribe_subscribe.description',
        'icon' => 'zwo3_newslettersubscribe-plugin-subscribe',
        'flexform' => 'FILE:EXT:newsletter_subscribe/Configuration/FlexForm/flexform_subscribe.xml',
    ],
    'newslettersubscribe_unsubscribe' => [
        'label' => 'LLL:EXT:newsletter_subscribe/Resources/Private/Language/locallang_db.xlf:tx_zwo3_newslettersubscribe_unsubscribe.name',
        'description' => 'LLL:EXT:newsletter_subscribe/Resources/Private/Language/locallang_db.xlf:tx_zwo3_newslettersubscribe_unsubscribe.description',
        'icon' => 'zwo3_newslettersubscribe-plugin-unsubscribe',
        'flexform' => 'FILE:EXT:newsletter_subscribe/Configuration/FlexForm/flexform_unsubscribe.xml',
    ],
];

foreach ($newsletterSubscribePlugins as $cType => $plugin) {
    ExtensionManagementUtility::addRecordType(
        [
            'label' => $plugin['label'],
            'description' => $plugin['description'],
            'value' => $cType,
            'icon' => $plugin['icon'],
            'group' => 'plugins',
        ],
        '
            --palette--;;headers,
            pi_flexform,
            --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
                --palette--;;frames,
                --palette--;;appearanceLinks,
            --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories,
                categories,
        ',
        []
    );

    // Die eigentliche FlexForm-Datenstruktur muss über addPiFlexFormValue() in der
    // globalen Spalten-TCA registriert werden: FlexFormTools löst 'ds' beim Rendern
    // des Formulars ausschließlich dort auf, 'columnsOverrides' wird dabei ignoriert
    // (siehe Kommentar in FlexFormTools::parseDataStructureByIdentifier()). Da unsere
    // Plugins eigene CTypes sind (list_type bleibt leer), muss der Pointer-Schlüssel
    // per Wildcard "*,<CType>" statt "list_type,<CType>" registriert werden.
    ExtensionManagementUtility::addPiFlexFormValue('*', $plugin['flexform'], $cType);
}
