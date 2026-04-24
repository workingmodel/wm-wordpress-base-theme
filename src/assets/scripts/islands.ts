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

import React from 'react';
import { createRoot } from 'react-dom/client';

// ─── Types ────────────────────────────────────────────────────────────────────

type IslandProps = Record<string, unknown>;
type IslandComponent = React.ComponentType<IslandProps>;
type IslandModule = { default: IslandComponent };
type IslandLoader = () => Promise<IslandModule>;
type IslandRegistry = Record<string, IslandLoader>;

// ─── Register island components here ─────────────────────────────────────────
// import { ExampleIsland } from '@/components/ExampleIsland';

const registry: IslandRegistry = {
  // 'ExampleIsland': () => import('@/components/ExampleIsland'),
};

// ─── Hydrate on DOMContentLoaded ─────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', () => {
  const islands = document.querySelectorAll<HTMLElement>('[data-island]');

  islands.forEach(async (el) => {
    const name = el.dataset.island;
    if (!name) return;

    if (!registry[name]) {
      console.warn(`[WM Islands] No component registered for "${name}".`);
      return;
    }

    let props: IslandProps = {};
    const rawProps = el.dataset.props;
    if (rawProps) {
      try {
        props = JSON.parse(rawProps) as IslandProps;
      } catch {
        console.error(`[WM Islands] Failed to parse props for "${name}":`, rawProps);
        return;
      }
    }

    try {
      const { default: Component } = await registry[name]();
      createRoot(el).render(React.createElement(Component, props));
    } catch (err) {
      console.error(`[WM Islands] Failed to mount "${name}":`, err);
    }
  });
});
