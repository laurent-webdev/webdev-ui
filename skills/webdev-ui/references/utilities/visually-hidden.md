# Visually-hidden

Un texte caché à l'écran mais lu par les lecteurs d'écran : `visually-hidden`.

## Compléter un nombre

Le lecteur d'écran lit « Messages 3 non lus » ; à l'écran, seul le nombre se voit.

```html
<button class="btn" type="button">Messages <span class="badge-solid theme-danger">3</span><span class="visually-hidden"> non lus</span></button>
```

## Nommer une icône

```html
<p role="status" aria-live="polite"><span class="spinner"></span><span class="visually-hidden">Chargement…</span></p>
```

## Un lien plus précis

Plusieurs « Lire la suite » : chacun dit où il mène (WCAG 2.4.4).

```html
<a class="link" href="#">Lire la suite<span class="visually-hidden"> de « Bien choisir son vélo »</span></a>
```

## À éviter

```html
<!-- Non : d-none cache aussi le texte au lecteur d'écran, il n'entend que « 3 » -->
<span class="d-none"> non lus</span>
<!-- Oui -->
<span class="visually-hidden"> non lus</span>
```

```html
<!-- Non : un lien caché reste atteint au clavier, mais le focus ne se voit pas -->
<a class="visually-hidden" href="#main">Aller au contenu</a>
```

## Limites

- Pas encore de `visually-hidden-focusable` (un lien d'évitement qui apparaît au focus).
- Dans une zone qui défile, le parent prend `position-relative` : sinon le texte caché peut allonger la page.
