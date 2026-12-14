---
paths:
    - 'templates/form/**'
    - 'src/Form/**'
    - 'tests/Form/**'
    - 'docs/src/content/docs/getting-started/form-theme.mdx'
---

# Form themes

- **Form themes** (`templates/form/`, docs page `getting-started/form-theme.mdx`): `tabler_layout` and `tabler_horizontal_layout` `use` Symfony's Bootstrap 5 themes, renaming the blocks they wrap (`bootstrap_form_widget_simple`…), then `tabler_widgets.html.twig`, which holds every Tabler block and renders the components (`{% component %}`, `component()`). A component's blocks cannot call the theme's blocks (`block('form_label_content')` resolves in the component template): compute such values before the `{% component %}` tag. The options come from the form type extensions in `src/Form/Extension/`, registered by `TablerUxComponentsBundle::loadExtension()` only when `symfony/form` is installed (a `suggest`, and a dev dependency). Tests in `tests/Form/` render real forms and assert with XPath, since Symfony's markup differs between releases. The kit does not ship them.
