<?php


function create_portfolio_type() {
  $labels = array(
  'name' => _x('Projects', 'post type general name'),
  'singular_name' => _x('Project', 'post type singular name'),
  'add_new' => _x('Add New', 'book'),
  'add_new_item' => __('Add New Project'),
  'edit_item' => __('Edit Project'),
  'new_item' => __('New Projects'),
  'all_items' => __('All Projects'),
  'view_item' => __('View Project'),
  'search_items' => __('Search Projects'),
  'not_found' =>  __('No Projects found'),
  'not_found_in_trash' => __('No Projects found in Trash'), 
  'parent_item_colon' => '',
  'menu_name' => __('Projects')

  );
  $args = array(
  'labels' => $labels,
  'public' => true,
  'publicly_queryable' => true,
  'show_ui' => true, 
  'show_in_menu' => true, 
  'query_var' => true,
  'rewrite' => true,
  'capability_type' => 'post',
  'has_archive' => true, 
  'hierarchical' => false,
  'menu_position' => null,
  'supports' => array( 'title', 'editor', 'thumbnail','tags' )
  ); 
  register_post_type('portfolio',$args);
}
add_action( 'init', 'create_portfolio_type' );

// New Taxonomy
add_action( 'init', 'create_tag_taxonomies', 0 );

//create two taxonomies, genres and tags for the post type "tag"
function create_tag_taxonomies() 
{
// Add new taxonomy, NOT hierarchical (like tags)
$labels = array(
  'name' => _x( 'Tags', 'taxonomy general name' ),
  'singular_name' => _x( 'Tag', 'taxonomy singular name' ),
  'search_items' =>  __( 'Search Tags' ),
  'popular_items' => __( 'Popular Tags' ),
  'all_items' => __( 'All Tags' ),
  'parent_item' => null,
  'parent_item_colon' => null,
  'edit_item' => __( 'Edit Tag' ), 
  'update_item' => __( 'Update Tag' ),
  'add_new_item' => __( 'Add New Tag' ),
  'new_item_name' => __( 'New Tag Name' ),
  'separate_items_with_commas' => __( 'Separate tags with commas' ),
  'add_or_remove_items' => __( 'Add or remove tags' ),
  'choose_from_most_used' => __( 'Choose from the most used tags' ),
  'menu_name' => __( 'Tags' ),
); 

register_taxonomy('tag','portfolio',array(
  'hierarchical' => false,
  'labels' => $labels,
  'show_ui' => true,
  'update_count_callback' => '_update_post_term_count',
  'query_var' => true,
  'rewrite' => array( 'slug' => 'tag' ),
));
}


// Custom Fields
add_action( 'cmb2_admin_init', 'portfolio_metabox' );

function portfolio_metabox() {
	$prefix = 'portfolio_';
	
	$cmb_portofolio = new_cmb2_box( array(
		'id'            => $prefix . 'metabox',
		'title'         => esc_html__( 'Portfolio Info', 'cmb2' ),
		'object_types'  => array( 'portfolio' ),
  ) );
  
  $cmb_portofolio->add_field( array(
		'name' => esc_html__( 'Skills', 'cmb2' ),
		'id'   => $prefix . 'skills',
		'type' => 'textarea_small',
  ) );
  
	$cmb_portofolio->add_field( array(
		'name'       => esc_html__( 'Link', 'cmb2' ),
		'id'         => $prefix . 'link',
		'type'       => 'text',
  ) );
  
  }