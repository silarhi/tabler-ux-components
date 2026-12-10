---
title: Upgrading
description: How to move to a newer release of Tabler UX Components, and what changed in the last releases.
---

Since 1.0, the bundle follows [Semantic Versioning](https://semver.org/spec/v2.0.0.html): only a major release (2.0)
can break compatibility, and `^1.0` takes every 1.x release. In 0.x, a minor release could, so Composer treated it as a
major one: `^0.18` does not install 0.19. Require the new release to upgrade from 0.x:

```bash
composer require silarhi/tabler-ux-components:^1.0
```

Read the [CHANGELOG](https://github.com/silarhi/tabler-ux-components/blob/main/CHANGELOG.md) first: it starts each
breaking change with **BC break:** and says what to change. Then check:

- the templates you copied to change their markup (see [Customizing components](/reference/customizing/#the-markup)):
  they keep the markup of the release you copied them from;
- the components you installed with the Symfony UX Toolkit: run `ux:install` again to compare them with the new release
  (see [Installation](/getting-started/installation/#with-the-symfony-ux-toolkit));
- the Tabler version on the front-end: a component added for a newer Tabler release says "Requires Tabler 1.7+" or
  "Requires Tabler 1.8+" on its page, and the others keep working with Tabler 1.6+.

## From 0.19 to 1.0

1.0 has the same components and markup as 0.19: change the constraint to `^1.0`, nothing else.

## From 0.17 to 0.18

A `Button` with an `href` is no longer announced as a button when it is a real link: the `<a>` loses
`role="button"`, except on a trigger (`modal`, `offcanvas`, `collapse`) and on a link that goes nowhere (no `href`,
`#`, a `javascript:` URL). Add `role="button"` to a link whose script does something else than following it, and
update the tests comparing the HTML of a button link. See [the link role](/components/actions/button/#the-link-role).

## From 0.16 to 0.17

0.17 requires `symfony/ux-twig-component` 2.25.1+ or 3.x, and changes the HTML the components render in three ways,
which only tests comparing it may notice:

- the attributes have single spaces and none before `>`: `<div class="card">` instead of `<div  class="card">`, and
  `<span class="badge" >` became `<span class="badge">`;
- an attribute you pass with the name of one the component sets (`id`, `href`, `data-bs-target`, `aria-label`…)
  replaces it instead of rendering twice, and some attributes come in another order, the boolean ones (`disabled`,
  `checked`…) last;
- the texts the components write themselves follow the language of the application when it has a translator: a
  French app renders `aria-label="Fermer"` instead of `aria-label="Close"` on the close buttons. See
  [Translation](/getting-started/translation/) for the list, and pass the prop or the attribute to keep a text.

The overrides that only translated a close button (`Alert:Dismiss`, `Modal:Close`…) are no longer needed: remove them,
or translate the `TablerUxComponents` domain of your application.

## From 0.12 to 0.15

No release from 0.13 to 0.15 breaks compatibility: they add components, props and form options. One case needs a
look: a component reads a new prop from the attribute of the same name, which it forwarded to the HTML before.

| Release | New prop               | An attribute of that name, given before, now                                       |
| ------- | ---------------------- | ---------------------------------------------------------------------------------- |
| 0.13    | `tag` on `Card`        | Sets the root element, instead of a `tag` attribute on the `<div>`                 |
| 0.13    | `tag` on `Card:Header` | Sets the element, instead of a `tag` attribute on the `<div>`                      |
| 0.14    | `tag` on `Button`      | Sets the root element, instead of a `tag` attribute on the `<button>` or the `<a>` |
| 0.14    | `tooltip` on `Card`    | Sets the `title` and `data-bs-toggle="tooltip"` of the card                        |

The components added in 0.15 (`Banner`, `CodeBlock`, `Combobox`, `Dropzone`, `FileIcon`, `PhoneInput`) and the
`combobox`, `dropzone` and `phone_input` form options require Tabler 1.8+.
