# Changelog

## 1.0.0 (2027010100), 2027-01-01

- Graduated from beta to `MATURITY_STABLE` (1.0.0) alongside `filter_shelllab` 1.0.0.

## 0.6.0 (2026122700), 2026-12-27

- Lazy-loaded the TinyMCE dialog (`ui-lazy.js` and `scenario-lazy.js`) on demand when opening or double-clicking an exercise, reducing the global `first.js` footprint.
- Added Behat test for the TinyMCE toolbar button and enabled full Moodle Plugin CI runs by default.
- Updated `description.html` plugin family list, raised maturity to beta; requires `filter_shelllab` 0.9.0.

## 0.5.0 (2026120702), 2026-12-07

- New dialog field Simulated GitHub (JSON): protected branches, required review, issues and pull requests of an exercise
  of one's own; it adds the remote origin. The four new GitHub exercises of filter_shelllab 0.7.0 appear in the Git group.
- Needs filter_shelllab 0.7.0.

## 0.4.0 (2026120700), 2026-12-07 (phase 3)

- The button opens a dialog instead of inserting a fixed exercise: a ready exercise (Linux and Git groups, titles from
  filter_shelllab) or an exercise of one's own with the mode, user, computer name and starting folder, starting files
  (a text format with mode and owner), the Git repository (folder, history steps as JSON, the remote origin), extra checks
  as JSON and the panels (file tree, Git graph, cheat sheet).
- Double click on an exercise in the editor opens the same dialog to edit it; a mistake in the files, the history or the
  checks is shown in the dialog and nothing is inserted.
- Requires filter_shelllab 0.5.1.

## 0.3.2 - 2026-12-05 (stable)
- The embed card styles are in editor_styles.css, the only stylesheet Moodle loads into the editor, so the card shows. The toolbar icon is drawn as an outline: Moodle CSS filled the shapes.

## 0.3.1 - 2026-12-05 (stable)
- The embed in the editor is shown as a card with a header, as in CodeLab.

## 0.3.0 (2026120302), 2026-12-03

- Requires filter_shelllab 0.3.0 (Phase 2 Git set, live SVG graph and 8 Git presets).

## 0.2.0 (2026120301), 2026-12-03

- The button inserts the first ready Linux exercise (preset first-steps) with its task text and the Check button.
- Requires filter_shelllab 0.2.0.

## 0.1.0 (2026120300), 2026-12-03

- Phase 0 scaffold of tiny_shelllab: version, language strings (en, sr_lt, sr_cr), privacy provider and CI.
- The button inserts a starter Linux scenario.
