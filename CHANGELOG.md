# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Changed

- New passwords must be at least 15 characters long, and must not appear in a
  known data leak.
- Sped up the home page by loading items for all sections in one query and
  computing average turnaround without hydrating every item.
- Sped up the history page by loading sections in one query.
- Updated 3rd party dependencies.

### Fixed

- Yearly summary on the home page no longer lists empty years before the
  first completed item.
- Passwords changed on the website no longer lose leading and trailing spaces.
- Added the missing doctype, so browsers no longer render pages in quirks mode.
- Login form is vertically centered again.
- Printed chart is no longer fuzzy.
- Select All and Select None work for users with no completed items, and for
  tasks that were ticked or unticked by hand.
- Forms keep what was entered when a save fails.
- The task list reports an error when it can't be loaded, instead of showing
  "No Items".
- Bulk add no longer adds some of the tasks when a save fails.

### Removed

- Re-activating a section no longer allows users to reset the creation times of
  tasks.

### Security

- Content-Security-Policy no longer allows every script and stylesheet on
  cdnjs, only the ones that the app uses.
- Fixed a login error that revealed whether a username exists.
- Removed unused web routes to the private storage folder.
- Throttled password changes.
- Users can no longer change other users' items, or add items to other users'
  sections.

## [3.0.0] - 2026-11-22

### Added

- Added proper model timestamps using Claude Code.

### Changed

- Converted from Symfony 5.4 to Laravel 13 using Claude Code.
- Hide inactive sections when adding new items.
- Split the Account edit page into two pages.
- Split the GET and POST endpoints into separate methods using Claude Code.
- Switched from jsdelivr to cdnjs.
- Switched from Unicode to Font Awesome 5.
- Tuned SQLite for server operation per [Sylvain Kerkour].
- Updated deploy script to work with Laravel.
- Updated DisplayConfig to work with Laravel's serialization, and to stop
  accessing `$_REQUEST` directly.
- Updated route names to drop `app_` prefix.
- Updated stat caching to use Laravel's Cache facade.

### Fixed

- Fixed a long-lived bug in ItemStats::getAverage() that was silently masked by
  Carbon 2 defaulting to always returning the absolute value when calling
  diff...().  h/t Claude Code

### Removed

- Removed legacy routes.

### Security

- Enabled login throttling, trusted proxies, and Content-Security-Policy rules.

## [2.3.0] - 2026-05-23

### Changed

- Converted existing legacy pages to controllers, using Claude Code.
- Minimum PHP version is now 8.3.6.
- Updated 3rd party dependencies.

### Removed

- Removed most of the transitional legacy code bridge, mostly using Claude
  Code.  Mostly.

## [2.2.0] - 2026-04-13

### Added

- Added support for viewing items done by year, but in the UI and the CLI.  CLI
  support done using Claude Code.
- Added support for deleting items that are done, based on a date range or a
  year, using Claude Code.

### Changed

- Minimum PHP version is now 8.2.29.
- The list of items done now defaults to sort by section.
- Updated 3rd party dependencies.

## [2.1.1] - 2025-09-01

### Changed

- Updated 3rd party dependencies.
- Updated Symfony recipes.

## [2.1.0] - 2024-12-01

### Added

- Added "Select All" and "Select None" buttons.

### Changed

