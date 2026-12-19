<?php
/**
 * Create a site's local content from a seed file. Run with WP-CLI from the
 * theme folder:
 *
 *   tools/wp eval-file tools/seed/apply.php seed/site.json dry-run
 *   tools/wp eval-file tools/seed/apply.php seed/site.json
 *
 * Options are plain words (WP-CLI rejects unknown --flags):
 *   dry-run       report what would change, change nothing
 *   force-fields  overwrite ACF fields that already have a value
 *
 * Format: docs/build/seed-format.md. Order: options, media, terms, pages,
 * posts, fields, menus.
 *
 * Additive and safe to re-run:
 * - creates media, terms, pages, posts and menus that don't exist yet;
 * - on existing pages only fills a missing template or featured image;
 * - sets an ACF field only when it is empty (force-fields overwrites);
 * - adds menu items only to a menu it creates;
 * - never deletes anything.
 *
 * @package SDBX_Theme
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}

require_once __DIR__ . '/lib.php';

/**
 * Run the seed.
 *
 * @param string[] $cli_args Arguments after the file name: a seed file
 *                           path and the words dry-run / force-fields.
 */
function sdbx_seed_run( array $cli_args ) {
	$file  = 'seed/site.json';
	$flags = array();

	foreach ( $cli_args as $arg ) {
		$word = ltrim( (string) $arg, '-' );
		if ( in_array( $word, array( 'dry-run', 'force-fields' ), true ) ) {
			$flags[ $word ] = true;
		} else {
			$file = (string) $arg;
		}
	}

	$path = file_exists( $file ) ? $file : get_template_directory() . '/' . $file;
	if ( ! file_exists( $path ) ) {
		WP_CLI::error( "Seed file not found: $file" );
	}

	$spec = json_decode( (string) file_get_contents( $path ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
	if ( ! is_array( $spec ) ) {
		WP_CLI::error( "Invalid JSON in $path: " . json_last_error_msg() );
	}

	$seed = new SDBX_Seed( $spec, dirname( realpath( $path ) ), ! empty( $flags['dry-run'] ), ! empty( $flags['force-fields'] ) );
	$seed->run();
}

/**
 * Applies one seed file.
 */
class SDBX_Seed {

	/**
	 * Seed spec.
	 *
	 * @var array
	 */
	private $spec;

	/**
	 * Folder of the seed file (media paths are relative to it).
	 *
	 * @var string
	 */
	private $base;

	/**
	 * Report only, change nothing.
	 *
	 * @var bool
	 */
	private $dry;

	/**
	 * Overwrite non-empty ACF fields.
	 *
	 * @var bool
	 */
	private $force;

	/**
	 * Counts of what was created or changed.
	 *
	 * @var int[]
	 */
	private $done = array();

	/**
	 * Media IDs by seed slug.
	 *
	 * @var int[]
	 */
	private $media = array();

	/**
	 * Constructor.
	 *
	 * @param array  $spec  Seed spec.
	 * @param string $base  Seed folder.
	 * @param bool   $dry   Dry run.
	 * @param bool   $force Overwrite fields.
	 */
	public function __construct( array $spec, $base, $dry, $force ) {
		$this->spec  = $spec;
		$this->base  = $base;
		$this->dry   = $dry;
		$this->force = $force;
	}

	/**
	 * Apply every part of the spec in order.
	 */
	public function run() {
		WP_CLI::log( 'Site: ' . home_url() . ( $this->dry ? ' (dry run: nothing will change)' : '' ) );

		$this->options( $this->spec['options'] ?? array() );
		$this->media( $this->spec['media'] ?? array() );
		$this->terms( $this->spec['terms'] ?? array() );
		$this->pages( $this->spec['pages'] ?? array() );
		$this->posts( $this->spec['posts'] ?? array() );
		$this->fields( $this->spec['fields'] ?? array() );
		$this->menus( $this->spec['menus'] ?? array() );

		if ( ! $this->dry ) {
			flush_rewrite_rules();
			update_option( 'sdbx_seed_last_run', gmdate( 'c' ), false );
		}

		$summary = array();
		foreach ( $this->done as $what => $count ) {
			$summary[] = "$count $what";
		}
		WP_CLI::success( $summary ? implode( ', ', $summary ) : 'Nothing to do: everything already exists.' );
	}

	/**
	 * Log a change and count it.
	 *
	 * @param string $what    Counter name.
	 * @param string $message Log line.
	 */
	private function did( $what, $message ) {
		$this->done[ $what ] = ( $this->done[ $what ] ?? 0 ) + 1;
		WP_CLI::log( ( $this->dry ? '  would ' : '  ' ) . $message );
	}

	/**
	 * Replace @references in a value.
	 *
	 * @param mixed $value Value.
	 * @return mixed
	 */
	private function resolve( $value ) {
		return sdbx_seed_resolve( $value, array( $this, 'reference' ) );
	}

	/**
	 * Resolve one reference. Unknown targets resolve to 0 / '' with a warning
	 * (in a dry run they may simply not exist yet).
	 *
	 * @param string $type media, page, post, term or url.
	 * @param string $ref  Reference.
	 * @return int|string
	 */
	public function reference( $type, $ref ) {
		switch ( $type ) {
			case 'media':
				$id = $this->media[ $ref ] ?? $this->find_media( $ref );
				break;
			case 'page':
				$page = get_page_by_path( $ref );
				$id   = $page ? $page->ID : 0;
				break;
			case 'post':
				list( $post_type, $slug ) = array_pad( explode( '/', $ref, 2 ), 2, '' );
				$post                     = get_page_by_path( $slug, OBJECT, $post_type );
				$id                       = $post ? $post->ID : 0;
				break;
			case 'term':
				list( $taxonomy, $slug ) = array_pad( explode( '/', $ref, 2 ), 2, '' );
				$term                    = get_term_by( 'slug', $slug, $taxonomy );
				$id                      = $term ? (int) $term->term_id : 0;
				break;
			case 'url':
				return $this->url( $ref );
			default:
				WP_CLI::warning( "Unknown reference @$type:$ref" );
				return '';
		}

		if ( ! $id && ! $this->dry ) {
			WP_CLI::warning( "Reference @$type:$ref not found." );
		}

		return (int) $id;
	}

	/**
	 * URL for "@url:..." references: home, page:path, post:type/slug,
	 * archive:post_type, term:taxonomy/slug, or an absolute URL.
	 *
	 * @param string $ref Reference.
	 * @return string
	 */
	private function url( $ref ) {
		if ( 'home' === $ref ) {
			return home_url( '/' );
		}

		list( $kind, $target ) = array_pad( explode( ':', $ref, 2 ), 2, '' );

		switch ( $kind ) {
			case 'page':
			case 'post':
				$id = $this->reference( $kind, $target );
				return $id ? (string) get_permalink( $id ) : '';
			case 'archive':
				return (string) get_post_type_archive_link( $target );
			case 'term':
				list( $taxonomy, $slug ) = array_pad( explode( '/', $target, 2 ), 2, '' );
				$link                    = get_term_link( $slug, $taxonomy );
				return is_wp_error( $link ) ? '' : $link;
			default:
				return $ref;
		}
	}

	/**
	 * Find media added by an earlier seed run.
	 *
	 * @param string $slug Seed slug.
	 * @return int
	 */
	private function find_media( $slug ) {
		$ids = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => '_sdbx_seed_media', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- local seeding only.
				'meta_value'     => $slug, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- local seeding only.
			)
		);

		return $ids ? (int) $ids[0] : 0;
	}

	/**
	 * Site options, e.g. blogname, permalink_structure, show_on_front,
	 * page_on_front ("@page:home").
	 *
	 * @param array $options Option name => value.
	 */
	private function options( array $options ) {
		foreach ( $options as $name => $value ) {
			$value = $this->resolve( $value );
			if ( get_option( $name ) == $value ) { // phpcs:ignore Universal.Operators.StrictComparisons.LooseEqual -- options are stored as strings.
				continue;
			}
			if ( ! $this->dry ) {
				update_option( $name, $value );
			}
			$this->did( 'options', "set option $name = " . wp_json_encode( $value ) );
		}
	}

	/**
	 * Media: { slug, file, alt, title?, caption? }. Files are relative to
	 * the seed file.
	 *
	 * @param array $items Media specs.
	 */
	private function media( array $items ) {
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		foreach ( $items as $item ) {
			$slug = (string) ( $item['slug'] ?? '' );
			$file = $this->base . '/' . ( $item['file'] ?? '' );

			if ( '' === $slug ) {
				WP_CLI::warning( 'Media without a slug skipped.' );
				continue;
			}

			$existing = $this->find_media( $slug );
			if ( $existing ) {
				$this->media[ $slug ] = $existing;
				continue;
			}

			if ( ! file_exists( $file ) ) {
				WP_CLI::warning( "Media file missing for $slug: $file" );
				continue;
			}

			if ( empty( $item['alt'] ) && empty( $item['decorative'] ) ) {
				WP_CLI::warning( "Media $slug has no alt text: add alt, or \"decorative\": true." );
			}

			if ( $this->dry ) {
				$this->did( 'media', "import $slug" );
				continue;
			}

			$tmp = wp_tempnam( basename( $file ) );
			copy( $file, $tmp );
			$id = media_handle_sideload(
				array(
					'name'     => basename( $file ),
					'tmp_name' => $tmp,
				),
				0,
				$item['title'] ?? null
			);

			if ( is_wp_error( $id ) ) {
				WP_CLI::warning( "Could not import $slug: " . $id->get_error_message() );
				continue;
			}

			update_post_meta( $id, '_sdbx_seed_media', $slug );
			update_post_meta( $id, '_wp_attachment_image_alt', (string) ( $item['alt'] ?? '' ) );
			if ( ! empty( $item['caption'] ) ) {
				wp_update_post(
					array(
						'ID'           => $id,
						'post_excerpt' => $item['caption'],
					)
				);
			}

			$this->media[ $slug ] = (int) $id;
			$this->did( 'media', "imported $slug (#$id)" );
		}
	}

	/**
	 * Terms: { taxonomy, slug, name, parent?, description? }.
	 *
	 * @param array $items Term specs.
	 */
	private function terms( array $items ) {
		foreach ( $items as $item ) {
			$taxonomy = (string) ( $item['taxonomy'] ?? '' );
			$slug     = (string) ( $item['slug'] ?? '' );

			if ( ! taxonomy_exists( $taxonomy ) ) {
				WP_CLI::warning( "Taxonomy $taxonomy is not registered: skipped term $slug." );
				continue;
			}
			if ( get_term_by( 'slug', $slug, $taxonomy ) ) {
				continue;
			}
			if ( ! $this->dry ) {
				$parent = ! empty( $item['parent'] ) ? get_term_by( 'slug', $item['parent'], $taxonomy ) : null;
				$result = wp_insert_term(
					(string) ( $item['name'] ?? $slug ),
					$taxonomy,
					array(
						'slug'        => $slug,
						'description' => (string) ( $item['description'] ?? '' ),
						'parent'      => $parent ? (int) $parent->term_id : 0,
					)
				);
				if ( is_wp_error( $result ) ) {
					WP_CLI::warning( "Term $taxonomy/$slug: " . $result->get_error_message() );
					continue;
				}
			}
			$this->did( 'terms', "add term $taxonomy/$slug" );
		}
	}

	/**
	 * Pages: nested { title, slug?, template?, content?, excerpt?, image?,
	 * menu_order?, children? }. Template is a file such as
	 * page-templates/flexible.php ("default" or omitted = page.php).
	 *
	 * @param array $tree Page tree.
	 */
	private function pages( array $tree ) {
		$order = 0;

		foreach ( sdbx_seed_flatten_pages( $tree, 'sanitize_title' ) as $page ) {
			$template = (string) ( $page['template'] ?? '' );
			$existing = get_page_by_path( $page['path'] );

			if ( $existing ) {
				$current = get_page_template_slug( $existing );
				if ( '' !== $template && 'default' !== $template && '' === $current ) {
					if ( ! $this->dry ) {
						update_post_meta( $existing->ID, '_wp_page_template', $template );
					}
					$this->did( 'page templates', "set template of /{$page['path']}/ to $template" );
				}
				$this->maybe_thumbnail( $existing->ID, $page['image'] ?? '', "/{$page['path']}/" );
				continue;
			}

			$parent = '' === $page['parent_path'] ? null : get_page_by_path( $page['parent_path'] );
			if ( '' !== $page['parent_path'] && ! $parent && ! $this->dry ) {
				WP_CLI::warning( "Parent /{$page['parent_path']}/ missing: skipped /{$page['path']}/." );
				continue;
			}

			if ( $this->dry ) {
				$this->did( 'pages', "create /{$page['path']}/ ({$page['title']})" . ( $template && 'default' !== $template ? " with $template" : '' ) );
				continue;
			}

			$id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => (string) ( $page['status'] ?? 'publish' ),
					'post_title'   => (string) $page['title'],
					'post_name'    => $page['slug'],
					'post_parent'  => $parent ? $parent->ID : 0,
					'post_content' => sdbx_seed_blocks( (string) ( $page['content'] ?? '' ) ),
					'post_excerpt' => (string) ( $page['excerpt'] ?? '' ),
					'menu_order'   => (int) ( $page['menu_order'] ?? $order++ ),
				),
				true
			);

			if ( is_wp_error( $id ) ) {
				WP_CLI::warning( "Page /{$page['path']}/: " . $id->get_error_message() );
				continue;
			}

			if ( '' !== $template && 'default' !== $template ) {
				update_post_meta( $id, '_wp_page_template', $template );
			}
			$this->maybe_thumbnail( $id, $page['image'] ?? '', "/{$page['path']}/", true );
			$this->did( 'pages', "created /{$page['path']}/ (#$id)" );
		}
	}

	/**
	 * Set a featured image when the post has none.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $image   "@media:slug" or attachment ID.
	 * @param string $label   For the log.
	 * @param bool   $quiet   Don't log (part of a create).
	 */
	private function maybe_thumbnail( $post_id, $image, $label, $quiet = false ) {
		if ( ! $image || has_post_thumbnail( $post_id ) ) {
			return;
		}
		$image_id = (int) $this->resolve( $image );
		if ( ! $image_id ) {
			return;
		}
		if ( ! $this->dry ) {
			set_post_thumbnail( $post_id, $image_id );
		}
		if ( ! $quiet ) {
			$this->did( 'featured images', "set featured image of $label" );
		}
	}

	/**
	 * Posts of any type: { type?, slug, title, date?, status?, content?,
	 * excerpt?, image?, terms? { taxonomy: [slugs] } }.
	 *
	 * @param array $items Post specs.
	 */
	private function posts( array $items ) {
		foreach ( $items as $item ) {
			$type  = (string) ( $item['type'] ?? 'post' );
			$title = (string) ( $item['title'] ?? '' );
			$slug  = (string) ( $item['slug'] ?? sanitize_title( $title ) );

			if ( ! post_type_exists( $type ) ) {
				WP_CLI::warning( "Post type $type is not registered: skipped $slug." );
				continue;
			}
			if ( get_page_by_path( $slug, OBJECT, $type ) ) {
				continue;
			}
			if ( $this->dry ) {
				$this->did( 'posts', "create $type $slug" );
				continue;
			}

			$id = wp_insert_post(
				array(
					'post_type'    => $type,
					'post_status'  => (string) ( $item['status'] ?? 'publish' ),
					'post_title'   => $title,
					'post_name'    => $slug,
					'post_date'    => (string) ( $item['date'] ?? '' ),
					'post_content' => sdbx_seed_blocks( (string) ( $item['content'] ?? '' ) ),
					'post_excerpt' => (string) ( $item['excerpt'] ?? '' ),
				),
				true
			);

			if ( is_wp_error( $id ) ) {
				WP_CLI::warning( "Post $type/$slug: " . $id->get_error_message() );
				continue;
			}

			foreach ( (array) ( $item['terms'] ?? array() ) as $taxonomy => $slugs ) {
				wp_set_object_terms( $id, (array) $slugs, $taxonomy );
			}
			$this->maybe_thumbnail( $id, $item['image'] ?? '', "$type/$slug", true );
			$this->did( 'posts', "created $type $slug (#$id)" );
		}
	}

	/**
	 * ACF fields: { "<target>": { field_name: value } }. Targets:
	 * "options", "page:path", "post:type/slug", "term:taxonomy/slug".
	 * Values may contain @references (images as "@media:slug").
	 *
	 * @param array $targets Fields by target.
	 */
	private function fields( array $targets ) {
		if ( ! $targets ) {
			return;
		}
		if ( ! function_exists( 'update_field' ) ) {
			WP_CLI::warning( 'ACF is not active: fields skipped.' );
			return;
		}

		foreach ( $targets as $target => $fields ) {
			$acf_id = $this->acf_target( $target );
			if ( ! $acf_id ) {
				WP_CLI::warning( "Field target $target not found." . ( $this->dry ? ' (It may be created by this run.)' : '' ) );
				continue;
			}

			foreach ( (array) $fields as $name => $value ) {
				if ( sdbx_seed_is_empty( $value ) ) {
					continue;
				}
				$key = $this->field_key( $name );
				if ( ! $key ) {
					WP_CLI::warning( "No ACF field named $name ($target): check acf-json/." );
					continue;
				}
				if ( ! $this->force && ! sdbx_seed_is_empty( get_field( $key, $acf_id, false ) ) ) {
					continue;
				}
				if ( ! $this->dry && ! update_field( $key, $this->resolve( $value ), $acf_id ) ) {
					WP_CLI::warning( "Could not save $name on $target." );
					continue;
				}
				$this->did( 'fields', "set $name on $target" );
			}
		}
	}

	/**
	 * Key of the top-level ACF field with this name.
	 *
	 * acf_get_field( $name ) also matches sub-fields (a repeater named
	 * "sections" inside a layout would win over the page's "sections"
	 * field), so look in the field groups' top-level fields first.
	 *
	 * @param string $name Field name.
	 * @return string Field key, or '' when there's no such field.
	 */
	private function field_key( $name ) {
		foreach ( acf_get_field_groups() as $group ) {
			foreach ( (array) acf_get_fields( $group ) as $field ) {
				if ( ( $field['name'] ?? '' ) === $name ) {
					return (string) $field['key'];
				}
			}
		}

		$field = acf_get_field( $name );
		return $field ? (string) $field['key'] : '';
	}

	/**
	 * ACF post ID for a target string.
	 *
	 * @param string $target Target.
	 * @return int|string 0 when not found.
	 */
	private function acf_target( $target ) {
		if ( 'options' === $target || 'option' === $target ) {
			return 'option';
		}

		list( $type, $ref ) = array_pad( explode( ':', $target, 2 ), 2, '' );

		if ( 'term' === $type ) {
			$id = $this->reference( 'term', $ref );
			list( $taxonomy ) = explode( '/', $ref );
			return $id ? $taxonomy . '_' . $id : 0;
		}

		return in_array( $type, array( 'page', 'post' ), true ) ? $this->reference( $type, $ref ) : 0;
	}

	/**
	 * Menus: { name, location?, items: [ { page|post|archive|term|url,
	 * title?, children? } ] }. Items are only added to a menu this run
	 * creates, so re-running never duplicates them.
	 *
	 * @param array $menus Menu specs.
	 */
	private function menus( array $menus ) {
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		$changed   = false;

		foreach ( $menus as $menu ) {
			$name     = (string) ( $menu['name'] ?? '' );
			$location = (string) ( $menu['location'] ?? '' );
			$existing = wp_get_nav_menu_object( $name );
			$menu_id  = $existing ? (int) $existing->term_id : 0;

			if ( ! $existing ) {
				if ( ! $this->dry ) {
					$menu_id = (int) wp_create_nav_menu( $name );
					$this->menu_items( $menu_id, (array) ( $menu['items'] ?? array() ), 0 );
				}
				$this->did( 'menus', "create menu $name with " . count( (array) ( $menu['items'] ?? array() ) ) . ' top-level items' );
			}

			if ( '' !== $location && empty( $locations[ $location ] ) ) {
				if ( ! isset( get_registered_nav_menus()[ $location ] ) ) {
					WP_CLI::warning( "Menu location $location is not registered (inc/setup.php)." );
					continue;
				}
				$locations[ $location ] = $menu_id;
				$changed                = true;
				$this->did( 'menu locations', "assign $name to $location" );
			}
		}

		if ( $changed && ! $this->dry ) {
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	/**
	 * Add menu items recursively.
	 *
	 * @param int   $menu_id   Menu.
	 * @param array $items     Item specs.
	 * @param int   $parent_id Parent menu item.
	 */
	private function menu_items( $menu_id, array $items, $parent_id ) {
		foreach ( $items as $item ) {
			$data = array(
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => $parent_id,
				'menu-item-title'     => (string) ( $item['title'] ?? '' ),
			);

			if ( ! empty( $item['page'] ) || ! empty( $item['post'] ) ) {
				$kind = ! empty( $item['page'] ) ? 'page' : 'post';
				$id   = $this->reference( $kind, $item[ $kind ] );
				if ( ! $id ) {
					continue;
				}
				$data += array(
					'menu-item-type'      => 'post_type',
					'menu-item-object'    => get_post_type( $id ),
					'menu-item-object-id' => $id,
				);
			} elseif ( ! empty( $item['archive'] ) ) {
				$data += array(
					'menu-item-type'   => 'post_type_archive',
					'menu-item-object' => $item['archive'],
				);
			} elseif ( ! empty( $item['term'] ) ) {
				list( $taxonomy ) = explode( '/', $item['term'] );
				$data            += array(
					'menu-item-type'      => 'taxonomy',
					'menu-item-object'    => $taxonomy,
					'menu-item-object-id' => $this->reference( 'term', $item['term'] ),
				);
			} else {
				$data += array(
					'menu-item-type' => 'custom',
					'menu-item-url'  => (string) $this->resolve( $item['url'] ?? '#' ),
				);
			}

			$item_id = wp_update_nav_menu_item( $menu_id, 0, $data );
			if ( is_wp_error( $item_id ) ) {
				WP_CLI::warning( 'Menu item: ' . $item_id->get_error_message() );
				continue;
			}

			if ( ! empty( $item['children'] ) ) {
				$this->menu_items( $menu_id, (array) $item['children'], (int) $item_id );
			}
		}
	}
}

sdbx_seed_run( isset( $args ) ? (array) $args : array() );
