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

- `src/TablerUxComponentsBundle.php` (`AbstractBundle`) adds the bundle's `templates/` directory to Twig's main namespace with `DependencyInjection/TemplatePathPass`, after the application's paths, so ux-twig-component's anonymous component finder resolves everything under `components/Tabler/` with the `Tabler:` prefix and an app's `templates/components/Tabler/<Name>.html.twig` replaces the bundle's (a `twig.paths` entry in `prependExtension()` would be searched before the app's `default_path`). The form themes are reached as `@TablerUxComponents/form/…`, and that namespace also lets an app template extend a component (`@TablerUxComponents/components/Tabler/…`). There are no PHP components nor configuration; the only services are twig/html-extra's `HtmlExtension` (`html_cva()`) and the form type extensions. `DependencyInjection/HtmlExtensionPass` drops that `HtmlExtension` when the app registers one (TwigExtraBundle's `twig.extension.html`, or its own service): Twig refuses an extension registered twice.
- **Without the bundle**: the framework, TwigBundle, TwigExtraBundle, `symfony/config`, `symfony/dependency-injection` and `symfony/http-kernel` are dev dependencies (with `conflict` floors for the last three). Only the bundle class and `src/DependencyInjection/` may use them: apps without a kernel (plain Twig, PHP-DI) wire TwigComponent's runtime by hand, as the README's "Without the bundle" section shows (ux-twig-component 3.2+, symfony/ux#3602). Its `ComponentFactory` and `ComponentRenderer` implement `ResetInterface` without requiring `symfony/service-contracts`, so the bundle requires it. `tests/Standalone/PlainTwigTest` uses the README's wiring: keep both in sync.
- **Form themes** (`templates/form/`, docs page `getting-started/form-theme.mdx`): `tabler_layout` and `tabler_horizontal_layout` `use` Symfony's Bootstrap 5 themes, renaming the blocks they wrap (`bootstrap_form_widget_simple`…), then `tabler_widgets.html.twig`, which holds every Tabler block and renders the components (`{% component %}`, `component()`). A component's blocks cannot call the theme's blocks (`block('form_label_content')` resolves in the component template): compute such values before the `{% component %}` tag. The options come from the form type extensions in `src/Form/Extension/`, registered by `TablerUxComponentsBundle::loadExtension()` only when `symfony/form` is installed (a `suggest`, and a dev dependency). Tests in `tests/Form/` render real forms and assert with XPath, since Symfony's markup differs between releases. The kit does not ship them.
- **shadcn composition pattern**: each component is a main template with every prop (`Alert.html.twig`) plus one sub-component per part (`Alert/Title.html.twig` → `<twig:Tabler:Alert:Title>`). Each prop of the main component has a matching block whose default renders the sub-component wrapping the prop value, so users can override a block, or the whole `content` block, to compose freely.
- Every template starts with a `{# … #}` doc comment: what it renders, usage examples and the list of props. Keep it accurate; it is the reference the documentation pages are written from.
- **Prop and block docs** (the Symfony UX Toolkit format, rendered as API tables): a `## <type> <description>` line above each prop in `{% props %}`, the type a PHPStan type without spaces (`string|null`, `'sm'|'lg'|null`, `list<array<string,mixed>>`), and a `{## <description> #}` comment as the token right before each `{% block %}`. Descriptions start with a capital letter and end with a period. A block on its own line gets the comment on the line above, closed with `-#}` so it trims the indentation in between and the output stays the same (never `{##-`); a block opened mid-line (`>{%- block content %}`) gets it inline, closed with `#}`.
- **Variants** are declared with `html_cva()` (twig/html-extra) and applied with `attributes.render('class')` so users' classes are merged. Booleans become the string keys `true`/`false`. When two axes both emit a color class (Button `appearance` × `variant`, Badge `light` × `variant`), the classes live entirely in `compound_variants` so only one wins.
- **Nullable props passed to `html_cva`** (`variant = null`, `size = null`, `animation = null`…) go through `?? ''` in `.apply({…})`: PHP 8.5 deprecates `null` as an array offset, which Cva uses for the lookup, and the suite fails on deprecations. `''` selects the same (absent) variant.
- **Escaping**: props are text and always escaped; markup only comes in through blocks and sub-components. Never `|raw` nor `{% autoescape false %}` (`tests/TemplateConventionsTest.php` fails on both, outside comments). A captured `{% set x %}…{% endset %}` is already safe: print it as `{{ x }}`, never through `|raw` and never joined with `~` for output. **Conditional attributes** go through the bag: `<td{{ attributes.without('class').defaults({'data-label': label, class: html_classes({'td-truncate': truncate}, attributes.render('class') ?? '') ?: null}|filter(v => v is not null)) }}>`, never `{% if %} attr="…"{% endif %}`; an explicit attribute then wins. Drop the absent ones with `|filter(v => v is not null)`: ux-twig-component 2.x renders `null` as a bare attribute (with a deprecation) and 3.x renders `false` as `"false"` on `aria-*`. `without()` before `defaults()`, since `defaults()` drops what `render()` printed. Boolean attributes (`disabled`, `checked`…) stay in `{% if %}`, after the bag: 2.x prints `disabled`, 3.x `disabled=""`. Classes are built with `html_classes()`, never concatenated and `|trim`med. See "Template rules" in `CONTRIBUTING.md`.
- **Built-in texts** (the `aria-label` of a close button, a placeholder, a default label) are `<component>.<text>` keys of the `TablerUxComponents` domain: `{% guard filter trans %}{% set x = 'modal.close'|trans({}, 'TablerUxComponents') %}{% else %}{% set x = 'Close' %}{% endguard %}`, the `{% else %}` holding the English message of the key (parameters: `%name%`, with `|replace({…})` in the `{% else %}`), since a plain Twig environment has no `trans` filter and would not compile the template. Their prop defaults to `null` (`label ?? x`), and an explicit attribute wins. Every key is in `translations/TablerUxComponents.{en,fr}.php` (PHP arrays, so plain-PHP translators load them too; Symfony finds the bundle's `translations/` itself; a translator without the English catalogue prints the keys); `TemplateConventionsTest` checks the guards and the catalogues. Docs: `getting-started/translation.mdx`, with the list of messages.
- **Attributes** are printed right after the previous one, `<div{{ attributes }}>` / `class="…"{{ attributes }}`: `{{ attributes }}` starts with a space (`TemplateConventionsTest`).
- **Whitespace**: each template wraps everything after its doc comment in `{% apply trim %}…{% endapply ~%}`, and the file ends with a newline (`TemplateConventionsTest`). The trim drops the blank lines between `{% props %}` and `{% set %}`, so nothing precedes the markup. The `~` keeps the final newline, which Twig drops after a plain `%}`: it stands in for the newline Twig also drops after the `{% endcomponent %}` a `</twig:…>` closing tag compiles to, so components on consecutive lines stay apart. This is deliberate, not a workaround: ux-twig-component keeps Twig's rule for the closing tag (symfony/ux#4075 was declined), and touching components are worse than the space it leaves before punctuation in running text.
- **Prop syntax** in templates and docs: always the explicit string form `<twig:Tabler:Icon name="{{ icon }}" />`, never the `:prop` shorthand.
- Front-end: components target Tabler **1.6+** (the ones added for 1.7 and 1.8 say "Requires Tabler 1.7+" or "Requires Tabler 1.8+" on their page; the docs previews and the kit use 1.8) (`@tabler/core` CSS and `tabler.js`, which bundles Bootstrap's JavaScript since 1.5) and the `@tabler/icons-webfont` font. `Icon` (so every `icon` prop) renders a name with an icon set prefix (`lucide:check`) with `<twig:ux:icon>` instead: `symfony/ux-icons` stays optional (a `suggest`), since a `<twig:…>` tag is only resolved when it renders, unlike a `ux_icon()` call, which fails to compile without the extension. Components needing third-party JavaScript (charts, datepicker, …) are out of scope (the "Not included" section of `docs/src/content/docs/getting-started/composition.md`).

## Testing

- Two suites: `unit` (`TemplateConventionsTest`, `Standalone/`, `DependencyInjection/`) and `functional` (`Component/`, `Form/`, `Functional/`: their `ComponentTestCase` is a `KernelTestCase`). The "PHPUnit without the bundle dependencies" CI job (`.laminas-ci.json`, PHP 8.4 so that ux-twig-component 3.x installs) removes the framework, TwigBundle, TwigExtraBundle, UX Icons, `symfony/config`, `symfony/dependency-injection` and `symfony/http-kernel`, then runs `unit` without the `bundle` group (tests needing `symfony/dependency-injection`, with `#[Group('bundle')]`) and with `--fail-on-skipped`, so `PlainTwigTest` must run.
- `tests/Fixtures/TestKernel.php`: enables the form component (and imports TwigBundle's `form.php`, which it skips for a dev-only `symfony/form`) and exposes `test.form.factory`; FrameworkBundle + TwigBundle + TwigComponentBundle + TwigExtraBundle + UXIconsBundle + this bundle. Its `TestKernel::WITHOUT_TWIG_EXTRA_BUNDLE` environment leaves TwigExtraBundle out, `TestKernel::FRENCH` renders in French with the bundle's catalogues only (`Functional/TranslationTest`), and `TestKernel::WITH_APP_TEMPLATES` uses `tests/Fixtures/app/templates`, whose components replace the bundle's (`Functional/TablerUxComponentsBundleTest`). UX Icons reads the SVGs of `tests/Fixtures/icons/<set>/<name>.svg` (`<set>:<name>`), so tests and documentation examples never call Iconify: add a fixture for each icon they use. Assert on the attributes of a rendered `<svg>`, not its markup, which differs between UX Icons releases. Its cache goes to the project's `var/cache/test` (Symfony's default), not the system temp directory, so parallel checkouts do not share compiled containers.
- `tests/ComponentTestCase.php`: `renderComponent('<twig:Tabler:…>')` renders a Twig snippet through the kernel's Twig, `assertHtmlSame()` (`AssertsHtmlTrait`) compares HTML ignoring whitespace around tags. One test class per component under `tests/Component/` (grouped ones: `CompositionComponentsTest`, `LayoutComponentsTest`, `ModifiersTest`…).
- `phpunit.xml.dist` sets `failOnDeprecation="true"`: a deprecation from a template (or a dependency update) fails the suite.

### Adding a component

1. `templates/components/Tabler/<Name>.html.twig` with its doc comment, `{% props %}`, `html_cva` variants and one block per prop, each prop and block documented (see "Prop and block docs"), plus `templates/components/Tabler/<Name>/<Part>.html.twig` sub-components.
2. A test in `tests/Component/<Name>Test.php` covering the all-in-one and composed usages, each variant and the attributes merge.
3. A documentation page in `docs/src/content/docs/components/<group>/<name>.mdx` (all-in-one and composed usage, props, sub-components, blocks), with a `<Since version="X.Y" />` badge under its imports, its examples in `docs/examples/<name>/` (each one of more than one line starting with a `{# templates/<domain>/<page>.html.twig #}` comment), rendered with `php docs/scripts/render-examples.php <name>`, a row in `docs/src/content/docs/reference/components.mdx`, and a link in the README's "Documentation" list. New props get a `<Since>` badge in their table row; the pages follow the "Documentation" rules of `CONTRIBUTING.md`.
4. `vendor/bin/twig-cs-fixer lint --fix` and the full test suite.

## Symfony UX Toolkit kit

The components also ship as a [Symfony UX Toolkit](https://ux.symfony.com/toolkit) kit: `ux:install alert --kit=github.com/silarhi/tabler-ux-kit` copies a component's templates into the app instead of depending on the bundle.

- `kit/build.php` generates it in `var/kit/` (or the directory given as argument): one recipe per component (`ButtonGroup` → `button-group/`), with its templates, a `manifest.json` (`copy-files` into the `%COMPONENTS_DIR%` placeholder, so the kit needs Toolkit 3.7+; recipe dependencies from the `<twig:Tabler:…>` it renders outside comments, `twig/html-extra` when it uses `html_cva` or `html_classes`) and a `README.md` converted from its documentation page (`<Example>` → a `twig {"preview":true}` code block, site links made absolute). The kit-level files (`manifest.json`, `INSTALL.md`, `README.md`, `icon.svg`) live in `kit/`.
- Every component needs exactly one documentation page named after it, or the build fails.
- `.github/workflows/kit.yml` builds and lints it with `ux-toolkit-kit-lint` (the Toolkit is installed apart: it requires PHP 8.4 and Symfony 7.4). A `vX.Y.Z` tag also pushes it to [silarhi/tabler-ux-kit](https://github.com/silarhi/tabler-ux-kit), tagged `X.Y.Z` without the `v` (Toolkit releases before 3.6 cannot install from `v` tags, symfony/ux#4074), with the `KIT_DEPLOY_KEY` secret (a deploy key with write access on that repository). That repository is read-only: never edit it by hand.
- The lint runs with `--fail-on-warning`: an undocumented prop or block fails CI.

## Code Standards

- PHP 8.2+, `declare(strict_types=1)` and the SILARHI header comment in PHP files
- PHPStan level max with strict rules, Symfony PHP-CS-Fixer ruleset with `@Symfony:risky`, Twig-CS-Fixer standard
- Rector skips `RenameClassRector`: Symfony 8.1 moves the bundle classes to `DependencyInjection\Kernel`, which 6.4 and 7.x do not have

## Dependency Constraints

- Integration libraries keep wide ranges so the CI matrix tests from the lowest to the latest supported versions: Symfony `^6.4 || ^7.0 || ^8.0`, ux-twig-component `^2.25.1 || ^3.0` (the first release escaping the attributes, which the components fill with props), Twig `^3.15 || ^4.0` (`twig/extra-bundle` and `twig/html-extra` `^3.12 || ^4.0`), `symfony/service-contracts` `^2.5 || ^3.0`. Never raise their floors to the installed version. Twig 3.15 is the floor because the `## <type> <description>` prop comments inside `{% props %}` are Twig inline comments.
- QA tools are bumped to their latest releases. `composer.lock` is not committed.

## Changelog & Releases

- **`CHANGELOG.md`** follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). Every user-facing change (new component, prop or sub-component, changed markup or classes, fix) gets an entry in the top section, titled with the next release, never a bare `[Unreleased]` (`## [X.Y.Z] - Unreleased`, its link `[X.Y.Z]: …/compare/vA.B.C...HEAD`). Prefix breaking changes (a removed or renamed prop, block or sub-component, markup users may style or test against) with **BC break:** and say what users must change. Skip dependency bumps, CI and tooling changes.
- Since 1.0 the bundle follows SemVer: a **BC break:** entry makes the release a major, new components, props and modifiers a minor, fixes a patch. Prefer adding a prop or a sub-component and deprecating the old one over breaking it in a minor.
- **Releases**: date the section and point its compare link at the tag (`compare/<previous>...<tag>`), then tag `vX.Y.Z` on `origin/main` once CI is green, with a GitHub release whose notes follow that section. Packagist updates from the GitHub hook.
