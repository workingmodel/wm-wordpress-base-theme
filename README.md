# WM WordPress Base Theme

A modern, developer-friendly WordPress base theme built with **Tailwind CSS**, **GSAP**, **TypeScript**, and **SCSS**. Designed for performance, maintainability, and ease of use.

**Developed by [Working Model Inc](https://workingmodel.co)**

## Features

- 🚀 **Vite** - Lightning-fast build tool with HMR
- 🎨 **Tailwind CSS** - Utility-first CSS framework
- 🎭 **Shadcn UI** - Beautiful, accessible React components
- ✨ **GSAP** - Professional animation library with ScrollTrigger
- 📘 **TypeScript** - Type-safe JavaScript
- ⚛️ **React** - Component library support
- 🎯 **SCSS** - Enhanced CSS with variables and mixins
- 🧱 **Gutenberg Blocks** - Custom block development setup
- 🔧 **ACF Support** - Advanced Custom Fields integration
- 📱 **Responsive** - Mobile-first design approach
- ♿ **Accessible** - WCAG compliant structure
- 🔒 **Secure** - WordPress coding standards

## Requirements

- **WordPress**: 6.0 or higher
- **PHP**: 8.0 or higher
- **Node.js**: 18.x or higher
- **npm** or **yarn**

## Quick Start

### 1. Install Dependencies

```bash
npm install
```

### 2. Development

Start the development server with hot module replacement:

```bash
npm run dev
```

This will:
- Watch for file changes
- Compile TypeScript and SCSS
- Enable hot module replacement (HMR)
- Serve assets on `http://localhost:3000`

### 3. Build for Production

Create optimized production assets:

```bash
npm run build
```

This will:
- Compile and minify TypeScript
- Process SCSS and Tailwind CSS
- Generate source maps
- Create versioned asset files
- Output to `dist/` directory

### 4. WordPress Setup

1. Copy the theme folder to your WordPress `wp-content/themes/` directory
2. Add `screenshot.png` (1200x900px) to theme root for theme preview (optional)
3. Activate the theme in WordPress admin
4. Configure your menus in **Appearance > Menus**
5. Customize theme options (if using ACF)

## Project Structure

```
WM-WP-base-theme/
├── dist/                      # Built assets (gitignored)
├── node_modules/              # Dependencies (gitignored)
├── src/                       # Source files
│   ├── assets/
│   │   ├── scripts/          # TypeScript files
│   │   │   ├── main.ts       # Main entry point
│   │   │   ├── admin.ts      # Admin scripts
│   │   │   ├── gsap/         # GSAP utilities
│   │   │   ├── animations/  # Animation functions
│   │   │   └── components/   # Component scripts
│   │   └── styles/           # SCSS files
│   │       ├── main.scss     # Main stylesheet
│   │       ├── config/       # Variables & mixins
│   │       ├── base/         # Base styles
│   │       ├── components/   # Component styles
│   │       ├── layout/       # Layout styles
│   │       └── wordpress/    # WordPress-specific
│   ├── inc/                  # PHP includes
│   │   ├── theme-functions.php
│   │   ├── acf-setup.php
│   │   └── block-setup.php
│   ├── templates/            # Template parts
│   └── types/                # TypeScript definitions
├── style.css                 # WordPress theme header
├── functions.php             # Theme functions
├── index.php                 # Main template
├── package.json              # Node dependencies
├── tsconfig.json             # TypeScript config
├── vite.config.ts           # Vite configuration
├── tailwind.config.js       # Tailwind config
└── postcss.config.js        # PostCSS config
```

## Development Workflow

### TypeScript

All TypeScript files are in `src/assets/scripts/`. The main entry point is `main.ts`.

**Key Files:**
- `main.ts` - Main initialization
- `gsap/init.ts` - GSAP setup and utilities
- `animations/index.ts` - Scroll-triggered animations
- `components/` - Interactive components

### SCSS & Tailwind

Styles are organized in `src/assets/styles/`:

- `main.scss` - Main entry point (imports all styles)
- `config/` - Variables and mixins
- `base/` - Reset, typography, utilities
- `components/` - Reusable components
- `layout/` - Header, footer, content areas

**Tailwind Configuration:**
Custom design tokens are defined in `tailwind.config.js` based on your style guide.

### GSAP Animations

GSAP is pre-configured with ScrollTrigger. Use the helper functions:

```typescript
import { animateOnScroll, gsap } from '@/assets/scripts/gsap/init';

// Animate element on scroll
animateOnScroll('.my-element', {
  opacity: 1,
  y: 0,
  duration: 0.8,
});
```

### WordPress Templates

Templates follow WordPress hierarchy:
- `index.php` - Fallback template
- `single.php` - Single post template
- `page.php` - Page template
- `archive.php` - Archive template
- `search.php` - Search results
- `404.php` - Not found page

Template parts are in `src/templates/`.

## Customization

### Design Tokens

Edit design tokens in:
- **SCSS**: `src/assets/styles/config/_variables.scss`
- **Tailwind**: `tailwind.config.js`

### Adding Components

1. Create component SCSS in `src/assets/styles/components/`
2. Import in `src/assets/styles/main.scss`
3. Add component TypeScript in `src/assets/scripts/components/`
4. Import in `src/assets/scripts/components/index.ts`

### Custom Blocks

Blocks are registered in `src/inc/block-setup.php`. To add a new block:

1. Create block template in `src/blocks/[block-name]/`
2. Register in `wm_register_blocks()` function
3. Add block styles if needed

### ACF Integration

ACF helper functions are available:

```php
// Get field value with fallback
$value = wm_get_field('field_name', 'default');

// Get option field
$option = wm_get_option('option_name', 'default');

// Check if field exists
if (wm_has_field('field_name')) {
  // Field has value
}
```

### Shadcn UI Components

Shadcn UI is integrated and ready to use! Install components using the CLI:

```bash
npx shadcn-ui@latest add button
npx shadcn-ui@latest add card
npx shadcn-ui@latest add dialog
```

Components will be installed in `src/components/ui/` and can be used in:
- **React-based Gutenberg blocks**
- **Headless WordPress setups**
- **Custom React components**

**Using Shadcn UI components:**

```tsx
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';

function MyComponent() {
  return (
    <Card>
      <Button>Click me</Button>
    </Card>
  );
}
```

**Utility function for class merging:**

```tsx
import { cn } from '@/lib/utils';

<div className={cn('base-class', condition && 'conditional-class')} />
```

**Available Shadcn UI design tokens:**
- All Shadcn UI colors are available as Tailwind classes
- Dark mode support included
- CSS variables for easy theming
- Fully accessible components

For detailed Shadcn UI documentation, see [`_docs/SHADCN.md`](./_docs/SHADCN.md).

## Scripts

- `npm run dev` - Start development server
- `npm run build` - Build for production
- `npm run preview` - Preview production build
- `npm run lint` - Lint TypeScript files
- `npm run lint:fix` - Fix linting issues
- `npm run format` - Format code with Prettier
- `npm run type-check` - Type check without emitting

## Browser Support

- Modern browsers (last 2 versions)
- IE 11 support via `@vitejs/plugin-legacy` (can be removed if not needed)

## Performance

The theme is optimized for performance:

- **Code splitting** - Separate entry points for main and admin
- **Asset versioning** - Automatic cache busting via Vite manifest
- **Minification** - Production builds are minified
- **Source maps** - Available for debugging
- **Tree shaking** - Unused code is removed

## WordPress Coding Standards

This theme follows:
- [WordPress PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/)
- [WordPress JavaScript Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/javascript/)

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

MIT License - see LICENSE file for details

## Support

For issues and questions, please open an issue on GitHub.

## Credits

**Developed by [Working Model Inc](https://workingmodel.co)**

Working Model Inc is a digital agency specializing in modern web development, WordPress solutions, and custom software development.

---

**Version**: 1.0.0  
**Last Updated**: 2024

