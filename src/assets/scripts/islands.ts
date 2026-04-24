/**
 * React Island Hydration
 *
 * Finds all [data-island] elements rendered by wm_render_react_component()
 * and hydrates them with the matching React component.
 *
 * Usage in PHP:
 *   wm_render_react_component( 'ExampleIsland', [ 'label' => 'Click me' ] );
 *
 * Usage in TSX — register your component in the map below:
 *   import { ExampleIsland } from '@/components/ExampleIsland';
 */

import { createRoot } from 'react-dom/client';

// ─── Register island components here ────────────────────────────────────────
// import { ExampleIsland } from '@/components/ExampleIsland';

const registry: Record<string, () => Promise<{ default: React.ComponentType<Record<string, unknown>> }>> = {
  // 'ExampleIsland': () => import('@/components/ExampleIsland'),
};

// ─── Hydrate on DOMContentLoaded ─────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', () => {
  const islands = document.querySelectorAll<HTMLElement>('[data-island]');

  islands.forEach(async (el) => {
    const name = el.dataset.island;
    if (!name || !registry[name]) return;

    const rawProps = el.dataset.props;
    const props = rawProps ? JSON.parse(rawProps) : {};

    const { default: Component } = await registry[name]();
    createRoot(el).render(
      // @ts-expect-error — dynamic component, props typed at import site
      <Component {...props} />
    );
  });
});
