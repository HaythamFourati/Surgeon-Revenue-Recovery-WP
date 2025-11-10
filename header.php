<!DOCTYPE html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?>>
    <!-- Main Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
          <!-- Logo -->
          <div class="flex items-center">
            <a href="<?php echo home_url(); ?>" class="flex items-center">
              <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <div>
                <h1 class="text-xl font-bold text-gray-900">Surgeon Revenue Recovery</h1>
                <p class="text-sm text-gray-600">Reclaim Your Rightful Earnings</p>
              </div>
            </a>
          </div>

          <!-- Desktop Navigation -->
          <nav class="hidden lg:flex items-center space-x-8">
            <a href="<?php echo home_url('/application'); ?>" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Application</a>
            <a href="<?php echo home_url('/#services'); ?>" class="text-gray-700 hover:text-blue-600 font-medium transition-colors smooth-scroll">Services</a>
            <a href="<?php echo home_url('/#about'); ?>" class="text-gray-700 hover:text-blue-600 font-medium transition-colors smooth-scroll">About</a>
            <a href="<?php echo home_url('/#process'); ?>" class="text-gray-700 hover:text-blue-600 font-medium transition-colors smooth-scroll">Process</a>
            <a href="<?php echo home_url('/blog'); ?>" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Blog</a>
            <a href="<?php echo home_url('/#contact'); ?>" class="text-gray-700 hover:text-blue-600 font-medium transition-colors smooth-scroll">Contact</a>
          </nav>

          <!-- CTA Button & Mobile Menu -->
          <div class="flex items-center space-x-4">
            <a href="tel:<?php echo COMPANY_PHONE_LINK; ?>" class="hidden sm:inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
              Free Consultation
            </a>
            
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-button" class="lg:hidden p-2 rounded-md text-gray-700 hover:text-blue-600 hover:bg-gray-100 transition-colors">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
              </svg>
            </button>
          </div>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="lg:hidden hidden border-t border-gray-200 py-4">
          <div class="flex flex-col space-y-4">
            <a href="<?php echo home_url('/application'); ?>" class="text-gray-700 hover:text-blue-600 font-medium py-2 transition-colors">Application</a>
            <a href="<?php echo home_url('/#services'); ?>" class="text-gray-700 hover:text-blue-600 font-medium py-2 transition-colors smooth-scroll">Services</a>
            <a href="<?php echo home_url('/#about'); ?>" class="text-gray-700 hover:text-blue-600 font-medium py-2 transition-colors smooth-scroll">About</a>
            <a href="<?php echo home_url('/#process'); ?>" class="text-gray-700 hover:text-blue-600 font-medium py-2 transition-colors smooth-scroll">Process</a>
            <a href="<?php echo home_url('/blog'); ?>" class="text-gray-700 hover:text-blue-600 font-medium py-2 transition-colors">Blog</a>
            <a href="<?php echo home_url('/#contact'); ?>" class="text-gray-700 hover:text-blue-600 font-medium py-2 transition-colors smooth-scroll">Contact</a>
            <a href="tel:<?php echo COMPANY_PHONE_LINK; ?>" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg text-center transition-colors">
              Free Consultation
            </a>
          </div>
        </div>
      </div>
    </header>

    <script>
      // Mobile menu toggle
      document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (mobileMenuButton && mobileMenu) {
          mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
          });
        }
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('.smooth-scroll').forEach(anchor => {
          anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            const url = new URL(href, window.location.origin);
            const hash = url.hash;
            
            // Only handle smooth scrolling if we're on the same page (homepage)
            if (url.pathname === window.location.pathname && hash) {
              e.preventDefault();
              const target = document.querySelector(hash);
              if (target) {
                target.scrollIntoView({
                  behavior: 'smooth',
                  block: 'start'
                });
                // Close mobile menu if open
                if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                  mobileMenu.classList.add('hidden');
                }
              }
            }
            // If we're on a different page, let the browser handle the navigation normally
          });
        });
      });
    </script>