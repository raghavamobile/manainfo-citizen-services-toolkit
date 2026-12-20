<?php
/**
 * Plugin Name: MANAINFO Citizen Services Toolkit
 * Plugin URI: https://manainfo.com/
 * Description: Publish bilingual citizen-service information using a service content type and the [manainfo_services] shortcode.
 * Version: 0.5.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: MANAINFO
 * License: GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: manainfo-citizen-services-toolkit
 *
 * Copyright (C) 2026 MANAINFO contributors
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Core plugin class.
 */
final class MANAINFO_Citizen_Services_Toolkit {
	const VERSION   = '0.5.0';
	const POST_TYPE = 'mana_service';
	const TAXONOMY  = 'mana_service_category';
	const NONCE_KEY = 'manainfo_service_meta_nonce';

	/**
	 * Register hooks.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_service_post_type' ) );
		add_action( 'add_meta_boxes', array( $this, 'add_service_meta_box' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( $this, 'save_service_meta' ) );
		add_shortcode( 'manainfo_services', array( $this, 'render_services_shortcode' ) );
	}

	/**
	 * Register the dashboard-managed service content type.
	 */
	public function register_service_post_type() {
		$labels = array(
			'name'               => __( 'Citizen Services', 'manainfo-citizen-services-toolkit' ),
			'singular_name'      => __( 'Citizen Service', 'manainfo-citizen-services-toolkit' ),
			'add_new'            => __( 'Add New', 'manainfo-citizen-services-toolkit' ),
			'add_new_item'       => __( 'Add New Service', 'manainfo-citizen-services-toolkit' ),
			'edit_item'          => __( 'Edit Service', 'manainfo-citizen-services-toolkit' ),
			'new_item'           => __( 'New Service', 'manainfo-citizen-services-toolkit' ),
			'view_item'          => __( 'View Service', 'manainfo-citizen-services-toolkit' ),
			'search_items'       => __( 'Search Services', 'manainfo-citizen-services-toolkit' ),
			'not_found'          => __( 'No services found.', 'manainfo-citizen-services-toolkit' ),
			'not_found_in_trash' => __( 'No services found in Trash.', 'manainfo-citizen-services-toolkit' ),
			'menu_name'          => __( 'Citizen Services', 'manainfo-citizen-services-toolkit' ),
		);

		register_post_type(
			self::POST_TYPE,
			array(
				'labels'              => $labels,
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_rest'        => true,
				'menu_icon'           => 'dashicons-list-view',
				'supports'            => array( 'title', 'editor', 'excerpt', 'custom-fields' ),
				'capability_type'     => 'post',
				'map_meta_cap'        => true,
			)
		);

		$category_labels = array(
			'name'              => __( 'Service Categories', 'manainfo-citizen-services-toolkit' ),
			'singular_name'     => __( 'Service Category', 'manainfo-citizen-services-toolkit' ),
			'search_items'      => __( 'Search Service Categories', 'manainfo-citizen-services-toolkit' ),
			'all_items'         => __( 'All Service Categories', 'manainfo-citizen-services-toolkit' ),
			'parent_item'       => __( 'Parent Service Category', 'manainfo-citizen-services-toolkit' ),
			'parent_item_colon' => __( 'Parent Service Category:', 'manainfo-citizen-services-toolkit' ),
			'edit_item'         => __( 'Edit Service Category', 'manainfo-citizen-services-toolkit' ),
			'update_item'       => __( 'Update Service Category', 'manainfo-citizen-services-toolkit' ),
			'add_new_item'      => __( 'Add New Service Category', 'manainfo-citizen-services-toolkit' ),
			'new_item_name'     => __( 'New Service Category Name', 'manainfo-citizen-services-toolkit' ),
			'menu_name'         => __( 'Categories', 'manainfo-citizen-services-toolkit' ),
		);

		register_taxonomy(
			self::TAXONOMY,
			array( self::POST_TYPE ),
			array(
				'labels'            => $category_labels,
				'hierarchical'      => true,
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rest_base'         => 'mana_service_category',
				'query_var'         => false,
				'rewrite'           => false,
			)
		);

		// Expose only service information to authenticated WordPress editors via REST.
		// Published entries remain intended for public display through the shortcode.
		$meta_fields = array(
			'_mana_title_te'       => 'sanitize_text_field',
			'_mana_title_en'       => 'sanitize_text_field',
			'_mana_description_te' => 'sanitize_textarea_field',
			'_mana_description_en' => 'sanitize_textarea_field',
			'_mana_eligibility'    => 'sanitize_textarea_field',
			'_mana_documents'      => 'sanitize_textarea_field',
			'_mana_fee'            => 'sanitize_text_field',
			'_mana_official_url'   => array( __CLASS__, 'sanitize_official_url' ),
			'_mana_reviewed_on'    => array( __CLASS__, 'sanitize_reviewed_date' ),
		);

		foreach ( $meta_fields as $meta_key => $sanitize_callback ) {
			register_post_meta(
				self::POST_TYPE,
				$meta_key,
				array(
					'type'              => 'string',
					'single'            => true,
					'show_in_rest'      => true,
					'sanitize_callback' => $sanitize_callback,
					'auth_callback'     => function ( $allowed, $meta_key, $object_id, $user_id, $cap, $caps ) {
						return current_user_can( 'edit_post', $object_id );
					},
				)
			);
		}
	}

