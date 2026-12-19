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
            // Brand deep blue-green: buttons, footer, header CTA.
            primary: {
                DEFAULT: '#1c3f4f',
                // Footer mountains and primary button hover.
                dark: '#132f3c',
            },
            // Mid teal: underlines, active nav, stat.
            secondary: '#3c8a83',
            // Light sea-glass: icons, footer headings, highlight rows.
            accent: '#9fcfc5',
            // Pale divider lines.
            divider: '#dde8e6',
            // Stat amber (4.4:1 on white, for large numbers).
            gold: '#b0661c',
            // Focus areas. `dark` = hover.
            forest: { DEFAULT: '#4e7a2a', dark: '#3f6322' },
            lake: { DEFAULT: '#1d6a86', dark: '#17566d' },
            experience: { DEFAULT: '#b0533b', dark: '#8f4230' },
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
