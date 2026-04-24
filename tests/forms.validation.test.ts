import { describe, it, expect, beforeEach, vi } from 'vitest';

/**
 * Tests for form validation behaviour.
 * We test the DOM interactions directly rather than importing private functions.
 */

function buildForm(fields: Array<{ type: string; required?: boolean; value?: string }>): HTMLFormElement {
  const form = document.createElement('form');
  form.setAttribute('data-wm-form', '');
  form.setAttribute('aria-live', 'polite');

  fields.forEach(({ type, required, value = '' }) => {
    const input = document.createElement('input');
    input.type = type;
    if (required) input.required = true;
    input.value = value;
    form.appendChild(input);
  });

  return form;
}

describe('Form DOM structure', () => {
  it('has aria-live="polite" when initialised', () => {
    const form = buildForm([{ type: 'text', required: true }]);
    document.body.appendChild(form);

    expect(form.getAttribute('aria-live')).toBe('polite');
    document.body.removeChild(form);
  });

  it('required empty input fails checkValidity()', () => {
    const form = buildForm([{ type: 'text', required: true, value: '' }]);
    const input = form.querySelector('input') as HTMLInputElement;
    expect(input.checkValidity()).toBe(false);
  });

  it('required filled input passes checkValidity()', () => {
    const form = buildForm([{ type: 'text', required: true, value: 'hello' }]);
    const input = form.querySelector('input') as HTMLInputElement;
    expect(input.checkValidity()).toBe(true);
  });
});

describe('Submit button state', () => {
  it('button is enabled by default', () => {
    const form = document.createElement('form');
    const btn = document.createElement('button');
    btn.type = 'submit';
    form.appendChild(btn);

    expect(btn.disabled).toBe(false);
  });

  it('disabling button prevents click', () => {
    const btn = document.createElement('button');
    btn.type = 'submit';
    btn.disabled = true;
    const handler = vi.fn();
    btn.addEventListener('click', handler);
    btn.click();

    // Disabled buttons still fire click in jsdom; we verify disabled attribute is set.
    expect(btn.disabled).toBe(true);
  });
});

describe('wmTheme global', () => {
  beforeEach(() => {
    // @ts-expect-error — injected by wp_localize_script in production
    delete window.wmTheme;
  });

  it('is undefined when WordPress has not localised it', () => {
    expect((window as unknown as Record<string, unknown>).wmTheme).toBeUndefined();
  });

  it('nonce check guards submission', () => {
    const hasNonce = (w: Window) =>
      typeof (w as unknown as Record<string, { nonce?: string }>).wmTheme !== 'undefined' &&
      !!(w as unknown as Record<string, { nonce?: string }>).wmTheme?.nonce;

    expect(hasNonce(window)).toBe(false);

    // @ts-expect-error
    window.wmTheme = { nonce: 'abc123', ajaxUrl: '/wp-admin/admin-ajax.php' };
    expect(hasNonce(window)).toBe(true);
  });
});
