<?php

declare(strict_types=1);

namespace Belsignum\Languagemodes\Middleware;

use Belsignum\Languagemodes\Service\PageLanguageModeService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use TYPO3\CMS\Core\Cache\Frontend\FrontendInterface;
use TYPO3\CMS\Core\Routing\PageArguments;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;

/**
 * Applies the page's language mode (tx_languagemodes_mode) to the site language of the current request.
 *
 * Runs after the page is resolved and before TSFE is initialised, so the language aspect TYPO3 builds from the
 * request's site language already uses the overridden fallbackType.
 */
final class PageLanguageModeResolver implements MiddlewareInterface
{
    /**
     * Same value as the private SiteConfiguration::CACHE_IDENTIFIER, so SiteFinder returns the adjusted site for
     * the rest of the request
     */
    private const SITE_CONFIGURATION_CACHE_IDENTIFIER = 'sites-configuration';

    public function __construct(
        private readonly PageLanguageModeService $pageLanguageModeService,
        #[Autowire(service: 'cache.runtime')] private readonly FrontendInterface $runtimeCache,
    ) {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $site = $request->getAttribute('site');
        $language = $request->getAttribute('language');
        $routing = $request->getAttribute('routing');

        if (
            !$site instanceof Site
            || !$language instanceof SiteLanguage
            || !$routing instanceof PageArguments
            || $language->getLanguageId() === 0
        ) {
            return $handler->handle($request);
        }

        $languageId = $language->getLanguageId();
        $mode = $this->pageLanguageModeService->getModeForLocalizedPage($routing->getPageId(), $languageId);
        if ($mode === null || $mode === $language->getFallbackType()) {
            return $handler->handle($request);
        }

        $configuration = $site->getRawConfiguration();
        $languageConfigurationKey = $this->findLanguageConfigurationKey($configuration, $languageId);
        if ($languageConfigurationKey === null) {
            return $handler->handle($request);
        }

        $configuration['languages'][$languageConfigurationKey]['fallbackType'] = $mode;
        $newSite = new Site(
            $site->getIdentifier(),
            $site->getRootPageId(),
            $configuration,
            $site->getSettings(),
            $site->getTypoScript(),
            $site->getTSconfig()
        );
        $newSite->invalidSets = $site->invalidSets;

        $sites = $this->runtimeCache->get(self::SITE_CONFIGURATION_CACHE_IDENTIFIER);
        if (is_array($sites) && isset($sites[$site->getIdentifier()])) {
            $sites[$site->getIdentifier()] = $newSite;
            $this->runtimeCache->set(self::SITE_CONFIGURATION_CACHE_IDENTIFIER, $sites);
        }

        return $handler->handle(
            $request
                ->withAttribute('site', $newSite)
                ->withAttribute('language', $newSite->getLanguageById($languageId))
        );
    }

    private function findLanguageConfigurationKey(array $configuration, int $languageId): int|string|null
    {
        foreach (($configuration['languages'] ?? []) as $key => $languageConfiguration) {
            if ((int)($languageConfiguration['languageId'] ?? -1) === $languageId) {
                return $key;
            }
        }

        return null;
    }
}
