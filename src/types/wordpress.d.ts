/**
 * WordPress TypeScript Definitions
 * 
 * Type definitions for WordPress globals and functions.
 */

declare global {
  interface Window {
    wmTheme?: {
      ajaxUrl: string;
      nonce: string;
      themeUri: string;
    };
  }
}

// WordPress AJAX types
interface WordPressAjaxResponse {
  success: boolean;
  data?: {
    message?: string;
    [key: string]: unknown;
  };
}

export {};

