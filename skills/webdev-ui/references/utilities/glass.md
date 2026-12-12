# Glass

`glass` : un fond translucide, clair ou foncé selon le thème, et ce qui est derrière flouté. Sur un composant sans couleur ou `-outline`, ou un bloc du site.

## Sur une image

Le fond de l'exemple est chargé exprès : une bande noire à gauche, une blanche à droite, le pire cas pour le texte.

```html
<div class="grid gap-4">
    <div class="card glass md:col-6">
        <div class="card-header"><h3 class="fs-md">card glass</h3></div>
        <div class="card-body"><p>Le texte de la page, avec <a class="link" href="#">un lien</a>.</p></div>
    </div>
    <div class="card-outline theme-primary glass md:col-6">
        <div class="card-body"><p>card-outline : le cadre coloré reste.</p></div>
    </div>
    <div class="alert glass md:col-6">
        <p>alert glass : un message posé sur une image.</p>
    </div>
    <div class="accordion glass md:col-6">
        <details name="glass-accordion" open>
            <summary>accordion glass</summary>
            <div class="accordion-body"><p>Le survol d'un titre pose un voile transparent.</p></div>
        </details>
        <details name="glass-accordion">
            <summary>Deuxième panneau</summary>
            <div class="accordion-body"><p>Le contenu du deuxième panneau.</p></div>
        </details>
    </div>
</div>
```

## Une barre collée en haut

En faisant défiler la page, le fond passe dessous ; `px-4` donne une marge au verre.

```html
<nav class="navbar navbar-expand glass position-sticky top-0 px-4" aria-label="Exemple en verre">
    <a class="navbar-brand" href="#">Mon site</a>
    <ul class="navbar-list">
        <li><a class="navbar-item" href="#" aria-current="page">Accueil</a></li>
        <li><a class="navbar-item" href="#">Blog</a></li>
        <li><a class="navbar-item" href="#">Contact</a></li>
    </ul>
</nav>
```

## Par-dessus la page

Le dropdown, le dialogue, le drawer et le toast floutent ce qu'il y a derrière eux.

```html
<button class="btn" type="button" popovertarget="glass-dropdown">Dropdown</button>
<div class="dropdown glass" id="glass-dropdown" popover>
    <a class="dropdown-item" href="#">Profil</a>
    <a class="dropdown-item" href="#">Réglages</a>
</div>

<button class="btn" type="button" commandfor="glass-dialog" command="show-modal">Dialogue</button>
<dialog class="dialog glass dialog-sm" id="glass-dialog" data-dialog closedby="any" aria-labelledby="glass-dialog-titre">
    <div class="dialog-header">
        <h3 class="fs-lg" id="glass-dialog-titre">dialog glass</h3>
        <button class="btn-close" type="button" commandfor="glass-dialog" command="close" aria-label="Fermer"></button>
    </div>
    <div class="dialog-body"><p>Devant la page assombrie et floutée.</p></div>
</dialog>

<button class="btn" type="button" commandfor="glass-drawer" command="show-modal">Drawer</button>
<dialog class="drawer-end glass" id="glass-drawer" data-dialog closedby="any" aria-labelledby="glass-drawer-titre">
    <div class="drawer-header">
        <h3 class="fs-lg" id="glass-drawer-titre">drawer-end glass</h3>
        <button class="btn-close" type="button" commandfor="glass-drawer" command="close" aria-label="Fermer"></button>
    </div>
    <div class="drawer-body"><p>Glisse depuis la droite.</p></div>
</dialog>

<!-- Ajouté par le site dans le conteneur de toasts -->
<div class="toast glass">
    <p>Profil enregistré.</p>
    <button class="btn-close" type="button" aria-label="Fermer" data-toast-close></button>
</div>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --glass-background-color | --color-background à 70 % | le fond du verre, clair ou foncé selon le thème |
| --glass-backdrop-filter | blur(16px) saturate(180%) | ce qui est derrière : flouté, un peu plus saturé |

```css
/* Tout le verre du site : moins flou */
:root { --glass-backdrop-filter: blur(8px) saturate(150%); }

/* Un bloc du site : plus opaque (60 % au moins) */
.hero-card { --glass-background-color: oklch(from var(--color-background) l c h / 0.85); }
```

## Accessibilité

- À 70 %, le texte de la page reste lisible devant du noir (en clair) ou du blanc (en sombre) ; sous 60 %, plus.
- Le texte coloré (emphasis, `btn-outline`, `btn-text`, un lien avec un thème) n'est pas garanti : sur le verre, le texte de la page et des boutons qui ont leur fond.
- « Réduire la transparence » (`prefers-reduced-transparency`) : un fond plein, sans flou (Chrome et Edge).
- Lighthouse ne calcule pas un contraste sur un fond translucide : à regarder à la main.

## À éviter

```html
<!-- Non : sur solid, le texte noir ou blanc est fait pour la couleur pleine, pas pour le verre -->
<div class="card-solid theme-primary glass">…</div>
<!-- Oui -->
<div class="card glass">…</div>
```

```html
<!-- Non : un texte coloré sans fond sur le verre -->
<div class="card glass"><button class="btn-outline theme-info" type="button">Voir</button></div>
<!-- Oui : un bouton qui a son fond -->
<div class="card glass"><button class="btn-solid theme-info" type="button">Voir</button></div>
```

```css
/* Non : sous 60 %, le texte de la page descend sous 4,5:1 */
:root { --glass-background-color: oklch(from var(--color-background) l c h / 0.4); }
```

## Limites

- `backdrop-filter` fait de l'élément la référence des éléments fixés qu'il contient : le conteneur de toasts d'un dialogue en verre se met dans le coin du dialogue.
- Un verre dans un verre ne floute que le contenu du premier. Pas de verre coloré.
- Le flou coûte du calcul : beaucoup de verre à l'écran peut ralentir le défilement sur un appareil lent.
