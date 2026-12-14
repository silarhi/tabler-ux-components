---
paths:
    - 'composer.json'
    - 'renovate.json'
---

# Dependency Constraints

- Integration libraries keep wide ranges so the CI matrix tests from the lowest to the latest supported versions: Symfony `^6.4 || ^7.0 || ^8.0`, ux-twig-component `^2.25.1 || ^3.0` (the first release escaping the attributes, which the components fill with props), Twig `^3.15 || ^4.0` (`twig/extra-bundle` and `twig/html-extra` `^3.12 || ^4.0`), `symfony/service-contracts` `^2.5 || ^3.0`. Never raise their floors to the installed version. Twig 3.15 is the floor because the `## <type> <description>` prop comments inside `{% props %}` are Twig inline comments.
- QA tools are bumped to their latest releases. `composer.lock` is not committed.
