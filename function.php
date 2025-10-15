/**
 * Optimized Post Grid Section with Popular Posts[post_grid category_ids="1,2,3" posts_count="6"]
 * 
 ** Shortcode Usage for Post Grid: [category_grid category-id="51,45,44,42,41,40,43" color="#001854" posts-per-category="5"]
 */

// Register Post Grid Shortcode
function post_grid_shortcode($atts) {
    // Default attributes
    $atts = shortcode_atts(array(
        'category_ids' => '', // Default empty (user must specify categories)
        'posts_count' => 6, // Default to 6 posts
        'color' => '#001854', // Default color for category labels
        'posts_per_category' => 5, // Default posts per category
        'font_family' => 'inherit',
    ), $atts);
    
    // Start output buffering
    ob_start();
    ?>
    <style>
        .popular-posts-heading {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2rem;
            font-weight: 600;
            font-family: <?php echo esc_attr($atts['font_family']); ?>;
        }
        .random-posts-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto 60px;
            padding: 0 20px;
            font-family: <?php echo esc_attr($atts['font_family']); ?>;
        }
        @media (max-width: 992px) {
            .random-posts-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 576px) {
            .random-posts-grid {
                grid-template-columns: 1fr;
            }
        }
        .random-post-card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            background: #fff;
        }
        .random-post-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        .random-post-thumb {
            height: 200px;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .random-post-category {
            position: absolute;
            top: 15px;
            left: 15px;
            background: <?php echo esc_attr($atts['color']); ?>;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .random-post-content {
            padding: 20px;
        }
        .random-post-title {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 1.2rem;
        }
        .random-post-title a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .random-post-title a:hover {
            color: <?php echo esc_attr($atts['color']); ?>;
        }
        .random-post-excerpt {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        .random-post-meta {
            display: flex;
            justify-content: space-between;
            color: #999;
            font-size: 0.8rem;
        }
    </style>

    <!-- Popular Posts Section -->
    <h2 class="popular-posts-heading">Popular Posts</h2>
    <div class="random-posts-grid">
        <?php
        // Get posts based on the specified category IDs
        if (!empty($atts['category_ids'])) {
            $category_ids = explode(',', $atts['category_ids']);
        } else {
            $category_ids = array(); // Default to no categories
        }

        // Query posts for specified categories
        $args = array(
            'post_type' => 'post',
            'posts_per_page' => intval($atts['posts_count']),
            'category__in' => $category_ids,
            'orderby' => 'rand', // Random posts
            'post_status' => 'publish',
        );
        
        $random_query = new WP_Query($args);
        
        if ($random_query->have_posts()) {
            while ($random_query->have_posts()) {
                $random_query->the_post();
                
                // Get primary category
                $post_categories = get_the_category();
                $category_name = !empty($post_categories) ? $post_categories[0]->name : 'Uncategorized';
                
                // Get thumbnail or placeholder
                if (has_post_thumbnail()) {
                    $thumb_url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                } else {
                    $thumb_url = post_grid_get_placeholder_image();
                }
                
                // Get excerpt
                $excerpt = get_the_excerpt();
                $excerpt = substr($excerpt, 0, 100);
                $excerpt = substr($excerpt, 0, strrpos($excerpt, ' ')) . '...';
                
                // Get author
                $author_name = get_the_author();
                ?>
                
                <div class="random-post-card">
                    <div class="random-post-thumb" style="background-image: url('<?php echo esc_url($thumb_url); ?>')">
                        <span class="random-post-category"><?php echo esc_html($category_name); ?></span>
                    </div>
                    <div class="random-post-content">
                        <h3 class="random-post-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <div class="random-post-excerpt"><?php echo $excerpt; ?></div>
                        <div class="random-post-meta">
                            <span><?php echo get_the_date('M j, Y'); ?></span>
                            <span>By <?php echo esc_html($author_name); ?></span>
                        </div>
                    </div>
                </div>
                
                <?php
            }
        }
        wp_reset_postdata();
        ?>
    </div>
    <?php
    
    // Return output buffer
    return ob_get_clean();
}
add_shortcode('post_grid', 'post_grid_shortcode');

/**
 * Get placeholder image
 */
function post_grid_get_placeholder_image() {
    $upload_dir = wp_upload_dir();
    $placeholder_path = $upload_dir['basedir'] . '/post-grid-placeholder.jpg';
    $placeholder_url = $upload_dir['baseurl'] . '/post-grid-placeholder.jpg';
    
    if (!file_exists($placeholder_path)) {
        // Create a placeholder image if it does not exist
        if (function_exists('imagecreatetruecolor')) {
            $image = imagecreatetruecolor(600, 400);
            $bg_color = imagecolorallocate($image, 0, 24, 83);
            $accent_color = imagecolorallocate($image, 74, 144, 226);
            
            // Fill background
            imagefill($image, 0, 0, $bg_color);
            
            // Add some design elements
            for ($i = 0; $i < 20; $i++) {
                $x = mt_rand(0, 600);
                $y = mt_rand(0, 400);
                $size = mt_rand(5, 40);
                imagefilledellipse($image, $x, $y, $size, $size, $accent_color);
            }
            
            // Save the image
            imagejpeg($image, $placeholder_path, 90);
            imagedestroy($image);
        } else {
            return includes_url('images/media/default.png');
        }
    }
    
    return $placeholder_url;
}



/**
 * Enhanced Category Grid Shortcode Function - Completely Standalone Version
 * Displays posts from specified categories in a grid layout with custom colors
 * Usage: [category_grid category-id="1,7,5,8" color="#3498db" posts-per-category="5"]
 */
function category_grid_shortcode($atts) {
    // Extract attributes
    $atts = shortcode_atts(
        array(
            'category-id' => '',
            'posts-per-category' => 5,
            'color' => '#0073aa', // Default color
        ),
        $atts,
        'category_grid'
    );
    
    // Get category IDs and other parameters
    $category_ids = explode(',', str_replace(' ', '', $atts['category-id']));
    $posts_per_category = intval($atts['posts-per-category']);
    $theme_color = sanitize_hex_color($atts['color']) ? $atts['color'] : '#0073aa';
    
    // Calculate darker shade for hover effects (20% darker)
    $darker_color = darken_color($theme_color, 20);
    
    // Generate a unique ID for this instance
    $unique_id = 'category_grid_' . uniqid();
    
    // Start output buffering
    ob_start();
    
    // Add CSS styles with dynamic color
    echo '<style>
        .' . $unique_id . ' {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto 60px;
            padding: 0 20px;
        }
        .' . $unique_id . ' .category-column {
            flex: 1;
            min-width: calc(33.333% - 20px);
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: #fff;
        }
        .' . $unique_id . ' .category-column:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }
        .' . $unique_id . ' .category-header {
            background-color: ' . $theme_color . ';
            padding: 16px 20px;
            position: relative;
        }
        .' . $unique_id . ' .category-header:after {
            content: "";
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 16px;
            height: 16px;
            background-color: ' . $theme_color . ';
            transform: translateX(-50%) rotate(45deg);
            z-index: 1;
        }
        .' . $unique_id . ' .category-title {
            font-size: 22px;
            font-weight: 700;
            margin: 0;
            color: white;
            text-align: center;
            letter-spacing: 0.5px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.2);
        }
        .' . $unique_id . ' .popular-category-heading {
            display: block;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
            color: rgba(255,255,255,0.9);
            text-align: center;
        }
        .' . $unique_id . ' .category-posts-wrapper {
            max-height: 300px;
            overflow-y: auto;
            position: relative;
            padding-right: 5px; /* Space for scrollbar */
        }
        .' . $unique_id . ' .category-posts-wrapper::-webkit-scrollbar {
            width: 6px;
        }
        .' . $unique_id . ' .category-posts-wrapper::-webkit-scrollbar-track {
            background: #f0f0f0;
            border-radius: 3px;
        }
        .' . $unique_id . ' .category-posts-wrapper::-webkit-scrollbar-thumb {
            background-color: ' . $theme_color . ';
            border-radius: 3px;
        }
        .' . $unique_id . ' .scroll-indicator {
            text-align: center;
            padding: 8px 0;
            font-size: 12px;
            color: #888;
            background: linear-gradient(transparent, rgba(255,255,255,0.9) 40%, white);
            position: absolute;
            bottom: 0;
            width: 100%;
            pointer-events: none;
			display: none !important;
        }
        .' . $unique_id . ' .category-posts {
            padding: 10px 0;
            margin: 0;
            list-style: none;
            position: relative;
            z-index: 2;
        }
        .' . $unique_id . ' .category-post-item {
            padding: 12px 20px;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.2s ease;
            position: relative;
        }
        .' . $unique_id . ' .category-post-item:last-child {
            border-bottom: none;
        }
        .' . $unique_id . ' .category-post-item:hover {
            background-color: #f9f9f9;
            padding-left: 25px;
        }
        .' . $unique_id . ' .category-post-item a {
            color: #444;
            text-decoration: none;
            font-size: 15px;
            display: block;
            position: relative;
            padding-left: 22px;
            line-height: 1.4;
            font-weight: 500;
        }
        .' . $unique_id . ' .category-post-item a:before {
            content: "";
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: ' . $theme_color . ';
            transition: all 0.2s ease;
        }
        .' . $unique_id . ' .category-post-item:hover a:before {
            width: 8px;
            height: 8px;
            background-color: ' . $darker_color . ';
        }
        .' . $unique_id . ' .category-post-item a:hover {
            color: ' . $theme_color . ';
        }
        .' . $unique_id . ' .category-post-date {
            display: block;
            font-size: 12px;
            color: #888;
            margin-top: 4px;
            padding-left: 22px;
			line-height: 1rem;
        }
        .' . $unique_id . ' .category-footer {
            padding: 15px 20px;
            text-align: center;
            background-color: #f7f7f7;
            position: relative;
            z-index: 3;
            border-top: 1px solid #eaeaea;
        }
        .' . $unique_id . ' .view-all-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: ' . $theme_color . ';
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            letter-spacing: 0.5px;
			line-height: 1rem;
        }
        .' . $unique_id . ' .view-all-btn:hover {
            background-color: ' . $darker_color . ';
            color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            transform: translateY(-2px);
        }
        .' . $unique_id . ' .view-all-btn:after {
            content: " →";
            transition: transform 0.3s ease;
            display: inline-block;
        }
        .' . $unique_id . ' .view-all-btn:hover:after {
            transform: translateX(3px);
        }
        .' . $unique_id . ' .no-posts-message {
            padding: 20px;
            text-align: center;
            color: #888;
            font-style: italic;
        }
        .' . $unique_id . ' .post-count-badge {
            display: inline-block;
            background-color: rgba(255,255,255,0.2);
            font-size: 12px;
            padding: 2px 8px;
            border-radius: 10px;
            margin-left: 8px;
            vertical-align: middle;
        }
        @media (max-width: 992px) {
            .' . $unique_id . ' .category-column {
                min-width: calc(50% - 15px);
            }
        }
        @media (max-width: 576px) {
            .' . $unique_id . ' .category-column {
                min-width: 100%;
            }
            .' . $unique_id . ' .category-posts-wrapper {
                max-height: 250px;
            }
        }
    </style>';
    echo '<h2 class="popular-category-heading" style="text-align: center;"> Popular Category</h2>';
    echo '<div class="category-grid-container ' . $unique_id . '">';
    
    // Loop through each category
    foreach ($category_ids as $category_id) {
        if (empty($category_id)) continue;
        
        $category_id = trim($category_id);
        $category = get_category($category_id);
        
        // Skip if category doesn't exist
        if (!$category) continue;
        
        // Get random posts from this category
        $args = array(
            'cat' => $category_id,
            'posts_per_page' => 20, // Fetch more posts for scrolling
            'orderby' => 'rand',
            'post_status' => 'publish',
        );
        
        $query = new WP_Query($args);
        $post_count = $query->found_posts;
        
        echo '<div class="category-column">';
        
        // Category header with title
        echo '<div class="category-header">';
        echo '<h3 class="category-title">';
        echo '<span class="popular-category-heading">Popular post from</span>';
        echo esc_html($category->name) . 
             '<span class="post-count-badge">' . $post_count . '</span></h3>';
        echo '</div>';
        
        echo '<div class="category-posts-wrapper" id="posts-wrapper-' . $category_id . '-' . $unique_id . '">';
        echo '<ul class="category-posts">';
        
        // If category has posts
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                echo '<li class="category-post-item">';
                echo '<a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a>';
                echo '<span class="category-post-date">' . get_the_date('M j, Y') . '</span>';
                echo '</li>';
            }
        } else {
            echo '<li class="no-posts-message">No posts found in this category.</li>';
        }
        
        echo '</ul>';
        echo '<div class="scroll-indicator" id="scroll-indicator-' . $category_id . '-' . $unique_id . '">Scroll for more</div>';
        echo '</div>'; // End scrollable wrapper
        
        // Footer with View All button
        echo '<div class="category-footer">';
        echo '<a href="' . esc_url(get_category_link($category_id)) . '" class="view-all-btn">View All</a>';
        echo '</div>';
        
        echo '</div>'; // End column
        
        // Restore original post data
        wp_reset_postdata();
    }
    
    echo '</div>'; // End container
    
    // Add inline JavaScript for scroll indicators
    ?>
    <script>
    (function() {
        // Wait for DOM to be ready
        document.addEventListener('DOMContentLoaded', function() {
            // Find all scroll wrappers in this instance
            var containerSelector = '<?php echo '.' . $unique_id; ?>';
            var container = document.querySelector(containerSelector);
            
            if (!container) return;
            
            var wrappers = container.querySelectorAll('.category-posts-wrapper');
            
            wrappers.forEach(function(wrapper) {
                var indicator = wrapper.querySelector('.scroll-indicator');
                
                // Function to check if content is scrollable
                function checkScroll() {
                    if (wrapper.scrollHeight > wrapper.clientHeight) {
                        indicator.style.display = 'block';
                    } else {
                        indicator.style.display = 'none';
                    }
                }
                
                // Run check on load
                checkScroll();
                
                // Hide indicator when scrolled to bottom
                wrapper.addEventListener('scroll', function() {
                    if (wrapper.scrollHeight - wrapper.scrollTop - wrapper.clientHeight < 10) {
                        indicator.style.opacity = '0';
                    } else {
                        indicator.style.opacity = '1';
                        checkScroll();
                    }
                });
                
                // Re-check on window resize
                window.addEventListener('resize', checkScroll);
            });
        });
    })();
    </script>
    <?php
    
    // Return the output
    return ob_get_clean();
}

/**
 * Helper function to darken a hex color
 */
function darken_color($hex, $percent) {
    // Remove # if present
    $hex = ltrim($hex, '#');
    
    // Convert to RGB
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    
    // Darken
    $r = max(0, min(255, $r - ($r * ($percent / 100))));
    $g = max(0, min(255, $g - ($g * ($percent / 100))));
    $b = max(0, min(255, $b - ($b * ($percent / 100))));
    
    // Convert back to hex
    return '#' . sprintf('%02x%02x%02x', $r, $g, $b);
}

// Register the shortcode
add_shortcode('category_grid', 'category_grid_shortcode');
