<?php
/*
Template Name: Application Form
*/
get_header(); ?>

<!-- Application Form Page -->
<section class="py-16 lg:py-24 bg-gray-50">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="text-center mb-12">
      <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
        Surgeon Revenue Recovery
      </h1>
      <h2 class="text-2xl md:text-3xl font-semibold text-blue-600 mb-6">
        Application Form
      </h2>
      <p class="text-lg text-gray-700 max-w-3xl mx-auto">
        Start your revenue recovery journey today. Complete the form below to get started with our expert team.
      </p>
    </div>

    <!-- Application Form Container -->
    <div class="bg-white rounded-lg shadow-lg p-8 md:p-12">
      <div class="mb-8">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">
          Get Started with Revenue Recovery
        </h3>
        <p class="text-gray-600">
          Please provide your information below and our team will contact you within 24 hours to discuss your revenue recovery opportunities.
        </p>
      </div>

      <!-- APPLICATION FORM -->
      <div class="application-form">
        <?php echo do_shortcode('[contact-form-7 id="2a3ee86" title="Contact form 1"]'); ?>
      </div>

      <!-- Contact Information -->
      <div class="mt-12 pt-8 border-t border-gray-200">
        <div class="text-center">
          <h4 class="text-lg font-semibold text-gray-900 mb-4">
            Need Help with Your Application?
          </h4>
          <p class="text-gray-600 mb-6">
            Our team is here to assist you through the application process.
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="tel:<?php echo COMPANY_PHONE_LINK; ?>" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition-colors">
              Call <?php echo COMPANY_PHONE; ?>
            </a>
            <a href="mailto:<?php echo COMPANY_EMAIL; ?>" class="inline-block bg-transparent border-2 border-blue-600 hover:bg-blue-600 hover:text-white text-blue-600 font-bold py-3 px-6 rounded-lg transition-colors">
              Email Us
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Additional Information -->
    <div class="mt-12 text-center">
      <div class="bg-blue-50 rounded-lg p-8">
        <h4 class="text-lg font-semibold text-gray-900 mb-4">
          What Happens Next?
        </h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
          <div>
            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
              <span class="text-white font-bold">1</span>
            </div>
            <h5 class="font-semibold text-gray-900 mb-2">Submit Application</h5>
            <p class="text-gray-600">Complete and submit your application form</p>
          </div>
          <div>
            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
              <span class="text-white font-bold">2</span>
            </div>
            <h5 class="font-semibold text-gray-900 mb-2">Initial Review</h5>
            <p class="text-gray-600">Our team reviews your case within 24 hours</p>
          </div>
          <div>
            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
              <span class="text-white font-bold">3</span>
            </div>
            <h5 class="font-semibold text-gray-900 mb-2">Get Started</h5>
            <p class="text-gray-600">Begin your revenue recovery process</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
