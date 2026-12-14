# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

`silarhi/tabler-ux-components` is a Symfony bundle of [Tabler](https://tabler.io/) UI components built as anonymous [Symfony UX Twig Components](https://symfony.com/bundles/ux-twig-component/current/index.html): `<twig:Tabler:Alert>`, `<twig:Tabler:Card>`, … Almost all of the code is Twig templates under `templates/components/Tabler/`; the PHP is the bundle and the form type extensions behind the form themes (`templates/form/`). Published on Packagist under MIT license.

The documentation site ([tabler-ux-components.silarhi.dev](https://tabler-ux-components.silarhi.dev), built from `docs/`) documents every component: a page per component in `docs/src/content/docs/components/<group>/`, with examples in `docs/examples/<component>/` rendered by `php docs/scripts/render-examples.php` into `docs/src/data/examples/` (commit the renders: CI runs it with `--check`). Keep it in sync with the templates. The README stays short: features, installation, quick start, links to the site. Template authoring rules (escaping) are in `CONTRIBUTING.md`.

## Development Commands

```bash
# Install dependencies
composer install

# Run tests (fail on any deprecation)
vendor/bin/phpunit
vendor/bin/phpunit tests/Component/AlertTest.php   # Single file
vendor/bin/phpunit --filter testDismissible        # Single method

# Static analysis (level max + strict rules, src and tests)
vendor/bin/phpstan analyse

# Code style
vendor/bin/php-cs-fixer fix
vendor/bin/twig-cs-fixer lint          # templates/; add --fix to apply

# Rector
vendor/bin/rector process --dry-run

# composer.json validation + normalization
composer validate --strict
composer normalize --dry-run
```

The JS tooling (husky + lint-staged at the root, the Starlight site in `docs/`) uses pnpm: its version is pinned by `packageManager` in each `package.json`, and `docs/pnpm-workspace.yaml` `allowBuilds` lists the dependencies allowed to run install scripts (pnpm fails the install on a new unlisted one).

## Architecture

The architecture, template, testing, kit, dependency and release notes live in the topic rules below.

## Code Standards

- PHP 8.2+, `declare(strict_types=1)` and the SILARHI header comment in PHP files
- PHPStan level max with strict rules, Symfony PHP-CS-Fixer ruleset with `@Symfony:risky`, Twig-CS-Fixer standard
- Rector skips `RenameClassRector`: Symfony 8.1 moves the bundle classes to `DependencyInjection\Kernel`, which 6.4 and 7.x do not have

## Topic Rules

Detailed conventions live in `.claude/rules/` and load automatically when a matching file is read. When planning or
starting something new before opening such a file (a new component above all), read the rule first.

| Rule                    | Covers                                                                      | Loads with                                                                                            |
| ----------------------- | --------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- |
| `bundle.md`             | Template path resolution, `HtmlExtension`, usage without the bundle         | `src/TablerUxComponentsBundle.php`, `src/DependencyInjection`, `tests/Standalone`                     |
| `form-theme.md`         | Form themes and form type extensions                                        | `templates/form`, `src/Form`, `tests/Form`                                                            |
| `templates.md`          | shadcn pattern, prop/block docs, `html_cva`, escaping, texts, whitespace    | `templates/components`, `tests/Component`, `translations`                                             |
| `adding-a-component.md` | Template, test, docs page and examples of a new component                   | `templates/components/Tabler`, `tests/Component`, `docs/src/content/docs/components`, `docs/examples` |
| `testing.md`            | Test suites, "without the bundle" CI job, `TestKernel`, `ComponentTestCase` | `tests`, `phpunit.xml.dist`, `.laminas-ci.json`                                                       |
| `kit.md`                | `kit/build.php`, kit recipes, `kit.yml` and the tabler-ux-kit repository    | `kit`, `.github/workflows/kit.yml`, `docs/src/content/docs/components`                                |
| `dependencies.md`       | Version ranges and floors, QA tools                                         | `composer.json`, `renovate.json`                                                                      |
| `releases.md`           | CHANGELOG entries, SemVer, tagging                                          | `CHANGELOG.md`                                                                                        |

Applies everywhere, even outside those paths:

- **User-facing changes** (component, prop, sub-component, markup or classes, fix) get a `CHANGELOG.md` entry under
  `## [X.Y.Z] - Unreleased`, with **BC break:** on breaking ones (see `releases.md`).
- **Framework dependencies** (FrameworkBundle, TwigBundle, TwigExtraBundle, Config, DI, HttpKernel) are dev
  dependencies: only the bundle class and `src/DependencyInjection/` may use them (see `bundle.md`).
- **Integration library floors** are never raised to the installed version (see `dependencies.md`).
- **Prop syntax** in templates and docs: always `name="{{ icon }}"`, never the `:prop` shorthand (see `templates.md`).
