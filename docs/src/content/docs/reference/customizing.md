---
title: Customizing components
description: Change a component for one usage, for the whole application, or replace its markup, and override the form themes.
sidebar:
    order: 3
---

A component changes at three levels: one usage, with its props and blocks; the whole application, with a component of
your own that renders it; or its markup, with a copy of its template.

## One usage

Props, attributes, blocks and sub-components change what one tag renders. A class you pass is merged with the ones of
the component, and a block replaces one part while the others keep rendering from their props. See
[Composition](/getting-started/composition/).

## The whole application

To give a component the same props everywhere, write an anonymous component of your own that renders it. Here every
flash message is a dismissible alert with an icon:

```twig
{# templates/components/FlashMessage.html.twig #}
{% props type = 'success', message %}

<twig:Tabler:Alert
    variant="{{ type }}"
    icon="{{ type == 'success' ? 'check' : 'alert-circle' }}"
    description="{{ message }}"
    dismissible
    {{ ...attributes }}
/>
```

`{{ ...attributes }}` forwards the attributes the tag receives, such as `class`, to `Tabler:Alert`. Then use it in
your layout:

```twig
{# templates/base.html.twig #}
{% for type, messages in app.flashes %}
    {% for message in messages %}
        <twig:FlashMessage type="{{ type }}" message="{{ message }}" />
    {% endfor %}
{% endfor %}
```

## The markup

Twig searches the bundle's templates before the application's `templates/` directory: a file of yours at
`templates/components/Tabler/Alert.html.twig`, or under `templates/bundles/TablerUxComponentsBundle/`, does not
replace the bundle's `Alert`.

To change the markup of a component, copy its template under a prefix of your own, for example from
`vendor/silarhi/tabler-ux-components/templates/components/Tabler/Alert.html.twig` to
`templates/components/App/Alert.html.twig`, and render it as `<twig:App:Alert>`. The sub-components it renders stay
the bundle's: copy them as well to change them.

To own every component, install them with the [Symfony UX Toolkit](/getting-started/installation/#with-the-symfony-ux-toolkit)
instead of the bundle: their templates are then files of your application, in `templates/components/Tabler/`.

Either way, a copy no longer follows the releases of the bundle: compare it with the new template when you upgrade.

## Form themes

The form themes are reached through the `@TablerUxComponents` namespace. To change a widget, override its block in a
form theme of your own, listed after the Tabler one. Here the help text of a field is a Bootstrap `form-text` instead of
Tabler's `form-hint`:

```yaml
# config/packages/twig.yaml
twig:
    form_themes:
        - '@TablerUxComponents/form/tabler_layout.html.twig'
        - 'form/fields.html.twig'
```

```twig
{# templates/form/fields.html.twig #}
{%- block form_help -%}
    {%- if help -%}
        <div id="{{ id }}_help" class="form-text">{{- block('form_help_content') -}}</div>
    {%- endif -%}
{%- endblock form_help -%}
```

The blocks of the Tabler themes are in `templates/form/tabler_widgets.html.twig`: `form_widget_simple` (input icons),
`number_widget` and `integer_widget` (steppers), `file_widget` (dropzones), `choice_widget_expanded` (segmented
controls and select groups) and `form_help`. Everything else comes from Symfony's Bootstrap 5 themes.

Symfony's [bundle template override](https://symfony.com/doc/current/bundles/override.html#templates) works for
these files: `templates/bundles/TablerUxComponentsBundle/form/tabler_widgets.html.twig` replaces the whole file, so
you then maintain all its blocks.
