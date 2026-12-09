# Alerte

Un message dans la page, sans JavaScript. Une variante pour la forme, un `.theme-*` pour la couleur.

## Par défaut

```html
<div class="alert">
    <p>Votre session expire dans 5 minutes.</p>
</div>
```

## Variantes

```html
<div class="alert-solid theme-warning">
    <p>Attention : votre abonnement expire demain.</p>
</div>
<div class="alert-subtle theme-warning">
    <p>Attention : votre abonnement expire demain.</p>
</div>
<div class="alert-outline theme-warning">
    <p>Attention : votre abonnement expire demain.</p>
</div>
```

## Couleurs

Le texte dit le type du message : la couleur ne suffit pas.

```html
<div class="alert-subtle theme-success">
    <p>Succès : vos modifications sont enregistrées.</p>
</div>
<div class="alert-subtle theme-info">
    <p>Information : la maintenance aura lieu dimanche.</p>
</div>
<div class="alert-subtle theme-warning">
    <p>Attention : votre abonnement expire demain.</p>
</div>
<div class="alert-subtle theme-danger">
    <p>Erreur : le paiement a été refusé.</p>
</div>
```

## Un titre et une liste

```html
<div class="alert-subtle theme-danger">
    <h3 class="fs-md">Erreur : le formulaire contient 2 erreurs</h3>
    <ul class="mt-2">
        <li><a class="link" href="#">Le champ e-mail est vide</a></li>
        <li><a class="link" href="#">Le mot de passe est trop court</a></li>
    </ul>
</div>
```

## Avec une icône

L'icône est décorative (`aria-hidden`), le texte dit « Information ».

```html
<div class="alert-outline theme-info d-flex gap-3">
    <svg class="flex-shrink-0" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 11v6M12 7v.01" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    <p>Information : la maintenance aura lieu dimanche de 2 h à 4 h.</p>
</div>
```

## Un bouton et un lien sur un fond plein

Un `btn-solid` d'un autre thème ; `color-inherit` sur le lien.

```html
<div class="alert-solid theme-primary">
    <p>Une nouvelle version est disponible. <a class="link color-inherit" href="#">Voir les nouveautés</a></p>
    <button class="btn-solid theme-inverse mt-3" type="button">Mettre à jour</button>
</div>
```

## Un message affiché par le JS

La zone `role="status"` est dans la page dès le chargement ; le JS du site retire `hidden`.

```html
<div role="status" aria-live="polite">
    <div class="alert-subtle theme-success" id="message-enregistre" hidden>
        <p>Succès : vos modifications sont enregistrées.</p>
    </div>
</div>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --alert-padding-block | 1rem | haut et bas |
| --alert-padding-inline | 1rem | côtés |
| --alert-border-radius | --border-radius-md | coins |
| --alert-border-width | --border-width | cadre |

```css
/* Toutes les alertes */
:root { --alert-padding-block: 0.75rem; }

/* Une alerte du site */
.alert-compact { --alert-padding-block: 0.5rem; --alert-padding-inline: 0.75rem; }
```

## Accessibilité

- Un message présent au chargement : pas de `role`.
- Un message affiché par le JS : dans une zone présente dès le chargement, `role="status" aria-live="polite"` (information, succès) ou `role="alert"` seul (erreur urgente ; avec `aria-live`, VoiceOver iOS le lit deux fois).
- Le texte dit le type du message (« Erreur : », « Succès : ») : la couleur ou une icône cachée ne suffisent pas (WCAG 1.4.1).

## À éviter

```html
<!-- Non : une variante sans .theme-* n'a pas de couleur -->
<div class="alert-subtle">…</div>
<!-- Oui -->
<div class="alert-subtle theme-neutral">…</div>
```

```html
<!-- Non : role="alert" n'est pas fait pour un message présent au chargement -->
<div class="alert-subtle theme-warning" role="alert">
    <p>Attention : la maintenance aura lieu dimanche.</p>
</div>
<!-- Oui : sans role -->
<div class="alert-subtle theme-warning">
    <p>Attention : la maintenance aura lieu dimanche.</p>
</div>
```

```html
<!-- Non : seule la couleur dit si le paiement est accepté ou refusé -->
<div class="alert-subtle theme-danger"><p>Paiement</p></div>
<!-- Oui -->
<div class="alert-subtle theme-danger"><p>Paiement refusé</p></div>
```

```js
// Non : ajouter d'un coup la zone role="status" et son message, en général rien n'est lu
zone.append(alerteAvecRoleStatus);
// Oui : la zone existe déjà, vide ; le JS y met le message
zone.append(alerte);
```

```html
<!-- Non : sur un fond plein, btn-outline et un lien sans color-inherit ne se lisent pas -->
<div class="alert-solid theme-primary">
    <a class="link" href="#">Voir</a> <a class="btn-outline" href="#">Voir</a>
</div>
<!-- Oui -->
<div class="alert-solid theme-primary">
    <a class="link color-inherit" href="#">Voir</a> <a class="btn-solid theme-inverse" href="#">Voir</a>
</div>
```

## Limites

- Pas de bouton de fermeture ni de disparition automatique : c'est le rôle du toast.
- En clair, le cadre d'`alert-subtle` se voit à peine : le fond léger délimite l'alerte.
- Pas de tailles : changer les variables dans le site.
