# Couleurs

Le fond par `bg-*` et `bg-*-subtle`, le texte à part : `color-*-contrast` sur un fond plein, `color-*-emphasis` pour un texte coloré, `color-*` pour une icône.

## Fond plein

Toujours la paire `bg-*` + `color-*-contrast` : un texte noir ou blanc, le plus lisible.

```html
<p class="bg-primary color-primary-contrast p-2">bg-primary color-primary-contrast</p>
<p class="bg-danger color-danger-contrast p-2">bg-danger color-danger-contrast</p>
```

## Fond léger

Le texte de la page, ou un texte coloré.

```html
<p class="bg-success-subtle p-2">bg-success-subtle</p>
<p class="bg-success-subtle color-success-emphasis p-2">bg-success-subtle color-success-emphasis</p>
```

## Texte coloré

```html
<p class="color-danger-emphasis">Le mot de passe est trop court.</p>
```

## Une icône

`color-*`, la couleur brute : pour une icône ou un décor, pas pour du texte.

```html
<p class="d-flex align-items-center gap-2">
    <svg class="color-success" width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="8" fill="currentColor"/></svg>
    En ligne
</p>
```

## Liens et boutons sur un fond

Sur un fond plein, un lien prend la couleur du texte et seul `btn-solid` se lit.

```html
<div class="bg-primary color-primary-contrast p-4">
    <p>Un texte avec <a class="link" href="#">un lien</a>.</p>
    <button class="btn-solid theme-inverse mt-2" type="button">Action</button>
</div>
<div class="bg-success-subtle p-4">
    <p>Un texte avec <a class="link" href="#">un lien</a>.</p>
    <button class="btn-outline theme-success mt-2" type="button">Action</button>
</div>
```

## Accessibilité

- La couleur ne dit jamais seule l'information : un texte dit l'erreur ou l'état (WCAG 1.4.1).
- `color-*-emphasis` se lit sur le fond de page et sur `bg-*-subtle`, dans les deux thèmes.

## À éviter

```html
<!-- Non : un fond plein sans son texte, illisible dans un des thèmes -->
<section class="bg-warning">…</section>
<!-- Oui -->
<section class="bg-warning color-warning-contrast">…</section>
```

```html
<!-- Non : la couleur brute pour du texte, trop claire -->
<p class="color-success">Enregistré</p>
<!-- Oui -->
<p class="color-success-emphasis">Enregistré</p>
```

```html
<!-- Non : sous un .theme-*, le lien prend l'emphasis du thème, peu lisible sur le fond plein -->
<section class="bg-primary color-primary-contrast theme-primary"><a class="link" href="…">…</a></section>
<!-- Oui -->
<section class="bg-primary color-primary-contrast theme-primary"><a class="link color-inherit" href="…">…</a></section>
```

```html
<!-- Non : btn-outline, btn-text et btn-link sont faits pour le fond de page -->
<section class="bg-primary color-primary-contrast"><button class="btn-outline theme-neutral" type="button">…</button></section>
<!-- Oui -->
<section class="bg-primary color-primary-contrast"><button class="btn-solid theme-inverse" type="button">…</button></section>
```

## Limites

- Pas de préfixe d'écran : ce n'est pas de la mise en page.
- Sur un fond plein, le contour de focus des boutons garde la couleur de leur thème : il peut manquer de contraste.
- Une nouvelle couleur : une `--color-<nom>` et son nom dans la liste `$colors` de `settings/_colors.scss` (recompiler).
