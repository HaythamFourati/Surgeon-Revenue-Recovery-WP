<?php
/*
Template Name: Blog
*/
get_header(); ?>

<!-- Blog Page -->
<section class="py-16 lg:py-24 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="text-center mb-16">
      <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
        Revenue Recovery Insights
      </h1>
      <p class="text-lg text-gray-600 max-w-3xl mx-auto">
        Expert insights, industry updates, and strategies to maximize your surgical practice revenue recovery.
      </p>
    </div>

    <!-- Blog Posts Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php
      $blog_posts = new WP_Query(array(
        'post_type' => 'post',
        'posts_per_page' => 9,
        'post_status' => 'publish'
      ));

      if ($blog_posts->have_posts()) :
        while ($blog_posts->have_posts()) : $blog_posts->the_post(); ?>
          
          <!-- Blog Post Card -->
          <a href="<?php the_permalink(); ?>" class="group block">
            <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 group-hover:transform group-hover:-translate-y-1">
              <?php if (has_post_thumbnail()) : ?>
                <div class="aspect-w-16 aspect-h-9">
                  <?php the_post_thumbnail('large', array('class' => 'w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300')); ?>
                </div>
              <?php else : ?>
                <div class="w-full h-48 bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center">
                  <svg class="w-16 h-16 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                  </svg>
                </div>
              <?php endif; ?>
              
              <div class="p-6">
                <!-- Post Meta -->
                <div class="flex items-center text-sm text-gray-500 mb-3">
                  <time datetime="<?php echo get_the_date('c'); ?>">
                    <?php echo get_the_date('F j, Y'); ?>
                  </time>
                  <span class="mx-2">•</span>
                  <span><?php echo get_the_author(); ?></span>
                </div>
                
                <!-- Post Title -->
                <h2 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors">
                  <?php the_title(); ?>
                </h2>
                
                <!-- Post Excerpt -->
                <p class="text-gray-600 mb-4 line-clamp-3">
                  <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                </p>
                
                <!-- Read More Link -->
                <div class="inline-flex items-center text-blue-600 group-hover:text-blue-800 font-medium transition-colors">
                  Read More
                  <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                  </svg>
                </div>
              </div>
            </article>
          </a>

        <?php endwhile;
      else : ?>
        
        <!-- No Posts Found -->
        <div class="col-span-full text-center py-16">
          <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
          <h3 class="text-2xl font-semibold text-gray-900 mb-4">No Posts Yet</h3>
          <p class="text-gray-600 max-w-md mx-auto">
            We're working on creating valuable content for you. Check back soon for expert insights on revenue recovery.
          </p>
        </div>

      <?php endif;
      wp_reset_postdata(); ?>
    </div>

    <!-- Pagination -->
    <?php if ($blog_posts->max_num_pages > 1) : ?>
      <div class="mt-16 flex justify-center">
        <div class="flex space-x-2">
          <?php
          echo paginate_links(array(
            'total' => $blog_posts->max_num_pages,
            'prev_text' => '← Previous',
            'next_text' => 'Next →',
            'type' => 'array'
          ));
          ?>
        </div>
      </div>
    <?php endif; ?>

    

  </div>
</section>

<section class="py-16 bg-gray-100">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="text-3xl font-bold text-gray-900 mb-6">
      Ready to Maximize Your Revenue Recovery?
    </h2>
    <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
      Don't let unpaid claims reduce your practice revenue. Get expert help recovering what you've earned.
    </p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="<?php echo home_url('/application'); ?>" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition-colors">
        Start Application
      </a>
      <a href="tel:<?php echo COMPANY_PHONE_LINK; ?>" class="inline-block bg-transparent border-2 border-blue-600 hover:bg-blue-600 hover:text-white text-blue-600 font-bold py-3 px-6 rounded-lg transition-colors">
        Call <?php echo COMPANY_PHONE; ?>
      </a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
