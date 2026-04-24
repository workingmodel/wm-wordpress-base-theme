/**
 * Animation Initialization
 *
 * Sets up all scroll-triggered and interactive animations.
 */

import { animateOnScroll, gsap, ScrollTrigger } from '../gsap/init';

export { animateOnScroll };

/**
 * Initialize all animations
 */
export function initAnimations(): void {
  // Check if GSAP is available
  if (typeof gsap === 'undefined' || !ScrollTrigger) {
    console.warn('GSAP or ScrollTrigger not available');
    return;
  }

  // Initialize fade-in animations
  initFadeInAnimations();

  // Initialize parallax effects
  initParallaxEffects();

  // Add more animation initializers here
}

/**
 * Fade-in animations for elements with .fade-in-on-scroll class
 */
function initFadeInAnimations(): void {
  const elements = document.querySelectorAll('.fade-in-on-scroll');

  elements.forEach(element => {
    animateOnScroll(
      element,
      {
        opacity: 1,
        y: 0,
        duration: 0.8,
        ease: 'power2.out',
      },
      {
        start: 'top 85%',
      }
    );

    // Set initial state
    gsap.set(element, { opacity: 0, y: 30 });
  });
}

/**
 * Parallax effects for elements with .parallax class
 */
function initParallaxEffects(): void {
  const elements = document.querySelectorAll('.parallax');

  elements.forEach(element => {
    ScrollTrigger.create({
      trigger: element,
      start: 'top bottom',
      end: 'bottom top',
      scrub: true,
      animation: gsap.to(element, {
        y: -100,
        ease: 'none',
      }),
    });
  });
}
