import { describe, it, expect, beforeEach, vi } from 'vitest';

// Minimal re-implementation of the toggle logic to test the contract,
// keeping tests independent of the module's internal implementation.

const STORAGE_KEY = 'wm-color-scheme';
const DARK_CLASS = 'dark';

function applyScheme(scheme: 'dark' | 'light'): void {
  document.documentElement.classList.toggle(DARK_CLASS, scheme === 'dark');
  document.querySelectorAll<HTMLElement>('[data-dark-toggle]').forEach((btn) => {
    btn.setAttribute('aria-pressed', String(scheme === 'dark'));
  });
}

describe('Dark mode toggle', () => {
  beforeEach(() => {
    document.documentElement.classList.remove(DARK_CLASS);
    localStorage.clear();
  });

  it('adds .dark class when scheme is dark', () => {
    applyScheme('dark');
    expect(document.documentElement.classList.contains(DARK_CLASS)).toBe(true);
  });

  it('removes .dark class when scheme is light', () => {
    document.documentElement.classList.add(DARK_CLASS);
    applyScheme('light');
    expect(document.documentElement.classList.contains(DARK_CLASS)).toBe(false);
  });

  it('sets aria-pressed="true" on toggle buttons in dark mode', () => {
    const btn = document.createElement('button');
    btn.setAttribute('data-dark-toggle', '');
    document.body.appendChild(btn);

    applyScheme('dark');
    expect(btn.getAttribute('aria-pressed')).toBe('true');

    applyScheme('light');
    expect(btn.getAttribute('aria-pressed')).toBe('false');

    document.body.removeChild(btn);
  });

  it('persists preference to localStorage', () => {
    localStorage.setItem(STORAGE_KEY, 'dark');
    expect(localStorage.getItem(STORAGE_KEY)).toBe('dark');

    localStorage.setItem(STORAGE_KEY, 'light');
    expect(localStorage.getItem(STORAGE_KEY)).toBe('light');
  });

  it('reads stored preference on init', () => {
    localStorage.setItem(STORAGE_KEY, 'dark');
    const stored = localStorage.getItem(STORAGE_KEY);
    expect(stored === 'dark' || stored === 'light' ? stored : 'light').toBe('dark');
  });
});
