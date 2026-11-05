# AGENTS.md — Theme conventions (surprisenuts)

Conventions for this WordPress theme. Follow these when changing code.

## Language
- All code identifiers are **English**: class names, ACF field names (machine names), function names, variables.
- Dutch is only allowed in user-facing content: ACF field *labels*, aria-labels, comments, and visible copy (the site is Dutch).

## CSS / SCSS
- Use BEM: `.block__element`, `.block__element--modifier`.
- Group selectors that share a root prefix by nesting with `&-`:
  ```scss
  .block {
      &-post {}
      &-review {}
  }
  ```
- Keep this grouping in `components/_blocks.scss`, `layout/_header.scss`, `pages/_news.scss`, `pages/_contact.scss`, `pages/_builder.scss`.
- Use simple, descriptive English words for class names.

## Class ordering (markup)
- In `class="..."` attributes, order classes from large to small: the block/element class first, then any modifiers, then utility classes last.
  ```html
  <div class="block-post__media position-relative overflow-hidden rounded-3">
  ```

## ACF
- Field *names* (machine names) are English: `day`, `location`, `time`, `text`, `name`, `icon`, `title`, `value`, `color`.
- Field *labels* may stay Dutch (admin UI).
- Repeater sub-fields use short English names too.

## Builder
- All flexible-content layouts live in `template-parts/layouts/layout-builder.php` (no `template-parts/builder/` folder).
- Layouts are dispatched with `if/elseif` on `get_row_layout()` inside the `while ( have_rows( 'builder' ) )` loop.
- Each layout is wrapped in `<section class="builder-row">`.
- No redundant wrapper `<div>`s inside a row.
- Spacing between rows is handled in CSS via `.builder-row + .builder-row`, not a flex-gap container.

## Commands
- `npm run build` — compile SCSS/JS (Vite) and validate SCSS.
- `npm run dev` — Vite dev server (HMR).
- `php -l <file>` — PHP syntax check.
