/**
 * Primary navigation: template-parts/site/header.php + inc/navigation.php.
 *
 * - Below xl: the menu button opens a full-width panel; chevron buttons
 *   expand submenus inside it.
 * - From xl: submenus open on hover, and by keyboard or touch with the
 *   chevron buttons. Escape or clicking elsewhere closes them.
 */
const DESKTOP = window.matchMedia('(min-width: 1280px)')

export function initNav() {
    const nav = document.querySelector('[data-nav]')
    if (!nav) return

    const toggle = document.querySelector('[data-nav-toggle]')
    const submenuToggles = [...nav.querySelectorAll('[data-submenu-toggle]')]

    const setPanel = (open) => {
        if (!toggle) return
        toggle.setAttribute('aria-expanded', String(open))
        nav.classList.toggle('is-open', open)
    }

    const setSubmenu = (button, open) => {
        const submenu = document.getElementById(button.getAttribute('aria-controls'))
        button.setAttribute('aria-expanded', String(open))
        button.parentElement.classList.toggle('is-open', open)
        submenu?.classList.toggle('is-open', open)
    }

    const closeSubmenus = (except) => {
        submenuToggles.forEach((button) => {
            if (button !== except) setSubmenu(button, false)
        })
    }

    toggle?.addEventListener('click', () => {
        setPanel(toggle.getAttribute('aria-expanded') !== 'true')
    })

    submenuToggles.forEach((button) => {
        const item = button.parentElement

        button.addEventListener('click', () => {
            const open = button.getAttribute('aria-expanded') !== 'true'
            if (DESKTOP.matches) closeSubmenus(button)
            setSubmenu(button, open)
        })

        // Hover opens on desktop only. A short delay forgives diagonal mouse paths.
        let timer
        item.addEventListener('mouseenter', () => {
            if (!DESKTOP.matches) return
            clearTimeout(timer)
            closeSubmenus(button)
            setSubmenu(button, true)
        })
        item.addEventListener('mouseleave', () => {
            if (!DESKTOP.matches) return
            timer = setTimeout(() => setSubmenu(button, false), 200)
        })

        // Close a desktop submenu once focus leaves its item.
        item.addEventListener('focusout', (event) => {
            if (DESKTOP.matches && !item.contains(event.relatedTarget)) setSubmenu(button, false)
        })
    })

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return
        const open = submenuToggles.find((button) => button.getAttribute('aria-expanded') === 'true')
        if (open) {
            setSubmenu(open, false)
            open.focus()
        } else if (toggle?.getAttribute('aria-expanded') === 'true') {
            setPanel(false)
            toggle.focus()
        }
    })

    document.addEventListener('click', (event) => {
        if (DESKTOP.matches && !nav.contains(event.target)) closeSubmenus()
    })

    // Reset when crossing the desktop breakpoint.
    DESKTOP.addEventListener('change', () => {
        setPanel(false)
        closeSubmenus()
    })
}
