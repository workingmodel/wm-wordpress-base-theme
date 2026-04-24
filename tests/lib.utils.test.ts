import { describe, it, expect } from 'vitest';
import { cn, debounce } from '@/lib/utils';

describe('cn()', () => {
  it('merges class strings', () => {
    expect(cn('foo', 'bar')).toBe('foo bar');
  });

  it('resolves Tailwind conflicts — last wins', () => {
    expect(cn('p-4', 'p-6')).toBe('p-6');
  });

  it('ignores falsy values', () => {
    expect(cn('foo', false, undefined, null, 'bar')).toBe('foo bar');
  });

  it('handles conditional objects', () => {
    expect(cn('base', { active: true, disabled: false })).toBe('base active');
  });
});

describe('debounce()', () => {
  it('calls the function after the delay', async () => {
    let count = 0;
    const inc = debounce(() => { count++; }, 50);

    inc();
    inc();
    inc();

    expect(count).toBe(0);
    await new Promise((r) => setTimeout(r, 80));
    expect(count).toBe(1);
  });

  it('resets the timer on repeated calls', async () => {
    let count = 0;
    const inc = debounce(() => { count++; }, 50);

    inc();
    await new Promise((r) => setTimeout(r, 30));
    inc(); // reset
    await new Promise((r) => setTimeout(r, 30));

    expect(count).toBe(0); // not fired yet
    await new Promise((r) => setTimeout(r, 40));
    expect(count).toBe(1);
  });
});
