<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<!-- Single Post -->
<article class="py-16 lg:py-24 bg-white">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Post Header -->
    <header class="mb-12 text-center">
      <!-- Breadcrumbs -->
      <nav class="mb-8">
        <ol class="flex items-center justify-center space-x-2 text-sm text-gray-500">
          <li><a href="<?php echo home_url(); ?>" class="hover:text-blue-600 transition-colors">Home</a></li>
          <li><span class="mx-2">/</span></li>
          <li><a href="<?php echo home_url('/blog'); ?>" class="hover:text-blue-600 transition-colors">Blog</a></li>
          <li><span class="mx-2">/</span></li>
          <li class="text-gray-900"><?php the_title(); ?></li>
        </ol>
      </nav>
      
      <!-- Post Title -->
      <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">
        <?php the_title(); ?>
      </h1>
      
      <!-- Post Meta -->
      <div class="flex items-center justify-center space-x-6 text-gray-600 mb-8">
        <div class="flex items-center">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
          </svg>
          <time datetime="<?php echo get_the_date('c'); ?>">
            <?php echo get_the_date('F j, Y'); ?>
          </time>
        </div>
        <div class="flex items-center">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
          </svg>
          <span>By <?php the_author(); ?></span>
        </div>
        <?php if (get_the_category()) : ?>
          <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
            </svg>
            <span><?php the_category(', '); ?></span>
          </div>
        <?php endif; ?>
      </div>
      
      <!-- Featured Image -->
      <?php if (has_post_thumbnail()) : ?>
        <div class="mb-12">
          <?php the_post_thumbnail('large', array('class' => 'w-full h-64 md:h-96 object-cover rounded-lg shadow-lg')); ?>
        </div>
      <?php endif; ?>
    </header>

    <!-- Post Content -->
    <div class="prose prose-lg prose-blue max-w-none">
      <?php the_content(); ?>
    </div>

    <!-- Post Tags -->
    <?php if (get_the_tags()) : ?>
      <div class="mt-12 pt-8 border-t border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags</h3>
        <div class="flex flex-wrap gap-2">
          <?php foreach (get_the_tags() as $tag) : ?>
            <span class="inline-block bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full">
              <?php echo $tag->name; ?>
            </span>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Author Bio -->
    <div class="mt-12 pt-8 border-t border-gray-200">
      <div class="flex items-start space-x-4">
        <div class="flex-shrink-0">
          <?php echo get_avatar(get_the_author_meta('ID'), 64, '', '', array('class' => 'w-16 h-16 rounded-full')); ?>
        </div>
        <div class="flex-1">
          <h3 class="text-lg font-semibold text-gray-900 mb-2">
            About <?php the_author(); ?>
          </h3>
          <p class="text-gray-600">
            <?php echo get_the_author_meta('description') ?: 'Expert in surgical revenue recovery and healthcare billing optimization.'; ?>
          </p>
        </div>
      </div>
    </div>

    <!-- Navigation -->
    <nav class="mt-12 pt-8 border-t border-gray-200">
      <div class="flex justify-between items-center">
        <?php
        $prev_post = get_previous_post();
        $next_post = get_next_post();
        ?>
        
        <div class="flex-1">
          <?php if ($prev_post) : ?>
            <a href="<?php echo get_permalink($prev_post); ?>" class="group flex items-center text-blue-600 hover:text-blue-800 transition-colors">
              <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
              </svg>
              <div>
                <div class="text-sm text-gray-500">Previous Post</div>
                <div class="font-medium"><?php echo wp_trim_words($prev_post->post_title, 8); ?></div>
              </div>
            </a>
          <?php endif; ?>
        </div>

        <div class="flex-1 text-right">
          <?php if ($next_post) : ?>
            <a href="<?php echo get_permalink($next_post); ?>" class="group flex items-center justify-end text-blue-600 hover:text-blue-800 transition-colors">
              <div class="text-right">
                <div class="text-sm text-gray-500">Next Post</div>
                <div class="font-medium"><?php echo wp_trim_words($next_post->post_title, 8); ?></div>
              </div>
              <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </a>
          <?php endif; ?>
        </div>
      </div>
    </nav>
  </div>
</article>

<!-- Related Posts / CTA Section -->
<section class="py-16 bg-gray-50">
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

<?php endwhile; endif; ?>

<?php get_footer(); ?>