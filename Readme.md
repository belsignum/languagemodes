# Belsignum Language Modes Extension

This TYPO3 extension allows you to dynamically override the `fallbackType` for `SiteLanguage` **per page and language** at runtime.

## 🧩 Features

- Define language fallback behavior (`free`, `fallback`, `strict`) per language version of each page
- Compatible with TYPO3 v13
- Uses a frontend middleware that runs after page resolution and before the frontend is initialised
- Modifies both `SiteLanguage` and `LanguageAspect` at runtime
- Configuration is cached safely and applies consistently across the TYPO3 request lifecycle
- No core patch required

## 🔧 How it works

- A `select` field is added to the `pages` table (`tx_languagemodes_mode`)
- This field is **only visible in translated pages** (i.e., `sys_language_uid > 0`)
- When a page is resolved, the `PageLanguageModeResolver` middleware loads the language-specific configuration from the DB and replaces the `Site` and `SiteLanguage` for the current request
- Additionally, the `LanguageAspect` is updated to ensure proper behavior in content fetching and overlays

## 🛠 Installation

Install via Composer:

```bash
composer require belsignum/languagemodes
```

## ⚙️ Configuration

No special configuration needed. Once the extension is installed:

- Open the page module
- Switch to a language version of a page (not the default language)
- You will see a select field labeled `Language fallback mode` with the options:
    - Free
    - Fallback
    - Strict

If no value is selected, the global fallback behavior from the site config applies.

## 🧠 How the override is applied (TYPO3 v13)

TYPO3 v12 versions of this extension XCLASSed `SiteFinder` and `SiteConfiguration`. In TYPO3 v13
`SiteFinder` is a `readonly` class without state of its own, so that approach no longer works.

Instead, the `PageLanguageModeResolver` middleware runs after `typo3/cms-frontend/page-resolver` and
before `typo3/cms-frontend/tsfe`:

- It reads `tx_languagemodes_mode` for the resolved page and language.
- If the mode differs from the site language's `fallbackType`, it builds a new `Site` from the raw site
  configuration with the overridden `fallbackType` (keeping the site settings, TypoScript and TSconfig).
- It replaces the site in TYPO3's runtime site cache, so `SiteFinder` returns it for the rest of the
  request, and passes the request on with the new `site` and `language` attributes.
- TYPO3 then builds the `LanguageAspect` from that `SiteLanguage` while initialising the frontend, so
  content fetching and overlays follow the overridden mode.

The backend XCLASSes (`PageLayoutContext`, `LanguageColumn`, `GridColumnItem` and
`EditDocumentController`) make the Page module and record editing treat a page in `free` mode like
TYPO3's native free translation mode.


## 🧑‍💻 Credits

Developed by [Belsignum](https://www.belsignum.com) with ❤️ for TYPO3 integrators.

## 📝 License

Licensed under the [MIT License](https://opensource.org/licenses/MIT)
