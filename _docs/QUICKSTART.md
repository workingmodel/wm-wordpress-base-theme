# Quick Start Guide

Get up and running with WM Base Theme in minutes.

## Prerequisites

- WordPress installation (6.0+)
- PHP 8.0+
- Node.js 18.x+
- npm or yarn

## Installation Steps

### 1. Install Node Dependencies

```bash
npm install
```

### 2. Build Assets

For development:
```bash
npm run dev
```

For production:
```bash
npm run build
```

### 3. Install Theme in WordPress

1. Copy the entire theme folder to `wp-content/themes/wm-wp-base-theme/`
2. Or use a symlink during development:
   ```bash
   ln -s /path/to/WM-WP-base-theme /path/to/wordpress/wp-content/themes/wm-wp-base-theme
   ```

### 4. Activate Theme

1. Go to WordPress Admin > Appearance > Themes
2. Activate "WM Base Theme"

### 5. Configure Menus

1. Go to Appearance > Menus
2. Create a menu and assign it to "Primary Menu" location
3. Optionally create a "Footer Menu"

## Development Workflow

### During Development

1. Start the dev server:
   ```bash
   npm run dev
   ```
   
2. Make changes to files in `src/`
3. Changes will hot-reload automatically
4. Check browser console for any errors

### Before Deploying

1. Build production assets:
   ```bash
   npm run build
   ```

2. Commit the `dist/` folder (or configure your deployment to build)

## Common Tasks

### Adding a New Component

1. **Create SCSS file**: `src/assets/styles/components/_my-component.scss`
2. **Import in main.scss**: Add `@import 'components/my-component';`
3. **Create TypeScript file**: `src/assets/scripts/components/my-component.ts`
4. **Import in components/index.ts**: Add `import { initMyComponent } from './my-component';`
5. **Initialize**: Add `initMyComponent();` to `initComponents()`

### Adding GSAP Animation

```typescript
import { animateOnScroll, gsap } from '@/assets/scripts/gsap/init';

// Simple fade-in
animateOnScroll('.my-element', {
  opacity: 1,
  y: 0,
  duration: 0.8,
});

// Custom ScrollTrigger
import { ScrollTrigger } from '@/assets/scripts/gsap/init';

ScrollTrigger.create({
  trigger: '.my-element',
  start: 'top center',
  animation: gsap.to('.my-element', {
    x: 100,
    duration: 1,
  }),
});
```

### Using Blueprint Borders

Add the class to any element:
```html
<div class="blueprint-border">
  <div class="blueprint-corner blueprint-corner-top-left-v"></div>
  <div class="blueprint-corner blueprint-corner-top-left-h"></div>
  <!-- Add all 8 corners -->
  <p>Your content here</p>
</div>
```

### Using Tailwind Classes

All Tailwind utilities are available. Custom tokens from your style guide are included:

```html
<div class="text-responsive-base md:text-responsive-lg">
  Responsive typography
</div>

<div class="bg-yellow-accent">
  Yellow accent background
</div>
```

## Troubleshooting

### Assets Not Loading

1. Make sure you've run `npm run build`
2. Check that `dist/` folder exists
3. Verify file permissions
4. Check browser console for 404 errors

### HMR Not Working

1. Ensure dev server is running (`npm run dev`)
2. Check that Vite is accessible on `localhost:3000`
3. Verify WordPress is loading assets correctly

### TypeScript Errors

1. Run `npm run type-check` to see all errors
2. Fix linting issues with `npm run lint:fix`
3. Check `tsconfig.json` paths are correct

## Next Steps

- Read the full [README.md](./README.md) for detailed documentation
- Check `_docs/WM-STYLE-GUIDE.md` for design system reference
- Explore `src/` directory structure
- Review example templates in `src/templates/`

## Need Help?

- Check the [README.md](./README.md)
- Review WordPress documentation
- Open an issue on GitHub

