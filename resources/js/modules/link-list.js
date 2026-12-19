/**
 * Link list: template-parts/flexible/link-list.php.
 *
 * Hovering or focusing a link that has its own image fades that image in
 * over the main one.
 */
export function initLinkLists() {
    document.querySelectorAll('[data-link-list]').forEach((section) => {
        const images = [...section.querySelectorAll('[data-link-image]')]
        if (!images.length) return

        const show = (index) => {
            images.forEach((image) => {
                const match = index !== null && image.dataset.linkImage === index
                image.classList.toggle('opacity-0', !match)
                if (match) image.loading = 'eager'
            })
        }

        section.querySelectorAll('[data-link-item]').forEach((link) => {
            const index = link.dataset.linkItem
            link.addEventListener('mouseenter', () => show(index))
            link.addEventListener('focus', () => show(index))
            link.addEventListener('mouseleave', () => show(null))
            link.addEventListener('blur', () => show(null))
        })
    })
}
