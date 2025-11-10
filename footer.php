    <!-- Footer -->
    <footer class="bg-gray-900 text-white">
      <!-- Main Footer Content -->
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          
          <!-- Company Info -->
          <div class="lg:col-span-1">
            <div class="flex items-center mb-6">
              <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <div>
                <h3 class="text-lg font-bold">Surgeon Revenue Recovery</h3>
                <p class="text-sm text-gray-400">Reclaim Your Rightful Earnings</p>
              </div>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              We specialize in helping out-of-network surgeons recover unpaid and underpaid insurance claims through expert legal advocacy and proven recovery strategies.
            </p>
          </div>

          <!-- Services -->
          <div>
            <h4 class="text-lg font-semibold mb-6">Our Services</h4>
            <ul class="space-y-3">
              <li><a href="<?php echo home_url('/#services'); ?>" class="text-gray-300 hover:text-white transition-colors smooth-scroll">Out-of-Network Claim Recovery</a></li>
              <li><a href="<?php echo home_url('/#services'); ?>" class="text-gray-300 hover:text-white transition-colors smooth-scroll">Underpayment Appeals</a></li>
              <li><a href="<?php echo home_url('/#services'); ?>" class="text-gray-300 hover:text-white transition-colors smooth-scroll">Surprise Billing & Arbitration</a></li>
            </ul>
          </div>

          <!-- Quick Links -->
          <div>
            <h4 class="text-lg font-semibold mb-6">Quick Links</h4>
            <ul class="space-y-3">
              <li><a href="<?php echo home_url('/#about'); ?>" class="text-gray-300 hover:text-white transition-colors smooth-scroll">About Us</a></li>
              <li><a href="<?php echo home_url('/#process'); ?>" class="text-gray-300 hover:text-white transition-colors smooth-scroll">Our Process</a></li>
              <li><a href="<?php echo home_url('/#services'); ?>" class="text-gray-300 hover:text-white transition-colors smooth-scroll">Services</a></li>
              <li><a href="<?php echo home_url('/#contact'); ?>" class="text-gray-300 hover:text-white transition-colors smooth-scroll">Contact</a></li>
              <li><a href="<?php echo home_url('/#home'); ?>" class="text-gray-300 hover:text-white transition-colors smooth-scroll">Back to Top</a></li>
            </ul>
          </div>

          <!-- Contact Info -->
          <div>
            <h4 class="text-lg font-semibold mb-6">Contact Us</h4>
            <div class="space-y-4">
              <div class="flex items-start">
                <svg class="w-5 h-5 text-blue-400 mr-3 mt-1" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                </svg>
                <div>
                  <p class="text-gray-300"><?php echo COMPANY_PHONE; ?></p>
                  <p class="text-sm text-gray-400">Mon-Fri 9AM-6PM EST</p>
                </div>
              </div>
              
              <div class="flex items-start">
                <svg class="w-5 h-5 text-blue-400 mr-3 mt-1" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                  <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                </svg>
                <div>
                  <p class="text-gray-300"><?php echo COMPANY_EMAIL; ?></p>
                  <p class="text-sm text-gray-400">24/7 Email Support</p>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>

      <!-- Bottom Bar -->
      <div class="border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
          <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="text-gray-400 text-sm mb-4 md:mb-0">
              <p>&copy; <?php echo date('Y'); ?> Surgeon Revenue Recovery. All rights reserved.</p>
            </div>
            
            <div class="flex flex-wrap justify-center md:justify-end space-x-6 text-sm">
              <a href="<?php echo home_url('/privacy-policy'); ?>" class="text-gray-400 hover:text-white transition-colors">Privacy Policy</a>
              <a href="<?php echo home_url('/terms-of-service'); ?>" class="text-gray-400 hover:text-white transition-colors">Terms of Service</a>
              <a href="<?php echo home_url('/disclaimer'); ?>" class="text-gray-400 hover:text-white transition-colors">Legal Disclaimer</a>
              <a href="<?php echo home_url('/sitemap'); ?>" class="text-gray-400 hover:text-white transition-colors">Sitemap</a>
            </div>
          </div>
          
          <!-- Tagline -->
          <div class="text-center mt-6 pt-6 border-t border-gray-800">
            <p class="text-gray-500 text-sm italic">
              🩺 "You saved the patient. We'll save your revenue." - Where surgical skill meets financial justice.
            </p>
          </div>
        </div>
      </div>
    </footer>

    <script>
      // Smooth scrolling for footer anchor links
      document.addEventListener('DOMContentLoaded', function() {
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
              }
            }
            // If we're on a different page, let the browser handle the navigation normally
          });
        });
      });
    </script>

    <?php wp_footer(); ?>
  </body>
</html>
