# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## 0.8.5 Under development

## 0.8.4 December 11, 2026

- perf: validate enum-backed attributes with `Validator::oneOfEnum()` and require `ui-awesome/html-helper` `^0.7.9`.

## 0.8.3 December 10, 2026

- chore: update `.gitattributes` and `.gitignore` for improved file handling and exclusions.
- chore: standardize comments in configuration files and update dependency ignore rules.
- feat: add `HasDecoding` trait for the `decoding` attribute, validated against the `Decoding` enum.

## 0.8.2 November 15, 2026

- docs: link `README.md` feature images to their public sources.

## 0.8.1 November 14, 2026

- chore: update dependencies and remove unused configuration files.
- chore: remove obsolete scaffold tooling and align package maintenance checks with PHP Forge conventions.
- docs: refactor documentation in attributes and traits.
- docs: add AI guidance and discovery, refresh `README.md` status badges, and clarify attribute contracts.

## 0.8.0 July 31, 2026

- docs: simplify the upgrade guide around consumer-facing API changes.
- chore!: update dependencies in `composer.json`.

## 0.7.0 July 29, 2026

- refactor!: remove the unused ElementAttribute REFERRERPOLICY and SRC cases duplicated by the Attribute enum.
- refactor!: remove the unused exception message cases and consolidate the non-empty key message on ui-awesome/html-helper.
- test: freeze every public enum surface with contract coverage.
- refactor!: narrow the Type enum to the 22 `<input>` control types, removing the script token, MIME, and `<ol>` marker cases.

## 0.6.2 July 21, 2026

- chore: migrate to `yii2-extensions/scaffold` consumer model with `php-forge/baseline` and `php-forge/coding-standard ^0.3@dev`.
- fix: remove `phpunit.xml` from `.gitignore`.
- docs: update changelog format to reference Conventional Commits.
- chore: update dependencies and configuration files.
- docs: Correct image source order in `README.md` for feature overview.
- docs: add Facebook follow badge to `README.md`.
- docs: update logo link in `README.md` to use an anchor tag.
- ci: migrate GitHub workflows to pinned reusable quality and security checks.
- chore: update codespell configuration and bump baseline version to `0.1.7`.

## 0.6.1 May 01, 2026

- fix(deps): update `ui-awesome/html-mixin` requirement to `^0.6`.

## 0.6.0 April 30, 2026

- feat: add common attribute traits for blocking, media, type, nonce, integrity, referrer policy, source, target, link preload, metadata, form, and selectable attributes.
- feat: add enum values for autocomplete, type, and shared attribute allow-lists.
- feat: add prefixed `aria-*`, `data-*`, and `on*` attribute support.
- feat: add autocapitalize, autocorrect, selected, label, and for attribute APIs.
- fix: support `Stringable`, `UnitEnum`, and boolean values consistently in attribute setters.
- refactor: migrate attribute setters and tests to the simplified `addAttribute()` API.
- refactor: remove element, form, media, and interactive element-specific traits now owned by `ui-awesome/html`.
- refactor: move element-specific enum cases from `Attribute` to `ElementAttribute`.
- refactor: rename boolean attribute traits from `Has*` to `CanBe*` for clearer API names.
- refactor: rename image size traits to `HasImageSizes` and `HasImageSrcSet`.
- docs: standardize attribute PHPDoc and clarify value types across traits and enums.
- test: standardize test PHPDoc, provider organization, exception names, and attribute assertions.
- chore: update `ui-awesome/html-helper` to the stable `^0.7` constraint.
- refactor: align attributes, docs, tests, and release tooling with the current package scope.
- docs: update `UPGRADE.md` guide to reflect breaking changes and new attribute APIs.

## 0.5.2 January 29, 2026

- chore: add `php-forge/coding-standard` to development dependencies for code quality checks.
- docs: add automated refactoring guidance with Rector to the testing documentation.
- docs: update testing examples for running Composer scripts with arguments and align `.styleci.yml`.
- chore: remove the redundant `actionlint` ignore rule and simplify the Rector Composer script.

## 0.5.1 January 20, 2026

- chore: add `php-forge/support` as a development dependency and update related tests.

## 0.5.0 January 19, 2026

- feat: add href, crossorigin, decoding, fetchpriority, and other element attribute traits.
- feat: add attribute traits moved from `ui-awesome/html-core`.
- feat: add `HasForm` and shared form-related attribute APIs.
- docs: add development guide, sync metadata instructions, and improved testing documentation.
- docs: refresh SVG feature descriptions for MDN alignment.
- docs: clarify `Crossorigin` and `ElementAttribute` enum documentation.
- docs: standardize trait, enum, and test documentation.
- fix: use `getAttribute()` consistently in tests.
- chore: update `ui-awesome/html-helper` to `0.2`.

## 0.4.0 December 27, 2025

- chore: update `ui-awesome/html-helper` constraint to `^0.6`.

## 0.3.0 December 26, 2025

- refactor: improve codebase performance and maintainability.
- docs: improve HTML attribute test suite documentation.
- docs: add the StyleCI badge to `README.md`.

## 0.2.0 March 30, 2024

- chore: update `ui-awesome/html-helper` to `0.2`.

## 0.1.3 March 16, 2024

- fix: allow `data-*` attributes to accept `true` values when the `id` attribute is used.

## 0.1.2 March 14, 2024

- feat: add `HasAriaCurrent` trait and `ariaCurrent()` method.
- fix: change test attribute visibility to public.
- fix: remove dead code from `HasAriaCurrent`.
- fix: change the branch alias to `1.0-dev` in `composer.json`.
- fix: remove redundant abstract methods from data classes.

## 0.1.1 March 07, 2024

- fix: add boolean typing and default values to data attribute helper methods.

## 0.1.0 March 05, 2024

- feat: initial development release.
