/** @type {import('tailwindcss').Config} */

/*
 * Northwater Conservancy design tokens (fictional brand).
 *
 * Every colour used by the theme is defined here, and only here: templates
 * and CSS use the token names, never hex values. `colors` replaces Tailwind's
 * default palette, so only these tokens exist.
 *
 * Font sizes are fluid: they scale linearly from a 375px phone up to the
 * 1728px desktop frame and stop there.
 */
const fluid = (minRem, preferred, maxRem) => `clamp(${minRem}rem, ${preferred}, ${maxRem}rem)`

module.exports = {
    // Only scan theme source. Never add a pattern that can reach
    // node_modules or vendor (e.g. './**/*.php'): it makes builds slow.
    content: [
        './*.php',
        './inc/**/*.php',
        './page-templates/**/*.php',
        './template-parts/**/*.php',
        './resources/js/**/*.js',
    ],
    // Classes built dynamically in PHP (e.g. 'bg-' . $color) never appear
    // whole in the source, so Tailwind can't find them. List them here.
    safelist: [],
    theme: {
        colors: {
            transparent: 'transparent',
            current: 'currentColor',
            white: '#ffffff',
            black: '#000000',
            // Brand deep aubergine: buttons, footer, header CTA.
            primary: {
                DEFAULT: '#3b2140',
                // Footer mountains and primary button hover.
                dark: '#2a1630',
            },
            // Terracotta: underlines, active nav, stat (5:1 on white).
            secondary: '#b4532a',
            // Soft apricot: icons, footer headings, highlight rows (on dark only).
            accent: '#f2c4a0',
            // Pale blush divider lines.
            divider: '#efe3dc',
            // Deep rust for large stat numbers (6.6:1 on white).
            highlight: '#9b3d1f',
            // Focus areas, white text on each (6:1+). `dark` = hover.
            forest: { DEFAULT: '#56691d', dark: '#435218' },
            lake: { DEFAULT: '#36588a', dark: '#2b466f' },
            experience: { DEFAULT: '#8c3a5e', dark: '#722f4c' },
        },
        fontFamily: {
            // Outfit (SIL Open Font License), self-hosted from assets/fonts.
            sans: ['Outfit', 'Futura', '"Century Gothic"', 'ui-sans-serif', 'sans-serif'],
        },
        fontWeight: {
            normal: '400',
            semibold: '600',
            bold: '700',
        },
        extend: {
            fontSize: {
                // Figma desktop size in comments.
                caption: [fluid(0.875, '0.8rem + 0.3vw', 1.125), { lineHeight: '1.4' }], // 18
                body: [fluid(1, '0.91rem + 0.37vw', 1.3125), { lineHeight: '1.55' }], // 21
                button: [fluid(1.125, '1.02rem + 0.44vw', 1.5), { lineHeight: '1.3' }], // 24
                title: [fluid(1.625, '1.45rem + 0.74vw', 2.25), { lineHeight: '1.3' }], // 36
                statement: [fluid(1.875, '1.56rem + 1.33vw', 3), { lineHeight: '1.35' }], // 48
                headline: [fluid(3.5, '3.08rem + 1.77vw', 5), { lineHeight: '1.12' }], // 80
                display: [fluid(2.75, '1.625rem + 4.8vw', 6.8125), { lineHeight: '1.1' }], // 109
                stat: [fluid(4.5, '2.28rem + 9.46vw', 12.5), { lineHeight: '1' }], // 200
            },
            letterSpacing: {
                // Figma letter spacing (% of font size).
                display: '0.01em', // 1%
                body: '0.03em', // 3%
                heading: '0.05em', // 5%
                label: '0.07em', // 7%
            },
            spacing: {
                // Page side padding: 20px on phones up to 70px at 1728px.
                gutter: 'clamp(1.25rem, 4.05vw, 4.375rem)',
                // Vertical space between sections.
                section: 'clamp(4rem, 8vw, 9rem)',
                // Mission image overlaps the hero by 52px at 1728px.
                overlap: 'clamp(1.5rem, 3vw, 3.25rem)',
            },
            maxWidth: {
                site: '108rem', // 1728px desktop frame
                prose: '63rem', // 1007px Default template column
            },
            minHeight: {
                hero: 'max(36rem, 60vw)', // 1044px at 1728px
                panel: 'max(28rem, 49vw)', // 850px at 1728px
            },
            borderWidth: {
                5: '5px', // Figma divider and underline weight
            },
            aspectRatio: {
                card: '9 / 10', // 541 × 600 news and project cards
                ridge: '1728 / 408',
                mountains: '1728 / 266',
            },
        },
    },
    plugins: [],
}
