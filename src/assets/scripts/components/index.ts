/**
 * Component Initialization
 * 
 * Initializes all interactive components.
 */

import { initNavigation } from './navigation';
import { initForms } from './forms';
import { initBlueprintBorders } from './blueprint-borders';

/**
 * Initialize all components
 */
export function initComponents(): void {
  initNavigation();
  initForms();
  initBlueprintBorders();
}

