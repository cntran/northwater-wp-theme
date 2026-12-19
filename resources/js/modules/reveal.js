/**
 * Fade elements in as they scroll into view. Add the `reveal` class to any
 * element. Skipped entirely when the user prefers reduced motion.
 */
export function initReveal() {
    const elements = document.querySelectorAll('.reveal')
    if (!elements.length) return

    if (
        window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
        !('IntersectionObserver' in window)
    ) {
        elements.forEach((el) => el.classList.add('is-visible'))
        return
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible')
                    observer.unobserve(entry.target)
                }
            })
        },
        { threshold: 0.2 }
    )

    elements.forEach((el) => observer.observe(el))
}
