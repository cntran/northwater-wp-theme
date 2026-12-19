/**
 * Hero carousel: template-parts/flexible/hero-carousel.php.
 *
 * Shows one slide at a time. Changes only on arrow or dot clicks (no
 * autoplay), and announces the new slide to screen readers.
 */
export function initHeroCarousels() {
    document.querySelectorAll('[data-hero-carousel]').forEach((carousel) => {
        const slides = [...carousel.querySelectorAll('[data-slide]')]
        const dots = [...carousel.querySelectorAll('[data-dot]')]
        const status = carousel.querySelector('[data-status]')
        if (slides.length < 2) return

        let current = 0

        const show = (index) => {
            current = (index + slides.length) % slides.length
            slides.forEach((slide, i) => {
                slide.hidden = i !== current
            })
            dots.forEach((dot, i) => {
                if (i === current) dot.setAttribute('aria-current', 'true')
                else dot.removeAttribute('aria-current')
            })
            if (status) status.textContent = slides[current].getAttribute('aria-label') || ''
        }

        carousel.querySelector('[data-prev]')?.addEventListener('click', () => show(current - 1))
        carousel.querySelector('[data-next]')?.addEventListener('click', () => show(current + 1))
        dots.forEach((dot) => dot.addEventListener('click', () => show(Number(dot.dataset.dot))))
    })
}
