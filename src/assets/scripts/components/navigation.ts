/**
 * Navigation — mobile drawer with GSAP animation
 */

import { gsap } from '@/assets/scripts/gsap/init';

const OPEN_CLASS = 'is-open';

export function initNavigation(): void {
  initMobileDrawer();
  initSmoothScroll();
}

// ─── Mobile Drawer ────────────────────────────────────────────────────────────

function initMobileDrawer(): void {
  const toggle = document.querySelector<HTMLButtonElement>('.nav-toggle');
  const drawer = document.querySelector<HTMLElement>('#mobile-drawer');
  const overlay = document.querySelector<HTMLElement>('.mobile-drawer__overlay');

  if (!toggle || !drawer || !overlay) return;

  // Set initial GSAP state — drawer starts off-screen right
  gsap.set(drawer, { x: '100%', visibility: 'visible' });
  gsap.set(overlay, { opacity: 0, display: 'none' });

  const openDrawer = (): void => {
    toggle.setAttribute('aria-expanded', 'true');
    toggle.setAttribute('aria-label', 'Close navigation');
    drawer.setAttribute('aria-hidden', 'false');
    toggle.classList.add(OPEN_CLASS);
    document.body.classList.add('drawer-open');

    gsap.set(overlay, { display: 'block' });
    gsap.to(overlay, { opacity: 1, duration: 0.25, ease: 'power2.out' });
    gsap.to(drawer, { x: '0%', duration: 0.35, ease: 'power3.out' });

    trapFocus(drawer, toggle);
  };

  const closeDrawer = (): void => {
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'Open navigation');
    drawer.setAttribute('aria-hidden', 'true');
    toggle.classList.remove(OPEN_CLASS);
    document.body.classList.remove('drawer-open');

    gsap.to(overlay, {
      opacity: 0,
      duration: 0.2,
      ease: 'power2.in',
      onComplete: () => {
        gsap.set(overlay, { display: 'none' });
      },
    });
    gsap.to(drawer, {
      x: '100%',
      duration: 0.3,
      ease: 'power3.in',
      onComplete: () => {
        toggle.focus();
      },
    });

    releaseFocus();
  };

  const isOpen = (): boolean => toggle.getAttribute('aria-expanded') === 'true';

  toggle.addEventListener('click', () => (isOpen() ? closeDrawer() : openDrawer()));
  overlay.addEventListener('click', closeDrawer);

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && isOpen()) closeDrawer();
  });

  // Close on nav link click (single-page or anchor nav)
  drawer.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', closeDrawer);
  });
}

// ─── Focus Trap ───────────────────────────────────────────────────────────────

let _removeTrap: (() => void) | null = null;

function trapFocus(container: HTMLElement, triggerEl: HTMLElement): void {
  releaseFocus();

  const focusable = Array.from(
    container.querySelectorAll<HTMLElement>(
      'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'
    )
  );

  if (focusable.length) focusable[0].focus();

  const handler = (e: KeyboardEvent): void => {
    if (e.key !== 'Tab') return;
    const first = focusable[0];
    const last = focusable[focusable.length - 1];

    if (e.shiftKey) {
      if (document.activeElement === first) {
        e.preventDefault();
        last.focus();
      }
    } else {
      if (document.activeElement === last) {
        e.preventDefault();
        first.focus();
      }
    }
  };

  container.addEventListener('keydown', handler);
  _removeTrap = () => container.removeEventListener('keydown', handler);
  void triggerEl; // keep reference in scope
}

function releaseFocus(): void {
  _removeTrap?.();
  _removeTrap = null;
}

// ─── Smooth Scroll ────────────────────────────────────────────────────────────

function initSmoothScroll(): void {
  document.querySelectorAll<HTMLAnchorElement>('a[href^="#"]').forEach(link => {
    link.addEventListener('click', e => {
      const href = link.getAttribute('href');
      if (!href || href === '#') return;
      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });
}
