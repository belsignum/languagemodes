<?php

use Belsignum\Languagemodes\Middleware\PageLanguageModeResolver;

return [
    'frontend' => [
        'belsignum/languagemodes/page-language-mode' => [
            'target' => PageLanguageModeResolver::class,
            'after' => [
                'typo3/cms-frontend/page-resolver',
            ],
            'before' => [
                'typo3/cms-frontend/page-argument-validator',
                'typo3/cms-frontend/tsfe',
            ],
        ],
    ],
];
