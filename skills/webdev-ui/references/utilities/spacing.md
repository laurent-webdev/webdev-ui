# Espacements

Marges `m-*` et paddings `p-*` de 0 à 12, 0.25rem par cran (`--space-*`), en propriétés logiques.

## Padding

```html
<p class="bg-primary-subtle p-0">p-0</p>
<p class="bg-primary-subtle p-3">p-3</p>
<p class="bg-primary-subtle p-6">p-6</p>
<p class="bg-primary-subtle p-12">p-12</p>
```

## Un axe, un côté

`x` les côtés, `y` le haut et le bas ; `t`, `b`, `s` (début), `e` (fin) un seul côté.

```html
<p class="bg-primary-subtle px-8 py-2">px-8 py-2</p>
<p class="bg-primary-subtle ps-8">ps-8</p>
<p class="bg-primary-subtle pt-6">pt-6</p>
```

## Marge

Le cadre montre le parent.

```html
<div class="border">
    <p class="bg-primary-subtle m-4 p-2">m-4</p>
</div>
```

## Le plus précis gagne

Tous les côtés, puis un axe, puis un côté.

```html
<div class="border">
    <p class="bg-primary-subtle m-4 mt-0 p-2">m-4 mt-0</p>
</div>
```

## Selon l'écran

Plus serré sur téléphone, plus large sur grand écran.

```html
<p class="bg-primary-subtle p-2 md:p-6 lg:p-12">p-2 md:p-6 lg:p-12</p>
<p class="bg-primary-subtle p-1 xs:p-4">p-1 xs:p-4 : plus serré sous 360px</p>
```

## Marge auto

`mx-auto` centre un bloc qui a une largeur ; `ms-auto` pousse un enfant flex à la fin.

```html
<p class="bg-primary-subtle w-50 mx-auto p-2">w-50 mx-auto</p>
<div class="d-flex gap-2">
    <button class="btn" type="button">Précédent</button>
    <button class="btn-solid theme-primary ms-auto" type="button">Suivant</button>
</div>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --space | 0.25rem | un cran : toute l'échelle suit |
| --space-0 à --space-12 | 0px à 3rem | n crans (`--space-4` = 1rem) |

```css
/* Toute l'échelle, marges, paddings et gaps */
:root { --space: 0.3rem; }

/* Un cran */
:root { --space-12: 4rem; }
```

## À éviter

```html
<!-- Non : me-* sur chaque enfant, le dernier en garde une de trop -->
<div class="d-flex"><p class="me-2">…</p><p class="me-2">…</p></div>
<!-- Oui : gap sur le parent -->
<div class="d-flex gap-2"><p>…</p><p>…</p></div>
```

```html
<!-- Non : ml-* et pl-* n'existent pas -->
<p class="ml-4">…</p>
<!-- Oui : s pour start, le début de la ligne (à droite en arabe) -->
<p class="ms-4">…</p>
```

## Limites

- Pas de marge négative : une valeur sous zéro s'écrit dans le site.
- Les paddings des composants sont en vraies valeurs : changer `--space` ne les change pas.
