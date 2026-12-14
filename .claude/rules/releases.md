---
paths:
    - 'CHANGELOG.md'
---

# Changelog & Releases

- **`CHANGELOG.md`** follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). Every user-facing change (new component, prop or sub-component, changed markup or classes, fix) gets an entry in the top section, titled with the next release, never a bare `[Unreleased]` (`## [X.Y.Z] - Unreleased`, its link `[X.Y.Z]: …/compare/vA.B.C...HEAD`). Prefix breaking changes (a removed or renamed prop, block or sub-component, markup users may style or test against) with **BC break:** and say what users must change. Skip dependency bumps, CI and tooling changes.
- Since 1.0 the bundle follows SemVer: a **BC break:** entry makes the release a major, new components, props and modifiers a minor, fixes a patch. Prefer adding a prop or a sub-component and deprecating the old one over breaking it in a minor.
- **Releases**: date the section and point its compare link at the tag (`compare/<previous>...<tag>`), then tag `vX.Y.Z` on `origin/main` once CI is green, with a GitHub release whose notes follow that section. Packagist updates from the GitHub hook.
