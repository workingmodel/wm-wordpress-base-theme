import * as React from 'react';
import { cva, type VariantProps } from 'class-variance-authority';
import { cn } from '@/lib/utils';

const badgeVariants = cva(
  'inline-flex items-center border px-2.5 py-0.5 text-xs font-semibold font-headline transition-colors',
  {
    variants: {
      variant: {
        default:     'border-black bg-black text-white',
        outline:     'border-black bg-transparent text-black',
        accent:      'border-[#ffe835] bg-[#ffe835] text-black',
        destructive: 'border-red-600 bg-red-600 text-white',
        secondary:   'border-black/20 bg-black/5 text-black',
      },
    },
    defaultVariants: { variant: 'default' },
  }
);

export interface BadgeProps
  extends React.HTMLAttributes<HTMLDivElement>,
    VariantProps<typeof badgeVariants> {}

function Badge({ className, variant, ...props }: BadgeProps) {
  return <div className={cn(badgeVariants({ variant }), className)} {...props} />;
}

export { Badge, badgeVariants };
