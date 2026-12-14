---
paths:
    - 'src/TablerUxComponentsBundle.php'
    - 'src/DependencyInjection/**'
    - 'tests/DependencyInjection/**'
    - 'tests/Standalone/**'
    - 'tests/Functional/TablerUxComponentsBundleTest.php'
    - 'tests/Fixtures/app/**'
    - 'composer.json'
    - 'README.md'
    - 'docs/src/content/docs/reference/customizing.md'
    - 'docs/src/content/docs/reference/services.mdx'
---

# Bundle wiring

- `src/TablerUxComponentsBundle.php` (`AbstractBundle`) adds the bundle's `templates/` directory to Twig's main namespace with `DependencyInjection/TemplatePathPass`, after the application's paths, so ux-twig-component's anonymous component finder resolves everything under `components/Tabler/` with the `Tabler:` prefix and an app's `templates/components/Tabler/<Name>.html.twig` replaces the bundle's (a `twig.paths` entry in `prependExtension()` would be searched before the app's `default_path`). The form themes are reached as `@TablerUxComponents/form/…`, and that namespace also lets an app template extend a component (`@TablerUxComponents/components/Tabler/…`). There are no PHP components nor configuration; the only services are twig/html-extra's `HtmlExtension` (`html_cva()`) and the form type extensions. `DependencyInjection/HtmlExtensionPass` drops that `HtmlExtension` when the app registers one (TwigExtraBundle's `twig.extension.html`, or its own service): Twig refuses an extension registered twice.
- **Without the bundle**: the framework, TwigBundle, TwigExtraBundle, `symfony/config`, `symfony/dependency-injection` and `symfony/http-kernel` are dev dependencies (with `conflict` floors for the last three). Only the bundle class and `src/DependencyInjection/` may use them: apps without a kernel (plain Twig, PHP-DI) wire TwigComponent's runtime by hand, as the README's "Without the bundle" section shows (ux-twig-component 3.2+, symfony/ux#3602). Its `ComponentFactory` and `ComponentRenderer` implement `ResetInterface` without requiring `symfony/service-contracts`, so the bundle requires it. `tests/Standalone/PlainTwigTest` uses the README's wiring: keep both in sync.
