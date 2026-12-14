---
paths:
    - 'templates/components/Tabler/**'
    - 'tests/Component/**'
    - 'docs/src/content/docs/components/**'
    - 'docs/src/content/docs/reference/components.mdx'
    - 'docs/examples/**'
    - 'docs/scripts/render-examples.php'
---

# Adding a component

1. `templates/components/Tabler/<Name>.html.twig` with its doc comment, `{% props %}`, `html_cva` variants and one block per prop, each prop and block documented (see "Prop and block docs"), plus `templates/components/Tabler/<Name>/<Part>.html.twig` sub-components.
2. A test in `tests/Component/<Name>Test.php` covering the all-in-one and composed usages, each variant and the attributes merge.
3. A documentation page in `docs/src/content/docs/components/<group>/<name>.mdx` (all-in-one and composed usage, props, sub-components, blocks), with a `<Since version="X.Y" />` badge under its imports, its examples in `docs/examples/<name>/` (each one of more than one line starting with a `{# templates/<domain>/<page>.html.twig #}` comment), rendered with `php docs/scripts/render-examples.php <name>`, a row in `docs/src/content/docs/reference/components.mdx`, and a link in the README's "Documentation" list. New props get a `<Since>` badge in their table row; the pages follow the "Documentation" rules of `CONTRIBUTING.md`.
4. `vendor/bin/twig-cs-fixer lint --fix` and the full test suite.
