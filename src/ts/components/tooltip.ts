// Tooltips : ouverts au survol et au focus clavier, fermés en partant ou par Échap (WCAG 1.4.13, motif « Tooltip » de l'APG)
// Un tooltip est un popover="manual" data-tooltip, relié à son bouton par aria-describedby ou aria-labelledby

export default class Tooltip {

    // Écouteurs délégués sur document : marche pour les tooltips ajoutés plus tard, sans les surveiller
    static start() {
        document.addEventListener('pointerover', Tooltip.onPointerOver);
        document.addEventListener('pointerout', Tooltip.onPointerOut);
        document.addEventListener('focusin', Tooltip.onFocusIn);
        document.addEventListener('focusout', Tooltip.onFocusOut);
        document.addEventListener('keydown', Tooltip.onKeyDown);
    }

    // Le bouton le plus proche qui nomme ou décrit quelque chose
    static findTrigger(element: EventTarget | null): HTMLElement | null {
        return element instanceof Element ? element.closest<HTMLElement>('[aria-describedby], [aria-labelledby]') : null;
    }

    // Son tooltip : l'élément data-tooltip parmi les id de son aria-describedby et de son aria-labelledby
    static findTooltip(trigger: HTMLElement): HTMLElement | null {
        const ids = `${trigger.getAttribute('aria-describedby') ?? ''} ${trigger.getAttribute('aria-labelledby') ?? ''}`.split(' ');
        for (const id of ids) {
            const tooltip = id ? document.getElementById(id) : null;
            if (tooltip?.hasAttribute('data-tooltip')) return tooltip;
        }
        return null;
    }

    // Le tooltip ouvert : un seul à la fois
    static findOpen(): HTMLElement | null {
        return document.querySelector<HTMLElement>('[data-tooltip]:popover-open');
    }

    // Vrai si l'élément est dans le tooltip ou dans son bouton
    static isPartOf(element: EventTarget | null, tooltip: HTMLElement): boolean {
        if (element instanceof Node && tooltip.contains(element)) return true;
        const trigger = Tooltip.findTrigger(element);
        return trigger !== null && Tooltip.findTooltip(trigger) === tooltip;
    }

    static show(trigger: HTMLElement | null) {
        const tooltip = trigger && Tooltip.findTooltip(trigger);
        if (!trigger || !tooltip || tooltip.matches(':popover-open')) return;

        Tooltip.findOpen()?.hidePopover();
        // source : le bouton devient l'ancre du tooltip, que position-area place à côté
        tooltip.showPopover({ source: trigger });
    }

    // Pas au doigt : le tooltip s'ouvrirait au toucher et se fermerait aussitôt le doigt levé
    static onPointerOver(event: PointerEvent) {
        if (event.pointerType !== 'touch') Tooltip.show(Tooltip.findTrigger(event.target));
    }

    // Le pointeur quitte le bouton ou le tooltip : fermé, sauf s'il passe de l'un à l'autre
    static onPointerOut(event: PointerEvent) {
        const tooltip = Tooltip.findOpen();
        if (tooltip && Tooltip.isPartOf(event.target, tooltip) && !Tooltip.isPartOf(event.relatedTarget, tooltip)) tooltip.hidePopover();
    }

    // Au clavier seulement : un clic donne aussi le focus, mais le survol a déjà ouvert le tooltip
    static onFocusIn(event: FocusEvent) {
        if (event.target instanceof Element && event.target.matches(':focus-visible')) Tooltip.show(Tooltip.findTrigger(event.target));
    }

    static onFocusOut(event: FocusEvent) {
        const tooltip = Tooltip.findOpen();
        if (tooltip && Tooltip.isPartOf(event.target, tooltip) && !Tooltip.isPartOf(event.relatedTarget, tooltip)) tooltip.hidePopover();
    }

    // Échap ferme d'abord le tooltip, sans fermer le dialogue ou le dropdown qui le contient
    static onKeyDown(event: KeyboardEvent) {
        const tooltip = Tooltip.findOpen();
        if (event.key !== 'Escape' || !tooltip) return;

        event.preventDefault();
        tooltip.hidePopover();
    }
}

// Démarré au chargement du fichier : le site n'écrit que data-tooltip, sans JS
Tooltip.start();
