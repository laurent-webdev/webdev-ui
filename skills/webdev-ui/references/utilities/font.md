# Typographie

Tailles `fs-*`, interligne `line-height-*`, graisses `fw-*`, italique `fst-*` et `font-family-monospace`.

## Titres

Sans classe : h1 en 3xl … h6 en sm.

```html
<h1>Titre h1</h1>
<h2>Titre h2</h2>
<h3>Titre h3</h3>
<h4>Titre h4</h4>
<h5>Titre h5</h5>
<h6>Titre h6</h6>
```

## Tailles

xs à lg fixes (12 à 18px), xl à 6xl grandissent avec l'écran ; chaque taille pose aussi son interligne.

```html
<p class="fs-xs">fs-xs</p>
<p class="fs-sm">fs-sm</p>
<p class="fs-md">fs-md</p>
<p class="fs-lg">fs-lg</p>
<p class="fs-xl">fs-xl</p>
<p class="fs-2xl">fs-2xl</p>
<p class="fs-3xl">fs-3xl</p>
<p class="fs-4xl">fs-4xl</p>
<p class="fs-5xl">fs-5xl</p>
<p class="fs-6xl">fs-6xl</p>
```

## Interligne

`line-height-*` change l'interligne seul : un grand texte à lire, aéré comme le texte.

```html
<p class="fs-2xl">fs-2xl : un grand texte d'introduction, sur plusieurs lignes, avec l'interligne de sa taille.</p>
<p class="fs-2xl line-height-md">fs-2xl line-height-md : la même taille, avec l'interligne du texte.</p>
```

## Un chiffre clé

`line-height-1` : la boîte colle au chiffre, pour une seule ligne.

```html
<p><span class="d-block fs-5xl fw-bold line-height-1">98 %</span> de clients satisfaits</p>
```

## Graisses

```html
<p class="fw-light">fw-light</p>
<p class="fw-normal">fw-normal</p>
<p class="fw-medium">fw-medium</p>
<p class="fw-semibold">fw-semibold</p>
<p class="fw-bold">fw-bold</p>
```

## Style et famille

```html
<p class="fst-italic">fst-italic</p>
<p><em class="fst-normal">fst-normal sur un em</em></p>
<p class="font-family-monospace">font-family-monospace</p>
<p>Du <code>code</code> dans un paragraphe</p>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --font-family | polices du système | texte |
| --font-family-monospace | polices du système | code, `font-family-monospace` |
| --font-size-xs à -lg | 12, 14, 16, 18px | texte |
| --font-size-xl à -6xl | de 20-24px à 48-80px | titres, grandissent avec l'écran |
| --line-height-xs à -6xl | 1.5 à 1.2 | interligne de chaque taille |
| --font-weight-light à -bold | 300 à 700 | graisses |
| --heading-font-weight | --font-weight-medium | graisse des titres |

```css
/* La police du site */
:root { --font-family: "Inter", sans-serif; }

/* Une taille : le texte, fs-md et line-height-md changent ensemble */
:root { --line-height-md: 1.6; }

/* Les titres en gras */
:root { --heading-font-weight: var(--font-weight-bold); }
```

## Accessibilité

- La balise dit le niveau du titre, `fs-*` sa taille : un h2 peut être petit, la hiérarchie reste juste.
- Les tailles sont en rem : elles suivent la taille de texte choisie dans le navigateur.
- Un utilisateur qui agrandit l'interligne (WCAG 1.4.12) passe devant ces classes : pas de hauteur fixe sur un bloc de texte.

## À éviter

```html
<!-- Non : un paragraphe en gros, pris pour un titre -->
<p class="fs-2xl">Nos offres</p>
<!-- Oui : un titre, à la taille voulue -->
<h2 class="fs-2xl">Nos offres</h2>
```

```html
<!-- Non : sur plusieurs lignes, les accents touchent la ligne du dessus -->
<p class="line-height-1">Un paragraphe de plusieurs lignes…</p>
<!-- Oui : line-height-1 pour une seule ligne -->
<p class="fs-5xl line-height-1">42</p>
```

## Limites

- Pas de préfixe d'écran : les titres grandissent déjà avec l'écran.
- Plusieurs interlignes ont la même valeur (xs à lg : 1.5) : chacun suit sa variable, ils restent différents si un site change l'échelle.
