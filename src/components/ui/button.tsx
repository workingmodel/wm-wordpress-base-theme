import * as React from 'react';
import { cva, type VariantProps } from 'class-variance-authority';
import { cn } from '@/lib/utils';

const buttonVariants = cva(
  'inline-flex items-center justify-center font-headline text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50',
  {
    variants: {
      variant: {
        default:   'bg-black text-white border border-black hover:bg-transparent hover:text-black',
        outline:   'bg-transparent text-black border border-black hover:bg-black hover:text-white',
        ghost:     'hover:bg-black/5 text-black border border-transparent',
        accent:    'bg-[#ffe835] text-black border border-[#ffe835] hover:bg-transparent hover:text-black',
        destructive: 'bg-red-600 text-white hover:bg-red-700',
        link:      'text-black underline-offset-4 hover:underline p-0 h-auto',
      },
      size: {
        default: 'px-6 py-3',
        sm:      'px-4 py-2 text-xs',
        lg:      'px-8 py-4 text-base',
        icon:    'h-9 w-9',
      },
    },
    defaultVariants: {
      variant: 'default',
      size: 'default',
    },
  }
);

export interface ButtonProps
  extends React.ButtonHTMLAttributes<HTMLButtonElement>,
    VariantProps<typeof buttonVariants> {
  asChild?: boolean;
}

const Button = React.forwardRef<HTMLButtonElement, ButtonProps>(
  ({ className, variant, size, ...props }, ref) => (
    <button
      className={cn(buttonVariants({ variant, size, className }))}
      ref={ref}
      {...props}
    />
  )
);
Button.displayName = 'Button';

export { Button, buttonVariants };
