# Shadcn UI Integration Guide

This theme includes Shadcn UI, a collection of re-usable components built with Radix UI and Tailwind CSS.

## What is Shadcn UI?

Shadcn UI is not a traditional component library. Instead, it's a collection of components that you copy into your project. This means you own the code and can customize it however you want.

## Installation

Shadcn UI is already configured in this theme. To install components, use the CLI:

```bash
npx shadcn-ui@latest add [component-name]
```

### Example: Installing Common Components

```bash
# Buttons
npx shadcn-ui@latest add button

# Cards
npx shadcn-ui@latest add card

# Dialogs/Modals
npx shadcn-ui@latest add dialog

# Forms
npx shadcn-ui@latest add form input label

# Navigation
npx shadcn-ui@latest add navigation-menu

# Dropdowns
npx shadcn-ui@latest add dropdown-menu

# Tables
npx shadcn-ui@latest add table

# Accordions
npx shadcn-ui@latest add accordion
```

## Configuration

The theme is configured via `components.json`:

```json
{
  "style": "default",
  "rsc": false,
  "tsx": true,
  "tailwind": {
    "config": "tailwind.config.js",
    "css": "src/assets/styles/main.scss",
    "cssVariables": true
  },
  "aliases": {
    "components": "@/components",
    "utils": "@/lib/utils",
    "ui": "@/components/ui"
  }
}
```

## Using Components

### In React Components

Components are installed in `src/components/ui/`. Import and use them:

```tsx
import { Button } from '@/components/ui/button';
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card';

export function MyComponent() {
  return (
    <Card>
      <CardHeader>
        <CardTitle>Hello World</CardTitle>
      </CardHeader>
      <CardContent>
        <Button>Click me</Button>
      </CardContent>
    </Card>
  );
}
```

### In Gutenberg Blocks

You can use Shadcn UI components in custom Gutenberg blocks:

```tsx
// src/blocks/my-block/edit.tsx
import { Button } from '@/components/ui/button';

export default function Edit() {
  return (
    <div>
      <Button>Edit Mode</Button>
    </div>
  );
}
```

### Class Name Utilities

Use the `cn` utility function for merging Tailwind classes:

```tsx
import { cn } from '@/lib/utils';

<div className={cn(
  'base-class',
  isActive && 'active-class',
  className // Allow prop overrides
)} />
```

## Design Tokens

All Shadcn UI design tokens are available:

### Colors

```tsx
// Primary colors
<div className="bg-primary text-primary-foreground" />

// Secondary colors
<div className="bg-secondary text-secondary-foreground" />

// Muted colors
<div className="bg-muted text-muted-foreground" />

// Accent colors
<div className="bg-accent text-accent-foreground" />

// Destructive (for errors)
<div className="bg-destructive text-destructive-foreground" />
```

### Border Radius

```tsx
<div className="rounded-lg" />  // Uses --radius
<div className="rounded-md" />  // --radius - 2px
<div className="rounded-sm" />  // --radius - 4px
```

### CSS Variables

All colors use CSS variables for easy theming:

```scss
.my-component {
  background-color: hsl(var(--background));
  color: hsl(var(--foreground));
  border-color: hsl(var(--border));
}
```

## Dark Mode

Dark mode is supported via the `dark` class:

```html
<html class="dark">
  <!-- Dark mode styles applied -->
</html>
```

Toggle dark mode in JavaScript:

```tsx
document.documentElement.classList.toggle('dark');
```

## Customization

### Changing Colors

Edit CSS variables in `src/assets/styles/config/_variables.scss`:

```scss
:root {
  --primary: 222.2 47.4% 11.2%;
  --primary-foreground: 210 40% 98%;
  // ... other colors
}
```

### Customizing Components

Since components are copied into your project, you can edit them directly:

1. Components are in `src/components/ui/`
2. Edit the component file directly
3. Your changes won't be overwritten

### Adding New Components

1. Install via CLI: `npx shadcn-ui@latest add [component]`
2. Component is added to `src/components/ui/`
3. Import and use as needed

## Available Components

Browse all available components at [ui.shadcn.com](https://ui.shadcn.com/docs/components)

Popular components include:
- **Button** - Various button styles and sizes
- **Card** - Container component
- **Dialog** - Modal dialogs
- **Form** - Form components with validation
- **Input** - Text inputs
- **Label** - Form labels
- **Select** - Dropdown selects
- **Textarea** - Multi-line text input
- **Checkbox** - Checkbox inputs
- **Radio Group** - Radio button groups
- **Switch** - Toggle switches
- **Slider** - Range sliders
- **Tabs** - Tab navigation
- **Accordion** - Collapsible content
- **Alert** - Alert messages
- **Badge** - Status badges
- **Avatar** - User avatars
- **Dropdown Menu** - Dropdown menus
- **Navigation Menu** - Navigation components
- **Popover** - Popover content
- **Tooltip** - Tooltips
- **Table** - Data tables
- **Separator** - Visual dividers
- **Skeleton** - Loading placeholders
- **Toast** - Toast notifications

## Best Practices

1. **Install only what you need** - Components are copied, not bundled
2. **Customize freely** - Edit components to match your design
3. **Use TypeScript** - All components are TypeScript
4. **Follow accessibility** - Components follow WCAG guidelines
5. **Test dark mode** - Ensure components work in both themes

## Integration with WordPress

### Option 1: Gutenberg Blocks

Use Shadcn UI components in custom blocks:

```tsx
// Register block with React
registerBlockType('wm/my-block', {
  edit: EditComponent, // Uses Shadcn UI
  save: SaveComponent,
});
```

### Option 2: Headless WordPress

Use Shadcn UI in a headless WordPress setup:

```tsx
// Next.js or React app
import { Button } from '@/components/ui/button';

export default function Page({ data }) {
  return (
    <div>
      <h1>{data.title}</h1>
      <Button>Learn More</Button>
    </div>
  );
}
```

### Option 3: PHP Templates

While Shadcn UI is React-based, you can use the CSS classes in PHP templates:

```php
<div class="rounded-lg border bg-card text-card-foreground p-6">
  <h2 class="text-2xl font-semibold">Card Title</h2>
  <p>Card content</p>
</div>
```

## Resources

- [Shadcn UI Documentation](https://ui.shadcn.com)
- [Radix UI Documentation](https://www.radix-ui.com)
- [Tailwind CSS Documentation](https://tailwindcss.com)

## Support

For Shadcn UI specific issues, check the [Shadcn UI GitHub](https://github.com/shadcn-ui/ui).

