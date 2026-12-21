# ENPS theme

Block theme for [enps.ch](https://www.enps.ch), built from the **ENPS Design System**
(claude.ai artifact KL7R4d2KwMfbxyjcCw9sUQ). Developed locally with
[`wp-env`](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-env/),
released through GitHub, updated on the live site from **Tableau de bord › Mises à jour**.

## Layout

- `themes/enps/` – the theme
  - `theme.json` – tokens: colours, Fjalla One + Lora (self-hosted), fluid type and spacing
  - `style.css` – theme header (**version lives here**) and what `theme.json` cannot express
  - `templates/`, `parts/` – header + 120px logo rail + content column + beige footer
  - `patterns/` – design-system components; `footer`, `not-found`, `posts-page-title` and
    `back-to-news` are hidden patterns used by templates (they need PHP for links)
  - `styles/sections/` – colour panels (rouge, turquoise, bleu, beige) as block style variations
  - `functions.php`, `assets/js/menu.js` – small additions (mobile menu, favicon, block styles)
  - `inc/updater.php` – offers new GitHub releases as theme updates on the live site
- `bin/` – build, version sync and local content import
- `.github/workflows/` – CI (lint, PHP 7.4 + 8.3 syntax, build) and release

## Requirements

Docker Desktop (running), Node ≥ 20 (`nvm use`). The live site runs **PHP 7.4**, so
the local site does too (`.wp-env.json`) and CI checks every change against it. When
enps.ch moves to PHP 8.x, raise `phpVersion` there, `Requires PHP` in `style.css` and
the matrix in `.github/workflows/ci.yml`.

## Local setup

```sh
npm install
npm run env:start        # http://localhost:8888 (admin / password)
```

For real content, export it from enps.ch (**Outils › Exporter › Tout le contenu**), save the
file in `import/` (git-ignored: it contains personal data) and run:

```sh
npm run content:import   # ~4 min, images are downloaded from enps.ch
```

## Making a change

1. Create a branch: `git switch -c feature/<name>`.
2. Work in `themes/enps/` against the local site. Prefer `theme.json` tokens and block
   markup over CSS; keep PHP compatible with 7.4.
3. `npm run lint` (and `npm run format` to fix formatting).
4. Push and open a pull request. CI must be green; merge into `main`.

Templates, parts and patterns are files. **Do not edit them in the Site Editor on the live site**:
WordPress then stores a copy in the database that overrides the theme file, and later theme
updates of that template no longer show. If it happened, Site Editor › Templates › ⋮ › *Reset*
returns it to the theme's version.

## Releasing to enps.ch

```sh
git switch main && git pull
npm version minor        # or patch / major / 1.4.0 – bumps package.json and style.css, commits, tags v1.x.y
git push --follow-tags
```

The tag starts `.github/workflows/release.yml`, which checks that the tag matches
`style.css`, builds `dist/enps.zip` and publishes it as a GitHub release.

On the live site the update appears within 12 hours under **Tableau de bord › Mises à jour**
(click *Vérifier à nouveau* to see it immediately). Select *ENPS* and update. Optionally enable
*Activer les mises à jour automatiques* on the theme in Apparence › Thèmes.

**Rollback:** download the previous release's `enps.zip` from GitHub and upload it in
Apparence › Thèmes › Ajouter › Téléverser (*Remplacer l'actuelle par la version téléversée*), or
release a fix as a new version.

A local build without releasing: `npm run build` → `dist/enps.zip`.

## Useful commands

- `npm run wp -- <cmd>` – WP-CLI, e.g. `npm run wp -- post list`
- `npm run env:stop` / `env:clean` (reset the database) / `env:destroy`
- `npm run lint`, `lint:css`, `lint:js`, `format`
