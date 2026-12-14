---
paths:
    - 'tests/**'
    - 'phpunit.xml.dist'
    - '.laminas-ci.json'
---

# Testing

- Two suites: `unit` (`TemplateConventionsTest`, `Standalone/`, `DependencyInjection/`) and `functional` (`Component/`, `Form/`, `Functional/`: their `ComponentTestCase` is a `KernelTestCase`). The "PHPUnit without the bundle dependencies" CI job (`.laminas-ci.json`, PHP 8.4 so that ux-twig-component 3.x installs) removes the framework, TwigBundle, TwigExtraBundle, UX Icons, `symfony/config`, `symfony/dependency-injection` and `symfony/http-kernel`, then runs `unit` without the `bundle` group (tests needing `symfony/dependency-injection`, with `#[Group('bundle')]`) and with `--fail-on-skipped`, so `PlainTwigTest` must run.
- `tests/Fixtures/TestKernel.php`: enables the form component (and imports TwigBundle's `form.php`, which it skips for a dev-only `symfony/form`) and exposes `test.form.factory`; FrameworkBundle + TwigBundle + TwigComponentBundle + TwigExtraBundle + UXIconsBundle + this bundle. Its `TestKernel::WITHOUT_TWIG_EXTRA_BUNDLE` environment leaves TwigExtraBundle out, `TestKernel::FRENCH` renders in French with the bundle's catalogues only (`Functional/TranslationTest`), and `TestKernel::WITH_APP_TEMPLATES` uses `tests/Fixtures/app/templates`, whose components replace the bundle's (`Functional/TablerUxComponentsBundleTest`). UX Icons reads the SVGs of `tests/Fixtures/icons/<set>/<name>.svg` (`<set>:<name>`), so tests and documentation examples never call Iconify: add a fixture for each icon they use. Assert on the attributes of a rendered `<svg>`, not its markup, which differs between UX Icons releases. Its cache goes to the project's `var/cache/test` (Symfony's default), not the system temp directory, so parallel checkouts do not share compiled containers.
- `tests/ComponentTestCase.php`: `renderComponent('<twig:Tabler:…>')` renders a Twig snippet through the kernel's Twig, `assertHtmlSame()` (`AssertsHtmlTrait`) compares HTML ignoring whitespace around tags. One test class per component under `tests/Component/` (grouped ones: `CompositionComponentsTest`, `LayoutComponentsTest`, `ModifiersTest`…).
- `phpunit.xml.dist` sets `failOnDeprecation="true"`: a deprecation from a template (or a dependency update) fails the suite.
