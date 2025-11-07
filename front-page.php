<?php get_header(); ?>

<!-- Hero Section -->
<section id="home" class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900 text-white py-20 lg:py-32 overflow-hidden">
  
  <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center">
      <!-- Main Headline -->
      <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
        Recover the Revenue<br>
        <span class="text-blue-300">You've Already Earned</span>
      </h1>
      
      <!-- Subheadline -->
      <p class="text-xl md:text-2xl text-blue-100 mb-8 max-w-4xl mx-auto leading-relaxed">
        We help out-of-network surgeons reclaim thousands in unpaid and underpaid claims — without adding staff, chasing insurers, or fighting bureaucracy.
      </p>
      
      <!-- CTA Button -->
      <div class="mb-12">
        <a href="<?php echo home_url('/application'); ?>" class="inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-8 rounded-lg text-lg transition-colors duration-300 shadow-lg hover:shadow-xl">
          Get Paid What You're Owed
        </a>
      </div>
      
      <!-- Trust Indicators -->
      <div class="flex flex-wrap justify-center items-center gap-8 text-blue-200 text-sm">
        <div class="flex items-center">
          <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
          </svg>
          No Upfront Costs
        </div>
        <div class="flex items-center">
          <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
          </svg>
          Expert Legal Team
        </div>
        <div class="flex items-center">
          <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
          </svg>
          Proven Results
        </div>
      </div>
    </div>
  </div>
</section>

<?php get_template_part('template-parts/elevator-pitch'); ?>

<?php get_template_part('template-parts/services'); ?>

<?php get_template_part('template-parts/process'); ?>

<?php get_template_part('template-parts/testimonial'); ?>

<?php get_template_part('template-parts/cta'); ?>

<?php get_footer(); ?>
