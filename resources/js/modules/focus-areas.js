/**
 * Focus areas: template-parts/flexible/focus-areas.php.
 *
 * From lg, hovering, focusing or tapping an area makes it active: its
 * photo covers the row and its text shows (styles in app.css). Leaving
 * the section with the mouse or focus resets it.
 */
const DESKTOP = window.matchMedia('(min-width: 1024px)')

export function initFocusAreas() {
    document.querySelectorAll('[data-focus-areas]').forEach((section) => {
        const areas = [...section.querySelectorAll('[data-focus-area]')]

        const activate = (area) => {
            areas.forEach((a) => a.classList.toggle('is-active', a === area))
            section.classList.toggle('has-active', Boolean(area))
        }

        areas.forEach((area) => {
            area.addEventListener('mouseenter', () => DESKTOP.matches && activate(area))
            area.addEventListener('focusin', () => activate(area))
            area.addEventListener('click', () => DESKTOP.matches && activate(area))
        })

        section.addEventListener('mouseleave', () => {
            if (!section.contains(document.activeElement)) activate(null)
        })
        section.addEventListener('focusout', (event) => {
            if (!section.contains(event.relatedTarget)) activate(null)
        })
    })
}