- Bootstrap is upgraded from v4.6.2 to v5.3.3.
- Chart.js is upgraded from v2.9.4 to v4.4.6. [#27]
- The minimum PHP version is now 8.1.  Applied Rector-suggested changes.
- Fonts have been tweaked to work better with current browsers, both on screen
  and in print.
- Tweaked login form.
- Updated deploy script to run `composer dump-env`.

### Removed

- Moment.js is no longer used; the formatting is being handle by Carbon. [#26]
- Node packages are no longer installed; instead we're now using CDNs to
  deliver JavaScript resources. [#25]

### Security

- Bumped Twig from v3.12.0 to v3.14.0, to address [CVE-2024-45411].
  Thanks to [@dependabot].
- Fixed multiple security alerts via [@dependabot].
- Replace risky calls to unserialize() with native query parameters. [@snyk]
- Replace risky Exception dumps with annoying vanilla messages. [@snyk]

## [2.0.0] - 2023-10-16

### Added

- Added a freshness filter (opposing the aging filter).
- Added extra functions to the main page: 'Mark Done Yesterday' and 'Delete'.
- Count of items shown / open on the screen version of the list. [#9]
- Half a donut chart showing items done per week. [#3]
- Support for showing deleted items.

### Changed

- Added logger.
- Force page size to US Letter.
- Hide filters when no items are open.
- Hide stats when no items have been closed.
- JavaScript and CSS are now served up via files compiled through Webpack. [#4]
- Moved the legacy view-like classes to App\Legacy\Renderer.
- Refactored display controls into their own class.
- Replaced custom date calculation class with Carbon.
- Replaced direct SQL queries with Doctrine wrappers and migrations. [#5]
- Replaced legacy database and entity objects with Doctrine versions.
- Replaced table tags with divs on the done pages. [#7]
- Switched from a custom session handler to the default PHP handler.
- Updated 3rd party Javascript dependencies. #4
- Updated 3rd party PHP dependencies.
  - Upgraded Symfony to 5.4.
- When adding an item, if a section filter has been set, it prepopulates the
  Section dropdown.

### Fixed

- A random string is no longer accepted as the range for the history page.
- Rendering of index page in mobile view. [#2]
- The edit, prioritize, and mark done buttons would be grayed out if all of the
  items on the page were closed.
- When editing items, setting the status will affect the completed timestamp.

### Security

- Users can no longer edit tasks from other users.

## [1.3.0] - 2020-12-22

### Added

- Bootstrap

### Changed

- Minimum PHP version is now 7.4.3.
- Moved logout to its own page.
- Replaced `config.php` with symfony/dotenv.
- Replaced inline HTML generation with twig templates.
- Replaced separate "printable" page with CSS-based controls on the index page.
- Replaced table tags, and the complicated splitting logic, with divs and CSS
  column controls
- The two "Show Done" pages are now a single page with a different view.
- Timezones are now based on modern names.
- Timezones are now set using modern methods.

### Removed

- Abhorrent admin functionality.
- Estimation support
- Export functionality
- The remnants of the recurring item functionality.

### Security

- Passwords are now hashed using modern methods.

### Fixed

- A bug that stopped users from being able to set their timezone.
- Clicking Edit without selecting an item no longer shows a blank page.
- Items shown / not shown on the printable sheet no longer includes completed
  items.
- Explicitly bring in global variables on pages.
- Sections with no open items were not getting rendered even if closed items
  were present, and the view requested them.

## [1.2.0] - 2020-09-03

### Changed

- Moved `public-old/` to `public/`.
- Updated the software to work under a modern version of PHP.
  - Removed calls to `stripslashes()`.
  - Removed PHP 4 logic.

### Removed

- Removed quick email export functionality.
- Removed user-controlled stylesheets.

## [1.1.0] - 2020-01-16

### Changed

- Updated the software to work under a modern version of PHP.
  - Add an autoloader, namespaces, little things.
  - Removed deprecated functions and features.

### Fixed

- An injection attack on the login page, in the laziest way possible.

## [1.0.0] - 2007-10-03

### Notes

- This was my todo list software for years.  It was quickly thrown together and
  then hacked as needed.  It has some interesting features, and I brought it
  back to life, so I could port it to a modern framework.
- It ran on a local machine, and I cannot recommend running it on a production
  machine in this state.  It was also meant to work with `gpc_magic_quotes`;
  without that option, it is vulnerable to injection attacks.

[Unreleased]: https://github.com/dharple/todo/compare/v3.0.0...main
[3.0.0]: https://github.com/dharple/todo/compare/v2.3.0...v3.0.0
[2.3.0]: https://github.com/dharple/todo/compare/v2.2.0...v2.3.0
[2.2.0]: https://github.com/dharple/todo/compare/v2.1.1...v2.2.0
[2.1.1]: https://github.com/dharple/todo/compare/v2.1.0...v2.1.1
[2.1.0]: https://github.com/dharple/todo/compare/v2.0.0...v2.1.0
[2.0.0]: https://github.com/dharple/todo/compare/v1.3.0...v2.0.0
[1.3.0]: https://github.com/dharple/todo/compare/v1.2.0...v1.3.0
[1.2.0]: https://github.com/dharple/todo/compare/v1.1.0...v1.2.0
[1.1.0]: https://github.com/dharple/todo/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/dharple/todo/releases/tag/v1.0.0

[#27]: https://github.com/dharple/todo/issues/27
[#26]: https://github.com/dharple/todo/issues/26
[#25]: https://github.com/dharple/todo/issues/25
[#7]: https://github.com/dharple/todo/issues/7
[#5]: https://github.com/dharple/todo/issues/5
[#4]: https://github.com/dharple/todo/issues/4
[#3]: https://github.com/dharple/todo/issues/3
[#2]: https://github.com/dharple/todo/issues/2

[CVE-2024-45411]: https://nvd.nist.gov/vuln/detail/CVE-2024-45411

[@dependabot]: https://github.com/dependabot
[@snyk]: https://snyk.io
[Sylvain Kerkour]: https://kerkour.com/sqlite-for-servers
