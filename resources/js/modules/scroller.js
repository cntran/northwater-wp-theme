/**
 * Horizontal card scroller: template-parts/components/card-scroller.php.
 *
 * The track scrolls natively (swipe, trackpad, keyboard). The arrows
 * scroll by one card, are disabled at either end and are hidden when all
 * cards fit.
 */
export function initScrollers() {
    document.querySelectorAll('[data-scroller]').forEach((scroller) => {
        const track = scroller.querySelector('[data-scroller-track]')
        const prev = scroller.querySelector('[data-scroller-prev]')
        const next = scroller.querySelector('[data-scroller-next]')
        if (!track || !prev || !next) return

        const step = () => {
            const card = track.firstElementChild
            const gap = parseFloat(getComputedStyle(track).columnGap) || 0
            return card ? card.getBoundingClientRect().width + gap : track.clientWidth
        }

        const update = () => {
            const max = track.scrollWidth - track.clientWidth - 2
            prev.hidden = next.hidden = max <= 0
            prev.disabled = track.scrollLeft <= 2
            next.disabled = track.scrollLeft >= max
        }

        prev.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }))
        next.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }))
        track.addEventListener('scroll', update, { passive: true })
        window.addEventListener('resize', update)
        update()
    })
}
