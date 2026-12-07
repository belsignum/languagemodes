<?php

defined('TYPO3') || die();

call_user_func(function () {
    $GLOBALS['TCA']['pages']['columns']['tx_languagemodes_mode'] = [
        'exclude' => 1,
        'displayCond' => 'FIELD:sys_language_uid:>:0',
        'label' => 'LLL:EXT:languagemodes/Resources/Private/Language/locallang_db.xlf:pages.tx_languagemodes_mode',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'LLL:EXT:languagemodes/Resources/Private/Language/locallang_db.xlf:pages.tx_languagemodes_mode.I.0', 'value' => ''],
                ['label' => 'LLL:EXT:languagemodes/Resources/Private/Language/locallang_db.xlf:pages.tx_languagemodes_mode.I.1', 'value' => 'strict'],
                ['label' => 'LLL:EXT:languagemodes/Resources/Private/Language/locallang_db.xlf:pages.tx_languagemodes_mode.I.2', 'value' => 'fallback'],
                ['label' => 'LLL:EXT:languagemodes/Resources/Private/Language/locallang_db.xlf:pages.tx_languagemodes_mode.I.3', 'value' => 'free'],
            ],
            'default' => '',
        ],
    ];

    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addToAllTCAtypes(
        'pages',
        'tx_languagemodes_mode',
        '',
        'after:l18n_cfg'
    );
});
