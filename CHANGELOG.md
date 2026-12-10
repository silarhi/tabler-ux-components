# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-12-10

### Changed

- First stable release, with the same API as 0.20.0: from 1.0 on, the bundle's releases follow
  [Semantic Versioning](https://semver.org/spec/v2.0.0.html), so a BC break waits for the next major release and a
  minor release only adds features.

## [0.20.0] - 2026-12-10

### Added

- `Tooltip` renders a void `tag` (`input`, `img`, `br`…) without content or closing tag:
  `<twig:Tabler:Tooltip tag="input" type="checkbox" class="form-check-input" title="Select all" />` puts the tooltip on
  the checkbox itself.
- `Modal:Header` takes a `tag` prop, `div` by default: `tag="form"` makes the header a form (`method` and `action` as
  attributes), e.g. the search field of a search modal.
- `Dropdown:Menu` takes a `tag` prop, `div` by default: `tag="ul"` renders Bootstrap's `<ul class="dropdown-menu">`, each
  entry of `items` in an `<li>`; composed, wrap each item in an `<li>`.

## [0.19.0] - 2026-12-10

### Added

- `Empty:Title` takes a `tag` prop, the element of the title (`p` by default, or `h1` to `h6`), and `Empty` forwards it
  as `titleTag`: `<twig:Tabler:Empty title="Page not found" titleTag="h1">` makes the title of a 404 page its `<h1>`.

## [0.18.0] - 2026-12-10

### Added

- `Chat:Message` takes a `width` prop, the classes sizing its bubble column after `col` (`col-lg-6` by default):
  `width="col-lg-8"` for wider bubbles, `width=""` for the whole row. `Chat` passes its own `width` to its messages.
- `Card` documents `form` and `li` for its `tag` prop, which rendered them already: `tag="form"` makes the whole card
  a form (`method` and `action` as attributes).
- `Tooltip` takes a `tag` prop, the element carrying the tooltip (`span` by default): name the target's own element
  (`tag="a" href="…"`) to put the tooltip on the target itself, with no wrapper. An attribute you pass now replaces
  the `data-bs-*` one the tooltip sets instead of rendering twice.
- `Nav` takes a `tag` prop, `ul` by default: `tag="nav"` renders a `<nav>` of plain links, its `items` without their
  `<li>`, and `tag="ol"` an ordered list. Composed, `Nav:Item` leaves its `<li>` out with `listItem="{{ false }}"`.
- `Table:Sort` takes an `href` prop, which renders a link instead of a button, for a header that reloads the page
  sorted.
- `Alert:Title`, `Card:Title`, `Modal:Title`, `Offcanvas:Title` and `Timeline:Event:Title` take a `tag` prop, the
  element of the title (`h1` to `h6`, or `div`; their heading level so far by default), and `Alert`, `Card`,
  `Card:Header`, `Modal`, `Modal:Header`, `Offcanvas`, `Offcanvas:Header` and `Timeline:Event` forward it as
  `titleTag`: `<twig:Tabler:Modal title="Edit" titleTag="h1">` makes the title of a modal page its `<h1>`.
- `Popover` takes a `tag` prop too, `span` by default: `tag="button" type="button"` makes the popover element the
  button that opens it.
- The attributes prefixed with `link:` go to the `<a>` of `Navbar:Item`, `Footer:Item`, `Pagination:Item` and
  `Breadcrumb:Item`, whose other attributes go to the `<li>`: `link:data-turbo="false"`, `link:target="_blank"`. A
  `link:class` is added to the link's own class.
- `PageHeader` takes a `container` prop, the suffix of a `container-*` around its content (none by default), for a
  header outside the page container.

### Changed

- The `titleTag` of `Page`, `PageHeader` and `PageSection` defaults to `null`, which renders the same `<h2>`: the level
  is only passed to the title when you set it, so an application template replacing `PageHeader:Title` or
  `PageSection:Title` no longer receives a `tag="h2"` attribute.
- **BC break:** a `Button` with `href` no longer gets `role="button"` when it is a real link: screen readers announced
  every link styled as a button as a button. The `<a>` keeps the role when it is a trigger (`modal`, `offcanvas`,
  `collapse`) or goes nowhere (no `href`, `#`, a `javascript:` URL). Pass `role="button"` to keep it on a link whose
  script does something else, and update the tests comparing the HTML of a button link.

### Fixed

- An attribute you pass replaces the one the component writes itself instead of rendering twice (the browser kept
  the component's) on `Accordion:Button`, `Card:Stamp`, `Dropdown:Toggle`, `Navbar:Toggler`, `NumberInput`,
  `NumberInput:Button`, `Progress:Bar`, `SegmentedControl:Item`, `Spinner`, `SwitchIcon`, `Tabs:Item`, `Tabs:Pane`
  and `Toast`: `role="presentation"` on a `Spinner`, `data-bs-toggle="offcanvas"` on a `Navbar:Toggler`.
- A `type` you pass wins over the one a component without a `type` prop sets, instead of being ignored or rendered
  twice: `type="submit"` on `Card:Btn`, `Combobox:Item` or a close button, `type="search"` on `Combobox:Search`,
  `type="radio"` on `Tag:Check` or `Table:Check`.

## [0.17.0] - 2026-12-09

### Added

- The texts the components write themselves are translatable: the `aria-label` of the close buttons (`Alert:Dismiss`,
  `Banner:Dismiss`, `Modal:Close`, `Offcanvas:Close`, `Toast:Close`, `Tag:Close`, `Dropzone:Item`), of the
  `Navbar:Toggler`, `NumberInput`, `CodeBlock:Copy`, `Carousel:Indicator`, `StarRating` and `Breadcrumb`, the labels
  of `Clipboard`, `Chat:Typing`, `Carousel:Control`, `Trending` and `ProgressSteps`, the search field and the empty
  message of `Combobox` and the title of `Dropzone`. Each one is a key of the `TablerUxComponents` domain
  (`modal.close`), translated with the `trans` filter when the application has one, and the English text otherwise (a
  plain Twig environment). The bundle ships English and French catalogues
  (`translations/TablerUxComponents.{en,fr}.php`), which Symfony loads with `symfony/translation`. A prop or an attribute you pass wins and is not translated. See
  [Translation](https://tabler-ux-components.silarhi.dev/getting-started/translation/).
- `PageHeader:Title` and `PageSection:Title` take a `tag` prop, `h1` to `h6` (`h2` by default), and `PageHeader`,
  `Page` and `PageSection` forward it as `titleTag`: `<twig:Tabler:Page title="Dashboard" titleTag="h1">` makes the
  page title the `<h1>` of the page.

### Changed

- The props holding one of these texts default to `null`, which renders the translated text: `label` and `feedback` of
  `Clipboard`, `copyLabel` of `CodeBlock`, `label` of `CodeBlock:Copy`, `searchPlaceholder` and `noResults` of
  `Combobox`, `placeholder` and `label` of `Combobox:Search`, `title` of `Dropzone`, `removeLabel` of `Dropzone:Item`,
  `decrementLabel` and `incrementLabel` of `NumberInput`, and `label` of `Chat:Typing`.
- **BC break:** the attributes a component sets only in some cases (`id`, `href`, `style`, `data-bs-*`, `aria-*`…) go
  through its attributes bag (`attributes.defaults()`), and its classes through `html_classes()`: an attribute of the
  same name you pass now replaces the component's instead of rendering a second one, and some attributes come in
  another order, the boolean ones (`disabled`, `checked`…) last. Update the tests that compare the exact HTML.
- Requires `symfony/ux-twig-component` 2.25.1+ or 3.x, the first releases escaping the values of the attributes bag,
  which now holds props.

### Fixed

- An `aria-label` passed to `Navbar:Toggler` or `Carousel:Indicator` replaces the default one instead of rendering a
  second `aria-label` attribute.
- **BC break:** the components print their attributes with single spaces and no space before `>`: `<div class="…">`
  instead of `<div  class="…">`, and `<span class="…">` instead of `<span class="…" >`. Browsers never saw the
  difference; update the tests that compare the exact HTML of a component.

## [0.16.0] - 2026-12-07

### Changed

- The application's templates now come before the bundle's: `templates/components/Tabler/Alert.html.twig` replaces the
  bundle's `Alert` wherever it renders, including inside the other components and the form themes, and can extend it
  through `@TablerUxComponents/components/Tabler/Alert.html.twig` to override one block. The bundle used to prepend its
  `templates/` directory to the Twig paths, so such a file had no effect. See
  [Customizing components](https://tabler-ux-components.silarhi.dev/reference/customizing/).

## [0.15.0] - 2026-12-02

### Added

- The components added in Tabler 1.8 (they require Tabler 1.8+):
    - `Banner`: a one-line strip at the top of the page (`.banner`), in a theme or Tabler color, `light` or `start`
      aligned, with an `icon`, a `link` and a close button that keeps it closed on the next visit with `rememberId`
      (`data-bs-banner-id`). Sub-components `Banner:Link` and `Banner:Dismiss`.
    - `CodeBlock`: a snippet of code (`.code-block`) with a header (`title`, `language`), a copy button built on the
      clipboard of `tabler.js`, `numbered` lines, `highlight`ed lines and a `scroll` max height. Sub-components
      `CodeBlock:Header`, `CodeBlock:Title`, `CodeBlock:Lang`, `CodeBlock:Copy`, `CodeBlock:Code` and `CodeBlock:Line`,
      for the output of a syntax highlighter.
    - `Combobox`: a select-like field built from a toggle and a dropdown menu (`data-bs-toggle="combobox"`), with
      `items` that take a description, an icon and a check mark, a `search` field, `multiple` selection and a hidden
      input for the form. Sub-components `Combobox:Toggle`, `Combobox:Item`, `Combobox:Search` and `Combobox:NoResults`.
    - `Dropzone`: a file field with a drop area (`data-bs-toggle="dropzone"`), its type, size and count restrictions,
      optional uploads to a `url`, and `files` rows rendered by the server. Sub-components `Dropzone:Area`,
      `Dropzone:Input`, `Dropzone:Title`, `Dropzone:Hint`, `Dropzone:List` and `Dropzone:Item`.
    - `FileIcon`: a sheet with the file format on a colored label (`.file-icon`), in two sizes and any color.
    - `PhoneInput`: a telephone field with a country picker (`data-bs-toggle="phone-input"`), its start, preferred and
      allowed countries, and a hidden input with the international number.
- Form options for these components, in the Tabler form themes: `combobox` on a `ChoiceType` rendered as a `<select>`,
  `dropzone` (`true` or the `Dropzone` props) on a `FileType`, and `phone_input` (`true` or the `PhoneInput` props) on a
  `TelType`, which then submits the international number.

## [0.14.0] - 2026-11-27

### Added

- `tag` prop on `Button`: `button`, `a`, `label` or `span`, the default `null` keeping an `<a>` with `href` and a
  `<button>` without. A `label` or a `span` gets no `type`, `href` nor `role`, and `disabled` sets the `disabled` class
  and `aria-disabled` on it. A `label` is the styled trigger of a file input, which a `<button>` cannot open:
  `<label class="btn btn-primary"><input type="file" class="visually-hidden">Import</label>`.
- `white` variant on `Badge` (`text-bg-white`), for a dark or colored background. It is solid only: with `light` it
  renders no color class, with `outline` only `badge-outline`.
- `tooltip` prop on `Card`, like `Button`'s and `Badge`'s: `title` and `data-bs-toggle="tooltip"` on the card's root,
  e.g. the hover hint of a link card, whose HTML `title` the `title` prop (the header) left out of reach. An explicit
  `data-bs-toggle` wins.

## [0.13.0] - 2026-11-27

### Added

- Tabler's colors on `Badge`'s `variant`: `blue`, `azure`, `indigo`, `purple`, `pink`, `red`, `orange`, `yellow`,
  `lime`, `green`, `teal` and `cyan`, filled (`text-bg-{color}`), `light` (`bg-{color}-lt`) and `outline`
  (`badge-outline text-{color}`), so in the `items` of `Badge:List` too. `Avatar`'s `variant` takes them as well
  (`bg-{color}-lt`), like its `color`.
- `tag` prop on `Card`: `div` (the default), `article`, `section`, `aside`, `nav` or `details`; `href` still renders an
  `<a>`. `Card:Header` takes `tag` too, `div`, `header` or `summary`: a `tag="details"` card with a `tag="summary"`
  header collapses without JavaScript.

## [0.12.0] - 2026-11-27

### Added

- `tooltip` prop on `Badge`, `Icon`, `Avatar` and `Status`, like `Button`'s: `title` and `data-bs-toggle="tooltip"` on
  the component's own root element, with no wrapper (unlike `Tooltip`'s `<span>`), so it fits in button and input
  groups. A `dot` or `iconOnly` badge also gets it as its `aria-label`; an icon gets `role="img"` and the text as its
  `aria-label`, unless it is given `aria-hidden`; on an avatar with a `name`, it replaces the `title` and the name stays
  the `aria-label`. Explicit attributes win over the generated ones.
- `tooltip` key in the `items` of `Avatar:List` and `Badge:List`.

## [0.11.0] - 2026-11-27

### Changed

- `symfony/framework-bundle`, `symfony/twig-bundle` and `twig/extra-bundle` are no longer required: the components only
  need Twig, `twig/html-extra` and UX Twig Component, and from UX Twig Component 3.2 they render in a plain Twig
  environment, without a kernel nor `symfony/dependency-injection` (see "Without the bundle" in the README). In a
  kernel, the bundle registers `html_cva()` (twig/html-extra's `HtmlExtension`) itself unless TwigExtraBundle or the
  app already does, so nothing changes. `conflict` keeps `symfony/config`, `symfony/dependency-injection` and
  `symfony/http-kernel` at 6.4+, and `symfony/service-contracts` is required, which UX Twig Component's runtime uses
  without requiring it.

## [0.10.0] - 2026-11-26

### Added

- `items` prop on `Breadcrumb`: `{label, href?, active?, icon?}` entries, the last one the current page unless an entry sets `active`, and an `icon` prop on `Breadcrumb:Item`.
- All-in-one `Dropdown`: `label`, `icon` and `variant` props for the toggle and an `items` prop for the menu, with `toggle` and `menu` blocks.
- `items` prop on `Dropdown:Menu`: `{label, href?, icon?, active?, disabled?, badge?}` links, `{divider: true}` separators and `{header: '…'}` labels.
- `items` prop on `Nav`: `{label, href?, icon?, active?, disabled?, badge?, keep?}` entries, and an `icon` prop on `Nav:Item` (`nav-link-icon`).
- `overflow` prop on `Nav`, which moves the items that do not fit into a More dropdown (`nav-overflow`, Tabler 1.7+), and a `keep` prop on `Nav:Item` (`nav-overflow-keep`).
- `items` and `id` props on `Tabs`: `{label, id?, icon?, active?, text?, disabled?}` entries rendered as the tab bar and its panes (`panes` block), pane ids defaulting to `<id>-<n>`.
- `icon` and `disabled` props on `Tabs:Item`.
- `Button` `icon` and `iconEnd` props, rendered with `Icon` (`icon`, `icon icon-end`), with matching blocks: an `iconOnly` button with an `icon` needs no children.
- `Button` `modal`, `offcanvas` and `collapse` props, taking the id of the element the button opens (`data-bs-toggle`, `data-bs-target`, `aria-controls`, and `aria-expanded` for `collapse`), and a `tooltip` prop (`title` and `data-bs-toggle="tooltip"`, the `aria-label` of an icon-only button); a trigger takes precedence over `tooltip`, and explicit attributes win over the generated ones.
- `Badge` `icon` prop, rendered with `Icon`, with a matching block.
- `Avatar` `name` prop: the initials of the name without an `image` or children, and `role="img"`, `title` and `aria-label`.
- `Avatar` `color` prop: one of Tabler's colors (`bg-{color}-lt`), or `auto` to pick a stable one from the `name`.
- `Avatar:List` and `Badge:List` `items` props, rendering an `Avatar` or a `Badge` for each entry.
- `Kbd` renders a keyboard key (`<kbd>`), or with `keys` (`'ctrl+k'` or a list) a shortcut: a `Kbd:Group` (`.kbd-group`) of `Kbd:Key`. Requires Tabler 1.7+.
- `NumberInput` renders Tabler's number field (`.number-input`, `data-bs-toggle="number-input"`) with its decrease and increase buttons server-side: `name`, `value`, `min`, `max`, `step`, `size`, `disabled`, `readonly`, `repeat`, with `NumberInput:Button` and `NumberInput:Input` to compose. Requires Tabler 1.7+.
- `InputIcon` puts an icon, or a spinner with `loader`, at the start or the end of a text field (`.input-icon`), with `InputIcon:Addon`; its content replaces only the input, so a Symfony form widget keeps the icon.
- `Selectgroup` renders radios or checkboxes styled as buttons (`.form-selectgroup`) from `items`, in the default, `pills` or `boxes` style, with `Selectgroup:Item`, `Selectgroup:Label` and `Selectgroup:Check`.
- `TextShimmer` renders a label with a sweeping highlight (`.text-shimmer`), with an optional `loader` (`TextShimmer:Loader`) and `live` for screen readers. Requires Tabler 1.7+.
- `Page` component, the shell of an app page: a `navbar` block, then a `.page-wrapper` with a `PageHeader` (`title`, `pretitle` props, `actions` block), the children in a `<main class="page-body">` container and a `footer` block; `container`, `fluid` (`layout-fluid`) and `center` (`page-center`) props, and the `Page:Wrapper` and `Page:Body` sub-components.
- `Footer` component: a `copyright` line and `links` on the start side, `endLinks` on the end side, a `transparent` modifier (`footer-transparent`) and a `container` prop, with the `Footer:Links` and `Footer:Item` sub-components.
- `HoverGallery`, several images in the space of one, switched as the pointer moves across them, from `images` (`{src, alt}`) or `HoverGallery:Item`s; `indicators` adds a bar per image. Requires Tabler 1.7+.
- `ImageLabel`, a short text or an icon pinned to a corner of an image, from `src`, `alt`, `width`, `label`, `icon`, `position` and `variant`, with `ImageLabel:Image` and `ImageLabel:Label` (`iconOnly` for a square icon label named for assistive technology). Requires Tabler 1.7+.
- `MockupBrowser`, a browser window frame around a screenshot, from `url`, `icon`, `src`, `alt` and `size="sm"`, with `MockupBrowser:Toolbar`, `MockupBrowser:Controls`, `MockupBrowser:Url` and `MockupBrowser:Body`. Requires Tabler 1.7+.
- `Flag`, a country, territory or organisation flag from its `code` (lowercased), with the avatar sizes and a `label` for its accessible name; without one, it gets `aria-hidden="true"`. Requires Tabler's flags plugin (`tabler-flags.css`).
- `List` takes `icon`, for icons instead of bullets (`list-icon`, `list-icon-inline` with `inline`), and `variant` for the color of the markers; `List:Item` takes an `icon` and its `variant`, with an `icon` block. Requires Tabler 1.7+.
- `ListGroup:Item` renders a row of slots from `title`, `description`, `icon` and `meta`, with `media`, `body`, `meta` and `actions` blocks, and takes `tag="label"`; `items` accepts the same keys. The slots are `ListGroup:Media`, `ListGroup:Content`, `ListGroup:Title` (an `<a>` with `href`), `ListGroup:Description` and `ListGroup:Meta`. Requires Tabler 1.7+.
- `ListGroup` takes `size` (`sm`, `lg`) and `selectable`, with `ListGroup:Check`, a checkbox or radio that marks its item active, and `ListGroup:Nested` (`collapse`, `show`) for indented items under a parent. `ListGroup:Actions` takes `tag` (`div`, `span`) for the actions slot. Requires Tabler 1.7+.
- `Datagrid` takes `horizontal` (`datagrid-horizontal`) and `cols`, a fixed number of columns from 1 to 4 (`datagrid-cols-{n}`). Requires Tabler 1.7+.
- `Toast` takes `urgent`, for `role="alert"` and `aria-live="assertive"`.
- Symfony form themes, `@TablerUxComponents/form/tabler_layout.html.twig` and `tabler_horizontal_layout.html.twig`, built on Symfony's Bootstrap 5 themes: Tabler's `form-hint` for `help`, and the widgets of new form options, rendered with the components. Requires `symfony/form`, now suggested:
    - `icon`, `icon_position` and `loader` on any field: the input in an `InputIcon`.
    - `stepper` on `IntegerType` and `NumberType`: the input in a `NumberInput` (Tabler 1.7+).
    - `choice_style` on an expanded `ChoiceType`: a `SegmentedControl` (`segmented`) or a `Selectgroup` (`selectgroup`, `pills`, `boxes`), with `choice_icon` for an icon per choice.
    - `switch` on `CheckboxType`: a toggle switch (`form-switch`).
- `SegmentedControl:Option`, a radio or checkbox segment (`nav-link-input` and its `<label class="nav-link">`) for a segmented control that picks a value in a form; the input stays focusable. `SegmentedControl` takes a `role` attribute (`radiogroup`) instead of `tablist`.
- `Selectgroup:Item` forwards the attributes prefixed with `input:` (`input:id`, `input:required`…) to its input.

### Changed

- **BC break:** `Toast` renders `role="status"` instead of `role="alert"` (still `aria-live="polite"`), as Tabler does since 1.7.1, so screen readers announce it without interrupting. Pass `urgent` for an error that must interrupt (`role="alert"`, `aria-live="assertive"`), and update tests that query the toast by the `alert` role.
- **BC break:** `title` is now a prop of `ListGroup:Item`, the first line of its content slot. A `title="…"` HTML attribute passed to an item now renders the slot layout instead of a tooltip.
- The Symfony UX Toolkit kit requires `@tabler/core` 1.7+ (was 1.6+), for the components added in this release.

## [0.9.0] - 2026-11-20

### Added

- The header sub-components take their parts as props, with one block per part, so a composed card, modal, offcanvas or toast no longer needs to spell out its header:
    - `Card:Header` takes `title` and `subtitle` (the two then stack in a `<div>`), with `title`, `subtitle` and an empty `actions` block for a `Card:Actions`.
    - `Modal:Header` and `Offcanvas:Header` take `title` and `dismissible` (`true` by default), with `title` and `close` blocks.
    - `Toast:Header` takes `title`, `time` and `dismissible` (`true` by default), with `title`, `time` and `close` blocks.
- `Toast:Title` (`<strong class="me-auto">`) and `Toast:Time` (`<small class="text-secondary">`).
- `Card` takes a `subtitle`, rendered under the title.
- `Toast` takes `title`, `time`, `text` and `dismissible`, with `header` and `body` blocks, so `<twig:Tabler:Toast title="Backup" text="Done." />` renders a whole toast. Children still replace the `content` block.

### Changed

- `Card`, `Modal` and `Offcanvas` render their header from `title` through the props of `Card:Header`, `Modal:Header` and `Offcanvas:Header`; the markup is unchanged.
- The Symfony UX Toolkit kit installs the components into the `%COMPONENTS_DIR%` placeholder, so the `ux_toolkit.components` options of the Toolkit apply to it. It requires Toolkit 3.7 or later.
- A `Modal:Header`, `Offcanvas:Header` or `Toast:Header` used without children now renders a close button, unless `dismissible` is `false`. With children, the output is unchanged.

## [0.8.0] - 2026-10-13

### Added

- `Icon` renders a name with an icon set prefix (`lucide:circle-check`, `mdi:account`, `tabler:check`…) as an inline `<svg>` with [Symfony UX Icons](https://symfony.com/bundles/ux-icons/current/index.html), with the same `variant`, `size` and `animation` classes and Tabler's `icon` class. Every `icon` prop takes these names too. `filled` picks `tabler:{name}-filled` in the `tabler` set. Names without a prefix still use the webfont. Requires `symfony/ux-icons`, now suggested.

### Fixed

- The Symfony UX Toolkit kit requires `@tabler/icons-webfont` 3.36.1+ (was 3.0+), the first release with the filled icons that `<twig:Tabler:Icon filled>` uses.

## [0.7.1] - 2026-10-13

### Fixed

- The README of the Symfony UX Toolkit kit installs `symfony/http-client` along with `symfony/ux-toolkit`: the Toolkit needs it, and PHP's `zip` extension, to download the kit from GitHub.

## [0.7.0] - 2026-10-13

### Added

- Every prop and block is documented in its template, with a `## <type> <description>` comment in `{% props %}` and a `{## … #}` comment above each block, the format the Symfony UX Toolkit renders as API tables.
- A [Symfony UX Toolkit](https://ux.symfony.com/toolkit) kit, published to [silarhi/tabler-ux-kit](https://github.com/silarhi/tabler-ux-kit) on each release: `php bin/console ux:install alert --kit=github.com/silarhi/tabler-ux-kit` copies a component's templates into your application, without depending on this bundle.

### Changed

- Requires `twig/twig` 3.15+ (was 3.12+): the prop comments are Twig inline comments.

## [0.6.0] - 2026-10-12

### Changed

- **BC break:** `List:Item`'s `inline` defaults to the `inline` of its `List`: the items of `<twig:Tabler:List inline>` no longer need `inline` each. Pass `inline="{{ false }}"` to keep an item out of the row.

## [0.5.0] - 2026-10-12

### Added

- `Accordion` `level` and `toggleIcon`, and the same keys on its `items` entries, for the generated items.
- `ButtonGroup:Toggle` forwards the attributes prefixed with `label:` (e.g. `label:title`, `label:data-bs-toggle`) to its `<label>`, so a tooltip sits on the visible button instead of the hidden input.

### Changed

- **BC break:** an `Accordion` without `id` gets a random one (`accordion-<n>`) instead of rendering none, and its generated items use it as their `data-bs-parent`: they now close each other, like those of an accordion with an `id`. Pass `alwaysOpen` to keep them independent, or an `id` for stable ids.

### Fixed

- Two `Accordion`s without `id` gave their items the same ids (`accordion-1`, `accordion-2`…).
- A composed `StarRating` without `aria-label` was labelled "0 out of 5": it now gets no default label, and gets `role="img"` only with its own `aria-label`.

## [0.4.0] - 2026-10-12

### Added

- `StarRating` and `StarRating:Star` `filled`, passed to their icons.

### Changed

- **BC break:** `Icon`'s `filled` renders `ti-filled ti-filled-{name}` instead of `ti ti-{name}-filled`, which `@tabler/icons-webfont` dropped in 3.36.1. The filled icons are now a separate font: compile its `tabler-icons-filled.scss` with `$ti-prefix: 'ti-filled'` (see the Icon page of the documentation). On webfont 3.36.0 or older, keep `filled` off and pass the `-filled` name instead: `<twig:Tabler:Icon name="star-filled" />`.

## [0.3.0] - 2026-10-12

### Added

- Components: `ButtonGroup` (+ `Toggle`), `ButtonList`, `ButtonToolbar`, `Accordion` (with an `items` all-in-one mode), `Tag`, `Trending`, read-only `StarRating`, `ListGroup`, `Chat` (with a `messages` all-in-one mode and a typing indicator) and `Mention`.
- Tabler 1.6 modifiers on navigation, feedback and layout components:
    - `Tabs` `underline`, `bordered`, `fill`; `SegmentedControl` `vertical` and `size`.
    - `Progress` `striped`, `animated`, `separated`; `Progress:Bar` `striped` and `animated`.
    - `Pagination` `size`; `Pagination:Item` `direction` (prev/next with `rel`), `title` and `subtitle` for a named pager.
    - `Dropdown` `direction`; `Dropdown:Menu` `arrow`, `dark`, `scrollable`, `card`; `Dropdown:Item` `icon`; `Dropdown:Toggle` `split`; new `Dropdown:Text`, `Dropdown:Columns` and `Dropdown:Column`.
    - `Modal` `blur` and `size="fullscreen"`; `Button` `appearance="link"`, `floating`, `animateIcon`; `Icon` `size` and `filled`.
    - `Card` `borderless`, `transparent`, `stacked`, `active`, `inactive`, `rotate`, `link`; `Card:Body` `scrollable`; new `Card:Img`, `Card:Stamp`, `Card:Progress`, `Card:Meta` and `Card:Btn`.
    - New `Avatar:List`, `Avatar:Brand` and `Avatar:Upload`; `Breadcrumb` `bullets`, `Divider` `spaceless`, `Tracking` `squares`, `Empty` `bordered` with `Empty:Header` / `Empty:Img`, and `Toast:Container`.
- The last Tabler 1.6 classes:
    - `Button` `appearance="action"` (`btn-action`) and a `ButtonActions` wrapper.
    - `Card:ImgOverlay` (`dark`), `Card:Cover` (`image`, `blurred`), `Card:Code`, `Card:Tabs`, and `Card:Img` `position="full"`.
    - `Table` `card` (`card-table`) and `Table:Cell` (`label` for stacked rows, `truncate`).
    - `Progress:Stacked` (`separated`) and `Progress:Segment`, Bootstrap 5.3's `progress-stacked` markup.
    - `Dropdown:Indicator`, `Avatar` `cover`, and a plain `List` + `List:Item` (`separated`, `inline` with `dots`, `unstyled`, `ordered`).
- `Dropdown:Item` `tag`: `button` or `label` for an item that is not a link, such as one holding a checkbox or a radio in a `Dropdown:Indicator`.

### Changed

- **BC break:** `Alert`'s `icon` prop takes a Tabler icon name, rendered through `<twig:Tabler:Icon>`. Markup passed to it (`icon="<svg …>"`) is now escaped: move it to the `icon` block (`<twig:block name="icon"><twig:Tabler:Alert:Icon>…</twig:Tabler:Alert:Icon></twig:block>`).
- No template bypasses Twig's autoescaping any more: components that switch between `<a>`, `<button>` and `<span>` render a dynamic tag with their content defined once.
- **BC break:** `Dropdown:Toggle` renders a `<button type="button">` instead of an `<a href="#">`: CSS or tests targeting `a.dropdown-toggle` must target `.dropdown-toggle`. `SegmentedControl:Item` defaults to `type="button"`, so neither submits an enclosing form.
- `Pagination:Item` puts `aria-current="page"` on the link instead of the `<li>`, as Tabler's documentation requires.

### Fixed

- Components rendered blank lines before their markup, which added a space before a component in running text. Each still ends with one line break, so components on consecutive lines stay apart.
- `Card` and `Modal` dropped their status bar when given children.
- `Avatar`, `Progress:Bar`, `Carousel:Indicator`, `Tag:Avatar`, `Mention:Avatar`, `Mention:App` and `Avatar:Brand` dropped a user `style` attribute instead of merging it.
- `Toast` carried `data-bs-toggle="toast"` on its root, which tabler.js treats as a trigger.
- `StarRating`: `max="0"` rendered two stars, and the default `star-filled` icon, which no longer exists after icons-webfont 3.36.0, rendered empty stars (the default is now `star`).
- `Trending`: a Unicode minus is a decrease, a zero with a decimal comma is neutral, and a value that is not a number (e.g. `N/A`) is neutral instead of an increase.
- `ListGroup:Item` with both `href` and `button` no longer puts `type="button"` or a bare `disabled` on the link; a disabled `Pagination:Item` is an `<a aria-disabled>` without `href`, and an active one keeps `aria-current`.
- `Chat:Message` wraps long messages instead of dropping them under the avatar, and `Chat:Typing` no longer stretches across `Chat:Bubbles`.
- `Card:Cover` and `Progress:Segment` dropped a user `style` attribute; `Card:Cover` wraps its content in a `position-relative` `<div>`, so text stays above the darkening overlay; `Progress:Segment`'s fill no longer carries a second, unnamed `role="progressbar"`.
- `Accordion:Header` falls back to `<h3>` for a level outside 1 to 6, and `Tag`'s checkbox no longer gets `aria-label="true"` on older ux-twig-component releases when the tag has no label.

## [0.2.0] - 2026-10-12

### Added

- Components: `Legend`, `Signal`, `Sparkline` (the `data-bs-*` attributes tabler.js draws an inline chart from), `ProgressSteps`, `Clipboard` and `PageSection`.
- `Alert:Link`, `Alert:Action` and `Alert:List`; `Badge` `outline`, `dot`, `iconOnly`, `notification`, `blink` and `Badge:List`; `Status` `lite`, `muted`, the palette colors and `Status:Indicator`.
- `Table` `mobile`, `center`, `borderless`, `transparent`, `nowrap`, `selectable`, `size="sm"`, with `Table:Sort` and `Table:Check`.
- Tabler 1.5 and 1.6 modifiers on existing components:
    - `Button` `default` variant and `xl` size; `Alert` `minor`; `Avatar` `square` and the `xxs` / `2xl` sizes; `Progress` `lg` and `xl`.
    - `Card` `gradient` (bare, theme color or preset), `gradientDirection`, `gradientAnimated` and `dashed`.
    - `SwitchIcon` `loading`, `active` and every `slide-*` animation.
    - `Offcanvas` `narrow`, `floating`, and a `footer` prop and block with `Offcanvas:Footer`.
    - `Navbar` `vertical` (sidebar), `folded` and `floating`, with `Navbar:SectionTitle`, `Navbar:Side`, `Navbar:Footer` and a `side` block on `Navbar:Nav`.

### Changed

- The components target Tabler **1.6+** and its `tabler.js`, which bundles Bootstrap's JavaScript since Tabler 1.5: do not load `bootstrap.js` next to it.
- `SwitchIcon` renders `type="button"` and an initial `aria-pressed`, so it no longer submits an enclosing form; active `Navbar:Item` links carry `aria-current="page"`.

### Removed

- **BC break:** `Table`'s `cards` prop: the `.table-cards` class it added is defined by no Tabler stylesheet. Remove the prop.

### Fixed

- Classes Tabler does not define: `Alert:Title` renders `.alert-heading` instead of `.alert-title`, `Alert:Description` uses `.alert-description` instead of `text-secondary`, and `Badge` `light` no longer adds `text-*-lt-fg`.
- `Alert:Dismiss` is a `<button type="button">` instead of an `<a>` without `href`, so it can be reached with the keyboard.

## [0.1.0] - 2026-10-12

First release: Tabler components as anonymous Symfony UX Twig Components (`<twig:Tabler:…>`), each with an all-in-one form driven by props and sub-components for fine-grained composition. Alert, Avatar, Badge, Breadcrumb, Button, Card, Carousel, Datagrid, Divider, Dropdown, Empty, Icon, Modal, Nav, Navbar, Offcanvas, PageHeader, Pagination, Placeholder, Popover, Progress, Prose, Ribbon, SegmentedControl, Spinner, Status, Step, SwitchIcon, Table, Tabs, Timeline, Toast, Tooltip and Tracking. Requires PHP 8.2+, Symfony 6.4 / 7.x / 8.x, Symfony UX Twig Component 2.21+ / 3.x and Twig 3.12+.

[1.0.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.20.0...v1.0.0
[0.20.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.19.0...v0.20.0
[0.19.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.18.0...v0.19.0
[0.18.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.17.0...v0.18.0
[0.17.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.16.0...v0.17.0
[0.16.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.15.0...v0.16.0
[0.15.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.14.0...v0.15.0
[0.14.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.13.0...v0.14.0
[0.13.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.12.0...v0.13.0
[0.12.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.11.0...v0.12.0
[0.11.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.10.0...v0.11.0
[0.10.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.9.0...v0.10.0
[0.9.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.8.0...v0.9.0
[0.8.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.7.1...v0.8.0
[0.7.1]: https://github.com/silarhi/tabler-ux-components/compare/v0.7.0...v0.7.1
[0.7.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.6.0...v0.7.0
[0.6.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.5.0...v0.6.0
[0.5.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.4.0...v0.5.0
[0.4.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.3.0...v0.4.0
[0.3.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.2.0...v0.3.0
[0.2.0]: https://github.com/silarhi/tabler-ux-components/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/silarhi/tabler-ux-components/releases/tag/v0.1.0