	/**
	 * Sanitize a government-service official URL.
	 *
	 * Only HTTP and HTTPS links are accepted.
	 *
	 * @param mixed $value Submitted URL.
	 * @return string
	 */
	public static function sanitize_official_url( $value ) {
		if ( ! is_string( $value ) ) {
			return '';
		}

		return esc_url_raw( trim( $value ), array( 'http', 'https' ) );
	}

	/**
	 * Validate the service review date and normalize it to YYYY-MM-DD.
	 *
	 * @param mixed $value Submitted date.
	 * @return string
	 */
	public static function sanitize_reviewed_date( $value ) {
		if ( ! is_string( $value ) ) {
			return '';
		}

		$value = sanitize_text_field( $value );
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ) {
			return '';
		}

		$date   = DateTime::createFromFormat( '!Y-m-d', $value );
		$errors = DateTime::getLastErrors();

		if ( ! $date || ( is_array( $errors ) && ( $errors['warning_count'] > 0 || $errors['error_count'] > 0 ) ) || $date->format( 'Y-m-d' ) !== $value ) {
			return '';
		}

		return $value;
	}

	/**
	 * Add the service details editor panel.
	 */
	public function add_service_meta_box() {
		add_meta_box(
			'manainfo-service-details',
			__( 'Service Details / సేవా వివరాలు', 'manainfo-citizen-services-toolkit' ),
			array( $this, 'render_service_meta_box' ),
			self::POST_TYPE,
			'normal',
			'default'
		);
	}

	/**
	 * Render metadata fields in the dashboard.
	 *
	 * @param WP_Post $post Current post.
	 */
	public function render_service_meta_box( $post ) {
		wp_nonce_field( 'manainfo_save_service_meta', self::NONCE_KEY );

		$fields = array(
			'_mana_title_te' => array(
				'label' => __( 'Service title in Telugu / సేవ పేరు (తెలుగు)', 'manainfo-citizen-services-toolkit' ),
				'type'  => 'text',
			),
			'_mana_title_en' => array(
				'label' => __( 'Service title in English', 'manainfo-citizen-services-toolkit' ),
				'type'  => 'text',
			),
			'_mana_description_te' => array(
				'label' => __( 'Description in Telugu / వివరణ (తెలుగు)', 'manainfo-citizen-services-toolkit' ),
				'type'  => 'textarea',
			),
			'_mana_description_en' => array(
				'label' => __( 'Description in English', 'manainfo-citizen-services-toolkit' ),
				'type'  => 'textarea',
			),
			'_mana_eligibility' => array(
				'label' => __( 'Eligibility / అర్హత', 'manainfo-citizen-services-toolkit' ),
				'type'  => 'textarea',
			),
			'_mana_documents'   => array(
				'label' => __( 'Required documents (one per line) / అవసరమైన పత్రాలు (ఒక్కో లైన్‌లో ఒకటి)', 'manainfo-citizen-services-toolkit' ),
				'type'  => 'textarea',
			),
			'_mana_fee'         => array(
				'label' => __( 'Fee information / ఫీజు వివరాలు', 'manainfo-citizen-services-toolkit' ),
				'type'  => 'text',
			),
			'_mana_official_url' => array(
				'label' => __( 'Official application URL / అధికారిక దరఖాస్తు లింక్', 'manainfo-citizen-services-toolkit' ),
				'type'  => 'url',
			),
			'_mana_reviewed_on' => array(
				'label' => __( 'Last verified date / చివరిగా ధృవీకరించిన తేదీ', 'manainfo-citizen-services-toolkit' ),
				'type'  => 'date',
			),
		);

		echo '<table class="form-table" role="presentation"><tbody>';
		foreach ( $fields as $key => $field ) {
			$value = get_post_meta( $post->ID, $key, true );
			echo '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';
			if ( 'textarea' === $field['type'] ) {
				echo '<textarea class="large-text" rows="4" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea>';
			} else {
				echo '<input class="regular-text" type="' . esc_attr( $field['type'] ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
			}
			echo '</td></tr>';
		}
		echo '</tbody></table>';
		echo '<p class="description">' . esc_html__( 'Enter Telugu and English titles and descriptions separately. If a language field is empty, the directory falls back to the legacy shared title or content.', 'manainfo-citizen-services-toolkit' ) . '</p>';
	}

	/**
	 * Save service metadata securely.
	 *
	 * @param int $post_id Current post ID.
	 */
	public function save_service_meta( $post_id ) {
		if ( ! isset( $_POST[ self::NONCE_KEY ] ) || ! is_string( $_POST[ self::NONCE_KEY ] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST[ self::NONCE_KEY ] ) );
		if ( ! wp_verify_nonce( $nonce, 'manainfo_save_service_meta' ) ) {
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$text_fields = array(
			'_mana_description_te',
			'_mana_description_en',
			'_mana_eligibility',
			'_mana_documents',
		);

		foreach ( $text_fields as $key ) {
			$value = ( isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) )
				? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) )
				: '';
			if ( '' === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $value );
			}
		}

		$single_line_fields = array(
			'_mana_title_te',
			'_mana_title_en',
			'_mana_fee',
			'_mana_reviewed_on',
		);
		foreach ( $single_line_fields as $key ) {
			$value = ( isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) )
				? sanitize_text_field( wp_unslash( $_POST[ $key ] ) )
				: '';

			if ( '_mana_reviewed_on' === $key ) {
				$value = self::sanitize_reviewed_date( $value );
			}
			if ( '' === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $value );
			}
		}

		$url = ( isset( $_POST['_mana_official_url'] ) && is_string( $_POST['_mana_official_url'] ) )
			? self::sanitize_official_url( wp_unslash( $_POST['_mana_official_url'] ) )
			: '';
		if ( '' === $url ) {
			delete_post_meta( $post_id, '_mana_official_url' );
		} else {
			update_post_meta( $post_id, '_mana_official_url', $url );
		}
	}

	/**
	 * Extend WordPress search to match both Telugu and English service metadata.
	 *
	 * @param string   $search_sql Existing search SQL.
	 * @param WP_Query $query      Current query.
	 * @return string
	 */
	public function filter_search_all_languages( $search_sql, $query ) {
		$term = $query->get( 'mana_search_all_languages' );
		if ( ! is_string( $term ) || '' === $term ) {
			return $search_sql;
		}

		global $wpdb;
		$like = '%' . $wpdb->esc_like( $term ) . '%';

		return $wpdb->prepare(
			" AND (
				{$wpdb->posts}.post_title LIKE %s
				OR {$wpdb->posts}.post_content LIKE %s
				OR EXISTS ( SELECT 1 FROM {$wpdb->postmeta} AS mana_title_te WHERE mana_title_te.post_id = {$wpdb->posts}.ID AND mana_title_te.meta_key = %s AND mana_title_te.meta_value LIKE %s )
				OR EXISTS ( SELECT 1 FROM {$wpdb->postmeta} AS mana_title_en WHERE mana_title_en.post_id = {$wpdb->posts}.ID AND mana_title_en.meta_key = %s AND mana_title_en.meta_value LIKE %s )
				OR EXISTS ( SELECT 1 FROM {$wpdb->postmeta} AS mana_description_te WHERE mana_description_te.post_id = {$wpdb->posts}.ID AND mana_description_te.meta_key = %s AND mana_description_te.meta_value LIKE %s )
				OR EXISTS ( SELECT 1 FROM {$wpdb->postmeta} AS mana_description_en WHERE mana_description_en.post_id = {$wpdb->posts}.ID AND mana_description_en.meta_key = %s AND mana_description_en.meta_value LIKE %s )
			)",
			$like,
			$like,
			'_mana_title_te',
			$like,
			'_mana_title_en',
			$like,
			'_mana_description_te',
			$like,
			'_mana_description_en',
			$like
		);
	}

	/**
	 * Return bilingual labels for the requested display language.
	 *
	 * @param string $english English label.
	 * @param string $telugu Telugu label.
	 * @param string $language Display language.
	 * @return string
	 */
	private function get_label( $english, $telugu, $language ) {
		if ( 'te' === $language ) {
			return $telugu;
		}
		if ( 'en' === $language ) {
			return $english;
		}
		return $telugu . ' / ' . $english;
	}

	/**
	 * Display the published service directory.
	 *
	 * Usage: [manainfo_services per_page="12" language="both"]
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function render_services_shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'per_page'    => 12,
				'language'    => 'both',
				'show_search' => 'yes',
			),
			$atts,
			'manainfo_services'
		);

		$language = sanitize_key( $atts['language'] );
		if ( ! in_array( $language, array( 'te', 'en', 'both' ), true ) ) {
			$language = 'both';
		}

		$per_page = absint( $atts['per_page'] );
		$per_page = max( 1, min( 50, $per_page ) );

		$search = ( isset( $_GET['mana_service_search'] ) && is_string( $_GET['mana_service_search'] ) )
			? sanitize_text_field( wp_unslash( $_GET['mana_service_search'] ) )
			: '';
		$search = function_exists( 'mb_substr' ) ? mb_substr( $search, 0, 100 ) : substr( $search, 0, 100 );

		$current_page = ( isset( $_GET['mana_service_page'] ) && is_scalar( $_GET['mana_service_page'] ) )
			? max( 1, absint( $_GET['mana_service_page'] ) )
			: 1;

		$show_search = is_scalar( $atts['show_search'] )
			&& ! in_array( strtolower( trim( (string) $atts['show_search'] ) ), array( '0', 'false', 'no', 'off' ), true );

		$category_slug = ( isset( $_GET['mana_service_category'] ) && is_string( $_GET['mana_service_category'] ) )
			? sanitize_title( wp_unslash( $_GET['mana_service_category'] ) )
			: '';
		$selected_category = '';
		$category_term     = ( '' !== $category_slug ) ? get_term_by( 'slug', $category_slug, self::TAXONOMY ) : false;

		$query_args = array(
			'post_type'           => self::POST_TYPE,
			'post_status'         => 'publish',
			'posts_per_page'      => $per_page,
			'paged'               => $current_page,
			'orderby'             => 'title',
			'order'               => 'ASC',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => false,
		);

		if ( '' !== $search ) {
			$query_args['s']                         = $search;
			$query_args['mana_search_all_languages'] = $search;
			add_filter( 'posts_search', array( $this, 'filter_search_all_languages' ), 10, 2 );
		}

		if ( $category_term && ! is_wp_error( $category_term ) ) {
			$selected_category      = $category_term->slug;
			$query_args['tax_query'] = array(
				array(
					'taxonomy' => self::TAXONOMY,
					'field'    => 'term_id',
					'terms'    => array( (int) $category_term->term_id ),
				),
			);
		}

		$services = new WP_Query( $query_args );

		// Keep out-of-range page numbers from producing a misleading empty directory.
		if ( $services->max_num_pages > 0 && $current_page > $services->max_num_pages ) {
			$current_page       = $services->max_num_pages;
			$query_args['paged'] = $current_page;
			$services            = new WP_Query( $query_args );
		}

		if ( '' !== $search ) {
			remove_filter( 'posts_search', array( $this, 'filter_search_all_languages' ), 10 );
		}

		ob_start();
		$this->enqueue_frontend_styles();
		$search_id     = wp_unique_id( 'mana-service-search-' );
		$category_id   = wp_unique_id( 'mana-service-category-' );
		$category_terms = get_terms(
			array(
				'taxonomy'   => self::TAXONOMY,
				'hide_empty' => false,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);
		?>
		<section class="manainfo-cst" aria-label="<?php echo esc_attr( $this->get_label( 'Citizen services', 'పౌర సేవలు', $language ) ); ?>">
			<?php if ( $show_search ) : ?>
				<form class="manainfo-cst__search" role="search" method="get" action="<?php echo esc_url( get_permalink() ); ?>">
					<label class="screen-reader-text" for="<?php echo esc_attr( $search_id ); ?>"><?php echo esc_html( $this->get_label( 'Search services', 'వెతకండి / Search services', $language ) ); ?></label>
					<input id="<?php echo esc_attr( $search_id ); ?>" type="search" name="mana_service_search" value="<?php echo esc_attr( $search ); ?>" maxlength="100" placeholder="<?php echo esc_attr( $this->get_label( 'Search services…', 'సేవలను వెతకండి…', $language ) ); ?>">
					<label class="screen-reader-text" for="<?php echo esc_attr( $category_id ); ?>"><?php echo esc_html( $this->get_label( 'Filter by category', 'వర్గం ద్వారా వడపోసి చూడండి', $language ) ); ?></label>
					<select id="<?php echo esc_attr( $category_id ); ?>" name="mana_service_category">
						<option value=""><?php echo esc_html( $this->get_label( 'All categories', 'అన్ని వర్గాలు', $language ) ); ?></option>
						<?php if ( ! is_wp_error( $category_terms ) ) : ?>
							<?php foreach ( $category_terms as $category_item ) : ?>
								<option value="<?php echo esc_attr( $category_item->slug ); ?>" <?php selected( $selected_category, $category_item->slug ); ?>><?php echo esc_html( $category_item->name ); ?></option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
					<button type="submit"><?php echo esc_html( $this->get_label( 'Apply', 'చూపించు', $language ) ); ?></button>
					<?php if ( '' !== $search || '' !== $selected_category ) : ?>
						<a class="manainfo-cst__clear" href="<?php echo esc_url( remove_query_arg( array( 'mana_service_search', 'mana_service_category', 'mana_service_page' ) ) ); ?>"><?php echo esc_html( $this->get_label( 'Clear filters', 'ఫిల్టర్లు తొలగించు', $language ) ); ?></a>
					<?php endif; ?>
				</form>
			<?php endif; ?>

			<?php if ( $services->have_posts() ) : ?>
				<div class="manainfo-cst__grid">
					<?php
					while ( $services->have_posts() ) :
						$services->the_post();
						$post_id    = get_the_ID();
						$eligibility = get_post_meta( $post_id, '_mana_eligibility', true );
						$documents   = get_post_meta( $post_id, '_mana_documents', true );
						$fee          = get_post_meta( $post_id, '_mana_fee', true );
						$official_url = get_post_meta( $post_id, '_mana_official_url', true );
						$reviewed_on       = get_post_meta( $post_id, '_mana_reviewed_on', true );
						$title_te          = get_post_meta( $post_id, '_mana_title_te', true );
						$title_en          = get_post_meta( $post_id, '_mana_title_en', true );
						$description_te    = get_post_meta( $post_id, '_mana_description_te', true );
						$description_en    = get_post_meta( $post_id, '_mana_description_en', true );
						$legacy_title      = get_the_title();
						$legacy_content    = get_the_content();
						$legacy_excerpt    = has_excerpt() ? get_the_excerpt() : '';
						$has_language_titles = ( '' !== $title_te || '' !== $title_en );
						$has_language_descriptions = ( '' !== $description_te || '' !== $description_en );
						?>
						<article class="manainfo-cst__card">
							<?php
							$service_categories = get_the_terms( $post_id, self::TAXONOMY );
							if ( ! is_wp_error( $service_categories ) && ! empty( $service_categories ) ) :
								?>
								<p class="manainfo-cst__categories">
									<?php foreach ( $service_categories as $service_category ) : ?>
										<span class="manainfo-cst__category"><?php echo esc_html( $service_category->name ); ?></span>
									<?php endforeach; ?>
								</p>
							<?php endif; ?>
							<h2 class="manainfo-cst__title">
								<?php if ( 'te' === $language ) : ?>
									<span lang="te"><?php echo esc_html( '' !== $title_te ? $title_te : $legacy_title ); ?></span>
								<?php elseif ( 'en' === $language ) : ?>
									<span lang="en"><?php echo esc_html( '' !== $title_en ? $title_en : $legacy_title ); ?></span>
								<?php elseif ( $has_language_titles ) : ?>
									<?php if ( '' !== $title_te ) : ?><span lang="te"><?php echo esc_html( $title_te ); ?></span><?php endif; ?>
									<?php if ( '' !== $title_en ) : ?><span lang="en"><?php echo esc_html( $title_en ); ?></span><?php endif; ?>
								<?php else : ?>
									<?php echo esc_html( $legacy_title ); ?>
								<?php endif; ?>
							</h2>

							<?php if ( 'te' === $language && '' !== $description_te ) : ?>
								<div class="manainfo-cst__description" lang="te"><?php echo nl2br( esc_html( $description_te ) ); ?></div>
							<?php elseif ( 'en' === $language && '' !== $description_en ) : ?>
								<div class="manainfo-cst__description" lang="en"><?php echo nl2br( esc_html( $description_en ) ); ?></div>
							<?php elseif ( 'both' === $language && $has_language_descriptions ) : ?>
								<?php if ( '' !== $description_te ) : ?>
									<div class="manainfo-cst__description" lang="te"><?php echo nl2br( esc_html( $description_te ) ); ?></div>
								<?php endif; ?>
								<?php if ( '' !== $description_en ) : ?>
									<div class="manainfo-cst__description" lang="en"><?php echo nl2br( esc_html( $description_en ) ); ?></div>
								<?php endif; ?>
							<?php elseif ( '' !== $legacy_content ) : ?>
								<div class="manainfo-cst__description"><?php echo wp_kses_post( apply_filters( 'the_content', $legacy_content ) ); ?></div>
							<?php elseif ( '' !== $legacy_excerpt ) : ?>
								<div class="manainfo-cst__description"><?php echo esc_html( $legacy_excerpt ); ?></div>
							<?php endif; ?>

							<?php if ( '' !== $eligibility ) : ?>
								<div class="manainfo-cst__detail">
									<strong><?php echo esc_html( $this->get_label( 'Eligibility', 'అర్హత', $language ) ); ?></strong>
									<p><?php echo nl2br( esc_html( $eligibility ) ); ?></p>
								</div>
							<?php endif; ?>

							<?php if ( '' !== $documents ) : ?>
								<div class="manainfo-cst__detail">
									<strong><?php echo esc_html( $this->get_label( 'Required documents', 'అవసరమైన పత్రాలు', $language ) ); ?></strong>
									<ul>
										<?php
										$document_items = preg_split( '/\r\n|\r|\n/', $documents );
										foreach ( $document_items as $document_item ) :
											$document_item = trim( $document_item );
											if ( '' === $document_item ) {
												continue;
											}
											?>
											<li><?php echo esc_html( $document_item ); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>

							<?php if ( '' !== $fee ) : ?>
								<div class="manainfo-cst__detail">
									<strong><?php echo esc_html( $this->get_label( 'Fee information', 'ఫీజు వివరాలు', $language ) ); ?></strong>
									<p><?php echo esc_html( $fee ); ?></p>
								</div>
							<?php endif; ?>

							<?php if ( '' !== $reviewed_on ) : ?>
								<p class="manainfo-cst__reviewed"><strong><?php echo esc_html( $this->get_label( 'Last verified', 'చివరిగా ధృవీకరించిన తేదీ', $language ) ); ?>:</strong> <?php echo esc_html( $reviewed_on ); ?></p>
							<?php endif; ?>

							<?php if ( '' !== $official_url ) : ?>
								<p class="manainfo-cst__action">
									<a href="<?php echo esc_url( $official_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $this->get_label( 'Open official website', 'అధికారిక వెబ్‌సైట్ తెరవండి', $language ) ); ?></a>
								</p>
							<?php endif; ?>
						</article>
					<?php endwhile; ?>
				</div>
			<?php else : ?>
				<p class="manainfo-cst__empty"><?php echo esc_html( $this->get_label( 'No services found.', 'సేవలు ఏవీ కనబడలేదు.', $language ) ); ?></p>
			<?php endif; ?>

			<?php if ( $services->max_num_pages > 1 ) : ?>
				<?php
				$pagination_url = get_permalink();
				if ( '' !== $search ) {
					$pagination_url = add_query_arg( 'mana_service_search', $search, $pagination_url );
				}
				if ( '' !== $selected_category ) {
					$pagination_url = add_query_arg( 'mana_service_category', $selected_category, $pagination_url );
				}
				?>
				<nav class="manainfo-cst__pagination" aria-label="<?php echo esc_attr( $this->get_label( 'Service directory pages', 'సేవల డైరెక్టరీ పేజీలు', $language ) ); ?>">
					<?php if ( $current_page > 1 ) : ?>
						<a class="manainfo-cst__page-link" rel="prev" href="<?php echo esc_url( add_query_arg( 'mana_service_page', $current_page - 1, $pagination_url ) ); ?>"><?php echo esc_html( $this->get_label( 'Previous', 'మునుపటి', $language ) ); ?></a>
					<?php endif; ?>
					<span class="manainfo-cst__page-status"><?php echo esc_html( sprintf( $this->get_label( 'Page %1$d of %2$d', 'పేజీ %1$d / %2$d', $language ), $current_page, $services->max_num_pages ) ); ?></span>
					<?php if ( $current_page < $services->max_num_pages ) : ?>
						<a class="manainfo-cst__page-link" rel="next" href="<?php echo esc_url( add_query_arg( 'mana_service_page', $current_page + 1, $pagination_url ) ); ?>"><?php echo esc_html( $this->get_label( 'Next', 'తదుపరి', $language ) ); ?></a>
					<?php endif; ?>
				</nav>
			<?php endif; ?>

			<p class="manainfo-cst__notice"><?php echo esc_html( $this->get_label( 'Information is for general guidance. Confirm current details with the relevant official department.', 'ఈ సమాచారం సాధారణ అవగాహన కోసం మాత్రమే. తాజా వివరాలను సంబంధిత అధికారిక శాఖ వద్ద నిర్ధారించుకోండి.', $language ) ); ?></p>
		</section>
		<?php
		wp_reset_postdata();
		return ob_get_clean();
	}

	/**
	 * Add lightweight responsive styles only when the shortcode is rendered.
	 */
	private function enqueue_frontend_styles() {
		$handle = 'manainfo-cst-inline';
		if ( ! wp_style_is( $handle, 'registered' ) ) {
			wp_register_style( $handle, false, array(), self::VERSION );
		}
		wp_enqueue_style( $handle );

		$css = '
			.manainfo-cst{--mana-border:#d9e1e8;--mana-ink:#1f2937;--mana-muted:#5b6573;color:var(--mana-ink);margin:1.5rem 0}
			.manainfo-cst__search{display:flex;flex-wrap:wrap;gap:.5rem;margin:0 0 1rem}
			.manainfo-cst__search input,.manainfo-cst__search select{flex:1 1 14rem;min-width:0;padding:.7rem;border:1px solid var(--mana-border);border-radius:.4rem;background:#fff;color:inherit}
			.manainfo-cst__categories{display:flex;flex-wrap:wrap;gap:.4rem;margin:0 0 .65rem}
			.manainfo-cst__category{display:inline-block;padding:.2rem .55rem;border-radius:1rem;background:#eef2ff;color:#334155;font-size:.78rem}
			.manainfo-cst__search button,.manainfo-cst__action a{display:inline-block;padding:.65rem 1rem;border:1px solid #1d4ed8;border-radius:.4rem;background:#1d4ed8;color:#fff;text-decoration:none}
			.manainfo-cst__clear{align-self:center}
			.manainfo-cst__grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,17rem),1fr));gap:1rem}
			.manainfo-cst__card{padding:1rem;border:1px solid var(--mana-border);border-radius:.65rem;background:#fff}
			.manainfo-cst__title{margin:0 0 .75rem;font-size:1.2rem}
			.manainfo-cst__title [lang="te"],.manainfo-cst__title [lang="en"]{display:block}
			.manainfo-cst__detail{margin:.8rem 0}
			.manainfo-cst__detail p{margin:.25rem 0;line-height:1.6}
			.manainfo-cst__detail ul{margin:.35rem 0;padding-inline-start:1.25rem}
			.manainfo-cst__reviewed,.manainfo-cst__notice{color:var(--mana-muted);font-size:.9rem}
			.manainfo-cst__notice{margin-top:1rem;padding:.75rem;border-inline-start:3px solid #94a3b8;background:#f8fafc}
			.manainfo-cst__action{margin:.9rem 0 0}
			.manainfo-cst__pagination{display:flex;align-items:center;justify-content:center;gap:.85rem;flex-wrap:wrap;margin:1.25rem 0}
			.manainfo-cst__page-link{display:inline-block;padding:.55rem .85rem;border:1px solid var(--mana-border);border-radius:.4rem;text-decoration:none}
			.manainfo-cst__page-status{color:var(--mana-muted);font-size:.9rem}
			.manainfo-cst__empty{padding:1rem;border:1px dashed var(--mana-border)}
			@media(prefers-reduced-motion:no-preference){.manainfo-cst__action a{transition:background-color .15s ease}}
			.manainfo-cst__action a:hover,.manainfo-cst__action a:focus{background:#1e40af;color:#fff}
		';
		wp_add_inline_style( $handle, $css );
	}
}

new MANAINFO_Citizen_Services_Toolkit();
