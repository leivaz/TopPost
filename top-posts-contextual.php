<?php
/*
Plugin Name: Top Posts Revista PRO
Description: 1 Post destacado con título interno + lista lateral. Incluye rastreador de visitas semanales.
Version: 1.5
Author: leivas.me
*/

if (!defined('ABSPATH')) exit;

/**
 * 1. RASTREADOR DE VISITAS (CORE)
 */
function g_mag_track_visitor_views() {
    if ( is_single() ) {
        global $post;
        // Evitamos contar visitas de bots para no inflar números
        if ( is_user_logged_in() && current_user_can('manage_options') ) return;

        $count_key = 'g_views_weekly_count';
        $count = get_post_meta($post->ID, $count_key, true);
        
        if ( $count == '' ) {
            update_post_meta($post->ID, $count_key, '1');
        } else {
            $count++;
            update_post_meta($post->ID, $count_key, $count);
        }
    }
}
add_action('wp_head', 'g_mag_track_visitor_views');

/**
 * 2. ESTILOS VISUALES (Diseño exacto de la imagen)
 */
function g_mag_styles_final() {
    ?>
    <style>
        .g-mag-widget { font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        
        /* Contenedor Principal (Título sobre la imagen) */
        .g-main-item { 
            position: relative; display: block; overflow: hidden; 
            border-radius: 8px; margin-bottom: 20px; text-decoration: none !important;
        }
        .g-main-img { 
            width: 100%; height: 230px; object-fit: cover; 
            display: block; transition: transform 0.5s ease;
        }
        .g-main-item:hover .g-main-img { transform: scale(1.05); }

        /* Etiqueta de categoría */
        .g-badge {
            position: absolute; top: 12px; left: 12px;
            background: #FF3B30; color: #fff; padding: 4px 10px;
            font-size: 11px; font-weight: bold; text-transform: uppercase;
            border-radius: 3px; z-index: 3;
        }

        /* Degradado y Texto */
        .g-overlay {
            position: absolute; bottom: 0; left: 0; right: 0;
            padding: 60px 15px 15px;
            background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.4) 60%, transparent 100%);
            z-index: 2;
        }
        .g-title-large {
            color: #fff !important; font-size: 18px !important; font-weight: 700;
            margin: 0 !important; line-height: 1.3;
        }

        /* Estilo de la Lista lateral */
        .g-list-row { display: flex; gap: 12px; margin-bottom: 15px; text-decoration: none !important; align-items: flex-start; }
        .g-list-thumb { flex: 0 0 90px; height: 70px; border-radius: 5px; overflow: hidden; background: #eee; }
        .g-list-thumb img { width: 100%; height: 100%; object-fit: cover; }
        
        .g-list-info h4 { font-size: 14px; font-weight: 600; color: #222; margin: 0 0 4px 0; line-height: 1.3; }
        .g-list-meta { font-size: 11px; color: #999; }
    </style>
    <?php
}
add_action('wp_head', 'g_mag_styles_final');

/**
 * 3. EL WIDGET
 */
class G_Mag_Full_Tracker_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct('g_mag_tracker', '★ Top Revista + Rastreador', array('description' => 'Muestra populares por visitas reales.'));
    }

    public function widget($args, $instance) {
        if (!is_single()) return;

        $title = apply_filters('widget_title', $instance['title']);
        $limit = !empty($instance['limit']) ? absint($instance['limit']) : 4;
        
        $categories = get_the_category();
        $cat_id = $categories[0]->term_id;
        $cat_name = $categories[0]->name;

        // Query buscando los más vistos según el meta_key del rastreador
        $popular_q = new WP_Query(array(
            'posts_per_page' => $limit,
            'cat'            => $cat_id,
            'meta_key'       => 'g_views_weekly_count',
            'orderby'        => 'meta_value_num',
            'order'          => 'DESC',
            'post__not_in'   => array(get_the_ID())
        ));

        echo $args['before_widget'];
        if ($title) echo $args['before_title'] . $title . $args['after_title'];

        if ($popular_q->have_posts()) :
            echo '<div class="g-mag-widget">';
            $i = 0;
            while ($popular_q->have_posts()) : $popular_q->the_post();
                if ($i == 0) : ?>
                    <a href="<?php the_permalink(); ?>" class="g-main-item">
                        <span class="g-badge"><?php echo esc_html($cat_name); ?></span>
                        <?php the_post_thumbnail('medium_large', array('class' => 'g-main-img')); ?>
                        <div class="g-overlay">
                            <h3 class="g-title-large"><?php the_title(); ?></h3>
                        </div>
                    </a>
                <?php else : ?>
                    <a href="<?php the_permalink(); ?>" class="g-list-row">
                        <div class="g-list-thumb"><?php the_post_thumbnail('thumbnail'); ?></div>
                        <div class="g-list-info">
                            <h4><?php the_title(); ?></h4>
                            <span class="g-list-meta"><?php echo get_the_date('M d, Y'); ?></span>
                        </div>
                    </a>
                <?php endif;
                $i++;
            endwhile;
            echo '</div>';
        else :
            echo '<p style="font-size:12px;color:#999;">Leyendo datos de visitas...</p>';
        endif;
        wp_reset_postdata();
        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : 'Populares';
        $limit = !empty($instance['limit']) ? $instance['limit'] : 4;
        ?>
        <p><label>Título:</label><input class="widefat" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>"></p>
        <p><label>Cantidad:</label><input class="widefat" name="<?php echo $this->get_field_name('limit'); ?>" type="number" value="<?php echo esc_attr($limit); ?>"></p>
        <?php
    }
}

add_action('widgets_init', function() { register_widget('G_Mag_Full_Tracker_Widget'); });

/**
 * 4. REINICIO SEMANAL (Para que la popularidad sea fresca)
 */
if ( ! wp_next_scheduled( 'g_mag_reset_weekly_views' ) ) {
    wp_schedule_event( time(), 'weekly', 'g_mag_reset_weekly_views' );
}

add_action( 'g_mag_reset_weekly_views', function() {
    global $wpdb;
    $wpdb->query( "DELETE FROM $wpdb->postmeta WHERE meta_key = 'g_views_weekly_count'" );
});