import { readFileSync } from 'node:fs'
import { defineSilarhiDocs } from '@silarhi/docs-kit'

// The latest release, shown next to the site title: the newest dated section of the CHANGELOG (`## [0.15.0] - 2026-12-02`),
// so a `[0.16.0] - Unreleased` section stays out of it until its release
const changelog = readFileSync(new URL('../CHANGELOG.md', import.meta.url), 'utf8')
const version = changelog.match(/^## \[(\d+\.\d+\.\d+)\] - \d{4}-\d{2}-\d{2}$/m)?.[1] ?? ''

const group = (label, directory) => ({ label, collapsed: false, items: [{ autogenerate: { directory } }] })

export default defineSilarhiDocs({
    slug: 'tabler-ux-components',
    title: 'Tabler UX Components',
    description: 'Tabler-flavored Twig UX components for Symfony, following the shadcn composition pattern.',
    sidebar: [
        { label: 'Getting started', items: [{ autogenerate: { directory: 'getting-started' } }] },
        group('Feedback', 'components/feedback'),
        group('Actions', 'components/actions'),
        group('Forms', 'components/forms'),
        group('Content', 'components/content'),
        group('Overlays', 'components/overlays'),
        group('Navigation', 'components/navigation'),
        group('Layout', 'components/layout'),
        group('Data display', 'components/data'),
    ],
    starlight: {
        components: { SiteTitle: './src/components/SiteTitle.astro' },
    },
    astro: {
        vite: { define: { 'import.meta.env.TUC_VERSION': JSON.stringify(version) } },
    },
})
