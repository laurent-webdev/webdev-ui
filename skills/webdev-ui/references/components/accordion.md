# Accordéon

Des panneaux qui s'ouvrent et se ferment : des `<details>` natifs, sans JavaScript. Une variante pour la forme, un `.theme-*` pour la couleur.

## Par défaut

Le même `name` : un seul panneau ouvert à la fois.

```html
<div class="accordion">
    <details name="faq" open>
        <summary>Faut-il du JavaScript ?</summary>
        <div class="accordion-body">
            <p>Non : details et summary ouvrent et ferment le panneau.</p>
        </div>
    </details>
    <details name="faq">
        <summary>Que fait l'attribut name ?</summary>
        <div class="accordion-body">
            <p>Ouvrir un panneau ferme les autres du même name.</p>
        </div>
    </details>
</div>
```

## Plusieurs panneaux ouverts

Sans `name`.

```html
<div class="accordion">
    <details open>
        <summary>Livraison</summary>
        <div class="accordion-body">
            <p>Sous 48 h en France métropolitaine.</p>
        </div>
    </details>
    <details>
        <summary>Retours</summary>
        <div class="accordion-body">
            <p>Gratuits pendant 30 jours.</p>
        </div>
    </details>
</div>
```

## Variantes

La variante colore le titre ; le contenu reste sur le fond de la page.

```html
<div class="accordion-solid theme-primary">
    <details>
        <summary>Solid</summary>
        <div class="accordion-body"><p>Contenu</p></div>
    </details>
</div>
<div class="accordion-subtle theme-primary">
    <details>
        <summary>Subtle</summary>
        <div class="accordion-body"><p>Contenu</p></div>
    </details>
</div>
<div class="accordion-outline theme-primary">
    <details>
        <summary>Outline</summary>
        <div class="accordion-body"><p>Contenu</p></div>
    </details>
</div>
```

## Tailles

```html
<div class="accordion accordion-xs">
    <details>
        <summary>accordion-xs</summary>
        <div class="accordion-body"><p>Contenu</p></div>
    </details>
</div>
<div class="accordion accordion-sm">
    <details>
        <summary>accordion-sm</summary>
        <div class="accordion-body"><p>Contenu</p></div>
    </details>
</div>
<div class="accordion accordion-md">
    <details>
        <summary>accordion-md</summary>
        <div class="accordion-body"><p>Contenu</p></div>
    </details>
</div>
<div class="accordion accordion-lg">
    <details>
        <summary>accordion-lg</summary>
        <div class="accordion-body"><p>Contenu</p></div>
    </details>
</div>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --accordion-padding-block | 0.75rem | haut et bas du titre et du contenu |
| --accordion-padding-inline | 0.75rem | côtés du titre et du contenu |
| --accordion-border-radius | --border-radius-md | coins |
| --accordion-border-width | --border-width | cadre et traits |
| --accordion-transition-duration | 0.2s | ouverture, fermeture et flèche |

```css
/* Tous les accordéons sans taille (accordion-md garde 0.75rem) */
:root { --accordion-padding-block: 1rem; }

/* Une taille */
.accordion-lg { --accordion-padding-inline: 1.5rem; }

/* Un accordéon du site */
.faq { --accordion-transition-duration: 0.4s; }
```

## Accessibilité

- Le titre se prend au clavier et s'ouvre avec Entrée ou Espace ; le navigateur annonce s'il est ouvert : pas d'`aria-expanded`.
- La flèche est dessinée en bordures : visible en contraste élevé (Windows).
- Dans Chrome, Ctrl+F ouvre le panneau fermé qui contient le texte cherché.

## À éviter

```html
<!-- Non : une variante sans .theme-* n'a pas de couleur -->
<div class="accordion-solid">…</div>
<!-- Oui -->
<div class="accordion-solid theme-neutral">…</div>
```

```html
<!-- Non : sans accordion-body, la réponse est collée aux bords -->
<details>
    <summary>Question</summary>
    <p>Réponse</p>
</details>
<!-- Oui -->
<details>
    <summary>Question</summary>
    <div class="accordion-body"><p>Réponse</p></div>
</details>
```

```html
<!-- Non : redondant, et l'attribut ne suit pas l'ouverture -->
<summary aria-expanded="false">Question</summary>
<!-- Non : summary a le rôle de bouton, le h3 n'est plus annoncé comme un titre -->
<summary><h3>Question</h3></summary>
<!-- Oui : un titre se met avant l'accordéon -->
<summary>Question</summary>
```

```html
<!-- Non : dans un groupe name, seul le premier open s'ouvre -->
<details name="faq" open>…</details>
<details name="faq" open>…</details>
<!-- Oui : sans name pour en ouvrir plusieurs -->
<details open>…</details>
<details open>…</details>
```

## Limites

- L'animation ne marche que dans Chrome et Edge : ailleurs, le panneau s'ouvre d'un coup.
- Un navigateur ancien ignore `name` : plusieurs panneaux peuvent être ouverts.
- Un contenu plus large que l'accordéon (tableau) dépasse : le mettre dans un bloc `table-responsive`.
- À la fermeture du dernier panneau, les coins du bas s'arrondissent avant la fin du repli.
