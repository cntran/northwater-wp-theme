/**
 * Video modal: template-parts/flexible/statement.php.
 *
 * The embed is kept in a <template> and only inserted when the modal opens,
 * so no third-party player loads until the visitor asks for it. Closing
 * removes it, which stops playback.
 */
export function initVideoModals() {
    document.querySelectorAll('[data-video-open]').forEach((button) => {
        const dialog = document.getElementById(button.getAttribute('aria-controls'))
        const frame = dialog?.querySelector('[data-video-frame]')
        const template = dialog?.querySelector('[data-video-template]')
        if (!dialog || !frame || !template || typeof dialog.showModal !== 'function') return

        button.addEventListener('click', () => {
            frame.replaceChildren(template.content.cloneNode(true))
            const iframe = frame.querySelector('iframe')
            if (iframe) {
                const url = new URL(iframe.src)
                url.searchParams.set('autoplay', '1')
                iframe.src = url.toString()
                iframe.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture')
            }
            dialog.showModal()
        })

        dialog.querySelector('[data-video-close]')?.addEventListener('click', () => dialog.close())
        // Clicking the backdrop closes the dialog.
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close()
        })
        dialog.addEventListener('close', () => {
            frame.replaceChildren()
            button.focus()
        })
    })
}
