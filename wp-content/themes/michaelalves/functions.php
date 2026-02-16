<?php
add_theme_support( 'post-thumbnails' ); 

function mic_load_scripts_styles(){
  
  wp_enqueue_script( 'jquery', get_stylesheet_directory_uri() . '/vendor/jquery.2.2.3.min.js', array());
//   wp_enqueue_script( 'bootstrap-select', get_stylesheet_directory_uri() . '/vendor/bootstrap-select/dist/js/bootstrap-select.js', array('jquery'));
  wp_enqueue_script( 'bootstrap-js', get_stylesheet_directory_uri() . '/vendor/bootstrap/bootstrap.min.js', array('jquery'));
  wp_enqueue_script( 'jquery-mobile-custom', get_stylesheet_directory_uri() . '/vendor/Camera-master/scripts/jquery.mobile.customized.min.js', array('jquery'));
  wp_enqueue_script( 'jquery-easing', get_stylesheet_directory_uri() . '/vendor/Camera-master/scripts/jquery.easing.1.3.js', array('jquery'));
  wp_enqueue_script( 'camera-min', get_stylesheet_directory_uri() . '/vendor/Camera-master/scripts/camera.min.js', array('jquery'));
  wp_enqueue_script( 'bootstrap-mega-menu', get_stylesheet_directory_uri() . '/vendor/bootstrap-mega-menu/js/menu.js', array('jquery'));
  wp_enqueue_script( 'wow-js', get_stylesheet_directory_uri() . '/vendor/WOW-master/dist/wow.min.js', array('jquery'));
//   wp_enqueue_script( 'owl-js', get_stylesheet_directory_uri() . '/vendor/owl-carousel/owl.carousel.min.js', array('jquery'));
//   wp_enqueue_script( 'jquery-appear-js', get_stylesheet_directory_uri() . '/vendor/jquery.appear.js', array('jquery'));
//   wp_enqueue_script( 'jquery-countto-js', get_stylesheet_directory_uri() . '/vendor/jquery.countTo.js', array('jquery'));
//   wp_enqueue_script( 'fancybox-js', get_stylesheet_directory_uri() . '/vendor/fancybox/dist/jquery.fancybox.min.js', array('jquery'));
  wp_enqueue_script( 'mixitup', get_stylesheet_directory_uri() . '/vendor/jquery.mixitup.min.js', array('jquery'));

  wp_enqueue_script( 'pixi', 'https://cdnjs.cloudflare.com/ajax/libs/pixi.js/4.5.5/pixi.min.js', array('jquery'));
  wp_enqueue_script( 'TweenMax', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/1.20.3/TweenMax.min.js', array('jquery'));
  wp_enqueue_script( 'PixiPlugin', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/1.20.2/plugins/PixiPlugin.min.js', array('jquery'));

  wp_enqueue_script( 'twitter', 'https://platform.twitter.com/widgets.js', array());
  wp_enqueue_script( 'google', 'https://apis.google.com/js/platform.js', array());

  wp_enqueue_script( 'theme-js', get_stylesheet_directory_uri() . '/js/theme.js', array('jquery'));
  wp_enqueue_script( 'bundle-js', get_stylesheet_directory_uri() . '/js/bundle.js', array('jquery'));
  
  
//   wp_enqueue_style( 'simple-line-icons', 'https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.4.1/css/simple-line-icons.css', array());
  wp_enqueue_style( 'fontello', get_stylesheet_directory_uri() . '/fonts/fontello/css/fontello.css', array());
  wp_enqueue_style( 'css-style', get_stylesheet_directory_uri() . '/css/style.css', array());
  wp_enqueue_style( 'css-main', get_stylesheet_directory_uri() . '/css/main.css', array());

}
add_action( 'wp_enqueue_scripts', 'mic_load_scripts_styles' );



add_filter( 'comment_form_default_fields', 'wpse_62742_comment_placeholders' );

/**
 * Change default fields, add placeholder and change type attributes.
 *
 * @param  array $fields
 * @return array
 */
function wpse_62742_comment_placeholders( $fields )
{
    $fields['author'] = str_replace(
        '<input',
        '<input placeholder="'
        /* Replace 'theme_text_domain' with your theme’s text domain.
         * I use _x() here to make your translators life easier. :)
         * See http://codex.wordpress.org/Function_Reference/_x
         */
            . _x(
                'Name *',
                'comment form placeholder',
                'michaelalves'
                )
            . '"',
        $fields['author']
    );
    $fields['email'] = str_replace(
        '<input id="email" name="email" type="text"',
        /* We use a proper type attribute to make use of the browser’s
         * validation, and to get the matching keyboard on smartphones.
         */
        '<input type="email" placeholder="Email *"  id="email" name="email"',
        $fields['email']
    );

    return $fields;
}

// Add Custom Post Types
include_once "inc/custom-post-portfolio.php";

// HELPERS
include_once "inc/helpers.php";