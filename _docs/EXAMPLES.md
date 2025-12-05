# Usage Examples

Practical examples for common tasks and patterns.

## GSAP Animations

### Fade In on Scroll

Add the class to any element:
```html
<div class="fade-in-on-scroll">
  This will fade in when scrolled into view
</div>
```

### Custom Scroll Animation

```typescript
import { animateOnScroll } from '@/assets/scripts/gsap/init';

animateOnScroll('.my-element', {
  opacity: 1,
  scale: 1,
  rotation: 0,
  duration: 1,
  ease: 'power3.out',
}, {
  start: 'top 80%',
  end: 'bottom 20%',
});
```

### Parallax Effect

Add the class:
```html
<div class="parallax">
  This will parallax scroll
</div>
```

### Stagger Animation

```typescript
import { gsap, ScrollTrigger } from '@/assets/scripts/gsap/init';

ScrollTrigger.create({
  trigger: '.container',
  start: 'top 80%',
  animation: gsap.from('.item', {
    opacity: 0,
    y: 50,
    stagger: 0.1,
    duration: 0.8,
  }),
});
```

## Blueprint Borders

### Basic Box

```html
<div class="blueprint-border">
  <div class="blueprint-corner blueprint-corner-top-left-v"></div>
  <div class="blueprint-corner blueprint-corner-top-left-h"></div>
  <div class="blueprint-corner blueprint-corner-top-right-v"></div>
  <div class="blueprint-corner blueprint-corner-top-right-h"></div>
  <div class="blueprint-corner blueprint-corner-bottom-left-v"></div>
  <div class="blueprint-corner blueprint-corner-bottom-left-h"></div>
  <div class="blueprint-corner blueprint-corner-bottom-right-v"></div>
  <div class="blueprint-corner blueprint-corner-bottom-right-h"></div>
  
  <p>Content here</p>
</div>
```

### With Background Color

```html
<div class="blueprint-border bg-yellow-accent">
  <!-- corners -->
  <p class="font-semibold">Highlighted content</p>
</div>
```

### Disable Hover Effect

```html
<div class="blueprint-border no-hover">
  <!-- corners -->
  <p>No hover effect</p>
</div>
```

## Tailwind Utilities

### Responsive Typography

```html
<h1 class="text-responsive-3xl md:text-responsive-5xl">
  Responsive Heading
</h1>

<p class="text-responsive-base md:text-responsive-lg">
  Responsive body text
</p>
```

### Custom Spacing

```html
<div class="mt-section-gap mb-section-gap">
  Uses custom section gap spacing
</div>

<div class="ml-gutter mr-gutter">
  Uses gutter width spacing
</div>
```

### Pattern Colors

```html
<div class="border border-pattern-fg">
  Border using pattern foreground color
</div>
```

## WordPress Template Functions

### Get ACF Field

```php
<?php
// With fallback
$title = wm_get_field('title', 'Default Title');

// Check if exists
if (wm_has_field('subtitle')) {
  echo wm_get_field('subtitle');
}
?>
```

### Get ACF Option

```php
<?php
$site_logo = wm_get_option('site_logo');
$footer_text = wm_get_option('footer_text', 'Default footer text');
?>
```

### Custom Excerpt

```php
<?php
// 30 word excerpt
echo wm_get_excerpt(30);

// Custom more text
echo wm_get_excerpt(20, '... read more');
?>
```

## Form Handling

### Basic Form

```html
<form data-wm-form method="post" action="">
  <label for="name">Name</label>
  <input type="text" id="name" name="name" required>
  
  <label for="email">Email</label>
  <input type="email" id="email" name="email" required>
  
  <button type="submit" data-original-text="Submit">Submit</button>
</form>
```

The form will automatically:
- Validate on submit
- Show error messages
- Submit via AJAX (if WordPress AJAX is configured)
- Show success/error feedback

## Navigation

### Mobile Menu Toggle

```html
<button class="mobile-menu-toggle" aria-expanded="false">
  Menu
</button>

<nav class="mobile-menu">
  <!-- Menu items -->
</nav>
```

The JavaScript will automatically handle the toggle.

### Smooth Scroll Links

Any anchor link will automatically smooth scroll:

```html
<a href="#section-id">Go to Section</a>
```

## CSS Variables

### Using Pattern Colors

```scss
.my-element {
  border-color: var(--pattern-fg);
  background-color: var(--color-black);
  color: var(--color-white);
}
```

### Dark Mode Support

```scss
.dark {
  --pattern-fg: rgba(255, 255, 255, 0.25);
}

.my-element {
  border-color: var(--pattern-fg); // Automatically adapts
}
```

## Component Patterns

### Link Highlight

```html
<a href="/page" class="link-highlight">Link Text</a>
```

### Fade In Animations

```html
<div class="fade-in fade-in-delay-2">
  Fades in with 0.4s delay
</div>
```

### Screen Reader Only

```html
<span class="sr-only">Hidden from view, visible to screen readers</span>
```

## Gutenberg Blocks

### Register Custom Block

In `src/inc/block-setup.php`:

```php
acf_register_block_type(array(
  'name' => 'wm-custom-block',
  'title' => __('Custom Block', 'wm-base-theme'),
  'description' => __('A custom block example.', 'wm-base-theme'),
  'render_template' => get_template_directory() . '/src/blocks/wm-custom-block/template.php',
  'category' => 'wm-blocks',
  'icon' => 'block-default',
  'keywords' => array('custom', 'example'),
));
```

## Performance Tips

### Lazy Load Images

```html
<img src="image.jpg" loading="lazy" alt="Description">
```

### Code Splitting

Vite automatically splits code. Import components dynamically:

```typescript
const MyComponent = await import('./components/MyComponent');
```

### Optimize GSAP

Only import what you need:

```typescript
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
// Don't import entire GSAP library
```

## Best Practices

1. **Always build before deploying**: Run `npm run build`
2. **Use TypeScript**: Get type safety and better IDE support
3. **Follow WordPress standards**: Use WordPress functions and hooks
4. **Test responsive**: Check mobile, tablet, and desktop
5. **Optimize images**: Compress images before adding to theme
6. **Use semantic HTML**: Proper heading hierarchy, ARIA labels
7. **Accessibility**: Test with screen readers, keyboard navigation

