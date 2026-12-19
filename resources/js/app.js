/**
 * Front-end entry point. Bundled to assets/dist/js/app.js by esbuild
 * (scripts/build.mjs). Loaded with `defer`, so the DOM is ready.
 *
 * Each module exports an init function that does nothing when its markup
 * isn't on the page. Add new modules in ./modules and call them here.
 */
import { initNav } from './modules/nav.js'
import { initReveal } from './modules/reveal.js'
import { initHeroCarousels } from './modules/hero-carousel.js'
import { initFocusAreas } from './modules/focus-areas.js'
import { initLinkLists } from './modules/link-list.js'
import { initScrollers } from './modules/scroller.js'
import { initVideoModals } from './modules/video-modal.js'

document.documentElement.classList.add('js')

initNav()
initReveal()
initHeroCarousels()
initFocusAreas()
initLinkLists()
initScrollers()
initVideoModals()
