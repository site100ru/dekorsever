<?php
/**
 * SEO: title/description, canonical, robots, Schema.org (JSON-LD),
 * карта сайта (wp-sitemap.xml), alt у изображений, объединённый CSS.
 *
 * Шапки (header-2.php, header-3.php) не вызывают wp_head(), поэтому всё
 * выводится функцией dekorsever_seo_head(), которая вызывается в <head>.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =========================================================================
 * Данные организации (для LocalBusiness). Править здесь.
 * ========================================================================= */
function dekorsever_org_data() {
	return [
		'name'      => 'Декор-Север',
		'telephone' => '+7-499-390-01-00',
		'email'     => 'mebel-dsever@yandex.ru',
		'address'   => [
			'streetAddress'   => 'ул. Промышленная, д. 64«Д», к. 2',
			'addressLocality' => 'д. Грибки, г.о. Мытищи',
			'addressRegion'   => 'Московская область',
			'addressCountry'  => 'RU',
		],
		// Как на странице «Контакты»: Пн-Сб 10:00-19:00, Вс 10:00-17:00.
		'hours'     => [
			[ [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ], '10:00', '19:00' ],
			[ [ 'Sunday' ], '10:00', '17:00' ],
		],
		'area'      => 'Москва и Московская область',
	];
}

/* =========================================================================
 * Вспомогательное
 * ========================================================================= */

/** Номер страницы пагинации (1 для первой). */
function dekorsever_paged() {
	return max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
}

/** Есть ли в запросе параметры фильтрации/сортировки WooCommerce. */
function dekorsever_has_filter_params() {
	foreach ( array_keys( $_GET ) as $key ) {
		if ( 0 === strpos( $key, 'filter_' ) || 0 === strpos( $key, 'query_type_' )
			|| in_array( $key, [ 'orderby', 'min_price', 'max_price', 'rating_filter', 'etext' ], true ) ) {
			return true;
		}
	}
	return false;
}

/** Канонический URL текущей страницы: без GET-параметров и без /page/N/. */
function dekorsever_canonical_url() {
	if ( is_404() || is_search() ) {
		return '';
	}
	$url = '';
	if ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$url = get_permalink( wc_get_page_id( 'shop' ) );
	} elseif ( is_singular() ) {
		$url = get_permalink( get_queried_object_id() );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$link = get_term_link( get_queried_object() );
		$url  = is_wp_error( $link ) ? '' : $link;
	} elseif ( is_post_type_archive() ) {
		$obj = get_queried_object();
		$url = $obj && ! empty( $obj->name ) ? get_post_type_archive_link( $obj->name ) : '';
	} elseif ( is_home() ) {
		$page_for_posts = (int) get_option( 'page_for_posts' );
		$url = $page_for_posts ? get_permalink( $page_for_posts ) : home_url( '/' );
	}
	return $url ? $url : '';
}

/** Мета robots: noindex для поиска, 404 и служебных страниц WooCommerce. */
function dekorsever_robots_meta() {
	if ( is_search() || is_404() ) {
		return 'noindex, follow';
	}
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return 'noindex, nofollow';
	}
	// Страницы с фильтрами/сортировкой — дубли основной категории.
	if ( dekorsever_has_filter_params() ) {
		return 'noindex, follow';
	}
	return '';
}

/** Суффикс для страниц пагинации, чтобы title/description не дублировались. */
function dekorsever_page_suffix( $sep = ' — ' ) {
	$paged = dekorsever_paged();
	return $paged > 1 ? $sep . 'страница ' . $paged : '';
}

/* =========================================================================
 * Title и description
 * Родительская тема (mozaika) определяет echo_title()/echo_description()
 * ========================================================================= */

function dekorsever_get_title() {
	$site = 'Декор-Север';

	if ( function_exists( 'is_product_category' ) && is_product_category() ) {
		// В родительской теме название бралось из рубрик первого товара — берём саму категорию.
		$term  = get_queried_object();
		$names = [
			'Кухни'             => 'Каталог кухонь',
			'Шкафы'             => 'Каталог шкафов',
			'Корпусная мебель'  => 'Каталог корпусной мебели',
		];
		$name  = isset( $names[ $term->name ] ) ? $names[ $term->name ] : $term->name;
		$title = $name . dekorsever_page_suffix() . ' — ' . $site;
	} elseif ( is_search() ) {
		$title = 'Результаты поиска «' . get_search_query( false ) . '»' . dekorsever_page_suffix() . ' — ' . $site;
	} else {
		ob_start();
		echo_title();
		$title = trim( html_entity_decode( wp_strip_all_tags( ob_get_clean() ), ENT_QUOTES, 'UTF-8' ) );
		if ( dekorsever_paged() > 1 && false === strpos( $title, 'страница' ) ) {
			$title .= dekorsever_page_suffix();
		}
	}
	return $title;
}

function dekorsever_get_description() {
	$desc = '';

	if ( function_exists( 'is_product_category' ) && is_product_category() ) {
		$term = get_queried_object();
		$desc = $term->description;
		if ( '' === trim( wp_strip_all_tags( $desc ) ) ) {
			$desc = $term->name . ' на заказ по индивидуальным размерам от производителя «Декор-Север». Москва и Московская область.';
		}
	} elseif ( is_search() ) {
		$desc = 'Результаты поиска «' . get_search_query( false ) . '» на сайте «Декор-Север».';
	} elseif ( is_404() ) {
		$desc = '';
	} else {
		ob_start();
		echo_description();
		$desc = ob_get_clean();
	}

	$desc = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $desc ), ENT_QUOTES, 'UTF-8' ) ) );
	if ( '' === $desc && ! is_404() ) {
		$desc = get_bloginfo( 'description' );
	}
	if ( dekorsever_paged() > 1 ) {
		$desc .= ' Страница ' . dekorsever_paged() . '.';
	}
	if ( function_exists( 'mb_strlen' ) && mb_strlen( $desc ) > 300 ) {
		$desc = rtrim( mb_substr( $desc, 0, 297 ) ) . '…';
	}
	return $desc;
}

function dekorsever_the_title() {
	echo esc_html( dekorsever_get_title() );
}

function dekorsever_the_description() {
	echo esc_attr( dekorsever_get_description() );
}

/* =========================================================================
 * Вывод в <head>
 * ========================================================================= */

function dekorsever_seo_head() {
	$canonical = dekorsever_canonical_url();
	$robots    = dekorsever_robots_meta();

	if ( $robots ) {
		echo '<meta name="robots" content="' . esc_attr( $robots ) . '" />' . "\n";
	}
	if ( $canonical ) {
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '" />' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $canonical ) . '" />' . "\n";
	}

	foreach ( dekorsever_schema_graph() as $item ) {
		echo '<script type="application/ld+json">'
			. wp_json_encode( $item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES )
			. "</script>\n";
	}
}

/* =========================================================================
 * Schema.org
 * ========================================================================= */

function dekorsever_schema_graph() {
	$out = [];

	$is_contacts = is_page_template( 'contacts.php' );
	if ( is_front_page() || $is_contacts ) {
		$out[] = dekorsever_schema_local_business();
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		$product = dekorsever_schema_product();
		if ( $product ) {
			$out[] = $product;
		}
	}

	if ( is_page_template( [ 'production-service-page.php', 'painting.php', 'cutting.php', 'archive-product-portfolio.php', 'archive-product-portfolio-2.php' ] ) ) {
		$out[] = dekorsever_schema_service();
	}

	if ( ! is_front_page() && ! is_404() && ! is_search() ) {
		$crumbs = dekorsever_schema_breadcrumbs();
		if ( $crumbs ) {
			$out[] = $crumbs;
		}
	}

	return $out;
}

function dekorsever_schema_local_business() {
	$org   = dekorsever_org_data();
	$hours = [];
	foreach ( $org['hours'] as $h ) {
		$hours[] = [
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => $h[0],
			'opens'     => $h[1],
			'closes'    => $h[2],
		];
	}
	return [
		'@context'                  => 'https://schema.org',
		'@type'                     => 'FurnitureStore',
		'@id'                       => home_url( '/#organization' ),
		'name'                      => $org['name'],
		'url'                       => home_url( '/' ),
		'logo'                      => get_stylesheet_directory_uri() . '/img/ico/logo.svg',
		'image'                     => get_stylesheet_directory_uri() . '/img/ico/logo.svg',
		'description'               => get_bloginfo( 'description' ),
		'telephone'                 => $org['telephone'],
		'email'                     => $org['email'],
		'address'                   => array_merge( [ '@type' => 'PostalAddress' ], $org['address'] ),
		'openingHoursSpecification' => $hours,
		'areaServed'                => $org['area'],
	];
}

function dekorsever_schema_product() {
	$product = wc_get_product( get_queried_object_id() );
	if ( ! $product ) {
		return null;
	}
	$desc = $product->get_short_description() ? $product->get_short_description() : $product->get_description();
	$data = [
		'@context'    => 'https://schema.org',
		'@type'       => 'Product',
		'name'        => $product->get_name(),
		'url'         => get_permalink( $product->get_id() ),
		'description' => trim( wp_strip_all_tags( $desc ) ),
		'brand'       => [ '@type' => 'Brand', 'name' => 'Декор-Север' ],
	];
	$image_ids = array_filter( array_merge( [ $product->get_image_id() ], $product->get_gallery_image_ids() ) );
	$images    = [];
	foreach ( $image_ids as $id ) {
		$src = wp_get_attachment_image_url( $id, 'full' );
		if ( $src ) {
			$images[] = $src;
		}
	}
	if ( $images ) {
		$data['image'] = $images;
	}
	if ( $product->get_sku() ) {
		$data['sku'] = $product->get_sku();
	}
	// Та же цена, что выводит woocommerce/single-product/short-description.php («Стоимость: от N руб.»).
	$price = get_post_meta( $product->get_id(), '_regular_price', true );
	if ( '' === $price || null === $price ) {
		$price = $product->get_price();
	}
	if ( '' !== $price && (float) $price > 0 ) {
		$data['offers'] = [
			'@type'         => 'Offer',
			'price'         => wc_format_decimal( $price, wc_get_price_decimals() ),
			'priceCurrency' => 'RUB', // на сайте цены в рублях («руб.» в шаблоне); валюта в настройках WooCommerce не используется
			'availability'  => 'https://schema.org/MadeToOrder', // мебель изготавливается под заказ
			'url'           => get_permalink( $product->get_id() ),
			'seller'        => [ '@id' => home_url( '/#organization' ) ],
		];
	}
	// AggregateRating добавляем только при реальных отзывах на сайте.
	if ( $product->get_review_count() > 0 && $product->get_average_rating() > 0 ) {
		$data['aggregateRating'] = [
			'@type'       => 'AggregateRating',
			'ratingValue' => $product->get_average_rating(),
			'reviewCount' => $product->get_review_count(),
		];
	}
	return $data;
}

function dekorsever_schema_service() {
	$org = dekorsever_org_data();
	return [
		'@context'    => 'https://schema.org',
		'@type'       => 'Service',
		'name'        => wp_strip_all_tags( get_the_title( get_queried_object_id() ) ),
		'url'         => get_permalink( get_queried_object_id() ),
		'description' => dekorsever_get_description(),
		'areaServed'  => $org['area'],
		'provider'    => [
			'@type'     => 'LocalBusiness',
			'@id'       => home_url( '/#organization' ),
			'name'      => $org['name'],
			'telephone' => $org['telephone'],
			'address'   => array_merge( [ '@type' => 'PostalAddress' ], $org['address'] ),
		],
	];
}

/** Хлебные крошки — те же, что выводит woocommerce_breadcrumb() с фильтрами темы. */
function dekorsever_schema_breadcrumbs() {
	if ( ! class_exists( 'WC_Breadcrumb' ) ) {
		return null;
	}
	// Тема убирает текстовую «Главную» из крошек (вместо неё иконка-ссылка),
	// поэтому в разметку добавляем её сами — после фильтров темы, первой позицией.
	$bc     = new WC_Breadcrumb();
	$crumbs = $bc->generate();
	array_unshift( $crumbs, [ 'Главная', home_url( '/' ) ] );
	if ( count( $crumbs ) < 2 ) {
		return null;
	}
	$items = [];
	$pos   = 1;
	$last  = count( $crumbs );
	foreach ( $crumbs as $i => $crumb ) {
		$name = trim( wp_strip_all_tags( html_entity_decode( $crumb[0], ENT_QUOTES, 'UTF-8' ) ) );
		$url  = ! empty( $crumb[1] ) ? $crumb[1] : ( $i + 1 === $last ? dekorsever_canonical_url() : '' );
		if ( '' === $name ) {
			continue;
		}
		$item = [
			'@type'    => 'ListItem',
			'position' => $pos++,
			'name'     => $name,
		];
		if ( $url ) {
			$item['item'] = $url;
		}
		$items[] = $item;
	}
	return [
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $items,
	];
}

/* =========================================================================
 * Карта сайта: штатная wp-sitemap.xml (сам WordPress делает 301 с /sitemap.xml,
 * если на сервере нет одноимённого статического файла).
 * ========================================================================= */

// Без пользователей (страницы авторов закрыты в robots.txt).
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

// Без атрибутов товаров (pa_*) и служебных таксономий.
add_filter( 'wp_sitemaps_taxonomies', function ( $taxonomies ) {
	foreach ( array_keys( $taxonomies ) as $tax ) {
		if ( 0 === strpos( $tax, 'pa_' ) || in_array( $tax, [ 'product_shipping_class', 'post_format' ], true ) ) {
			unset( $taxonomies[ $tax ] );
		}
	}
	return $taxonomies;
} );

// Без рубрики «Без рубрики» (закрыта в robots.txt).
add_filter( 'wp_sitemaps_taxonomies_query_args', function ( $args, $taxonomy ) {
	if ( 'category' === $taxonomy ) {
		$args['exclude'] = array_merge( isset( $args['exclude'] ) ? (array) $args['exclude'] : [], [ (int) get_option( 'default_category' ) ] );
	}
	return $args;
}, 10, 2 );

// Без служебных страниц (корзина, оформление, аккаунт, оплата, акции — закрыты в robots.txt).
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $post_type ) {
	if ( 'page' !== $post_type ) {
		return $args;
	}
	$exclude = [];
	if ( function_exists( 'wc_get_page_id' ) ) {
		foreach ( [ 'cart', 'checkout', 'myaccount' ] as $wc_page ) {
			$id = wc_get_page_id( $wc_page );
			if ( $id > 0 ) {
				$exclude[] = $id;
			}
		}
	}
	foreach ( [ 'payment', 'actions', 'cart', 'my-account', 'checkout' ] as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$exclude[] = $page->ID;
		}
	}
	$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : [], array_unique( $exclude ) );
	return $args;
}, 10, 2 );

// Архив портфолио (/portfolio/) — первым адресом в карте портфолио
add_filter( 'wp_sitemaps_posts_pre_url_list', function ( $list, $post_type, $page_num ) {
	static $busy = false;
	if ( $busy || null !== $list || 'portfolio' !== $post_type || 1 !== (int) $page_num ) {
		return $list;
	}
	$archive = get_post_type_archive_link( 'portfolio' );
	$server  = wp_sitemaps_get_server();
	$posts   = $server ? $server->registry->get_provider( 'posts' ) : null;
	if ( ! $archive || ! $posts ) {
		return $list;
	}
	$busy = true;
	$urls = $posts->get_url_list( 1, 'portfolio' );
	$busy = false;
	array_unshift( $urls, [ 'loc' => $archive ] );
	return $urls;
}, 10, 3 );

// Дата изменения у записей.
add_filter( 'wp_sitemaps_posts_entry', function ( $entry, $post ) {
	$entry['lastmod'] = get_post_modified_time( 'c', true, $post );
	return $entry;
}, 10, 2 );

/* =========================================================================
 * alt у изображений
 * ========================================================================= */

// Картинки из медиатеки (товары, галереи): пустой alt -> название товара/записи.
add_filter( 'wp_get_attachment_image_attributes', function ( $attr, $attachment ) {
	if ( isset( $attr['alt'] ) && '' !== trim( $attr['alt'] ) ) {
		return $attr;
	}
	$alt = '';
	if ( in_the_loop() ) {
		$alt = get_the_title();
	}
	if ( ! $alt && $attachment->post_parent ) {
		$alt = get_the_title( $attachment->post_parent );
	}
	if ( ! $alt ) {
		$alt = $attachment->post_title;
	}
	$attr['alt'] = wp_strip_all_tags( $alt );
	return $attr;
}, 20, 2 );

/** Заголовок текущей страницы для alt по умолчанию. */
function dekorsever_alt_context() {
	if ( is_front_page() ) {
		return 'Мебель на заказ Декор-Север';
	}
	if ( is_singular() ) {
		return wp_strip_all_tags( get_the_title( get_queried_object_id() ) );
	}
	$obj = get_queried_object();
	if ( $obj instanceof WP_Term ) {
		return $obj->name;
	}
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return 'Каталог мебели на заказ';
	}
	if ( $obj && ! empty( $obj->label ) ) {
		return $obj->label;
	}
	return 'Декор-Север';
}

/**
 * alt из медиатеки: «файл в uploads (_wp_attached_file) → _wp_attachment_image_alt».
 * Нужен для картинок, которые шаблоны выводят по URL (портфолио: мета _img-N), а не через wp_get_attachment_image().
 * Один запрос, кэш в transient; сбрасывается при изменении alt в админке.
 */
function dekorsever_img_alt_map() {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map = get_transient( 'dekorsever_img_alt_map' );
	if ( ! is_array( $map ) ) {
		global $wpdb;
		$rows = $wpdb->get_results(
			"SELECT f.meta_value AS file, a.meta_value AS alt
			 FROM {$wpdb->postmeta} f
			 JOIN {$wpdb->postmeta} a ON a.post_id = f.post_id AND a.meta_key = '_wp_attachment_image_alt'
			 WHERE f.meta_key = '_wp_attached_file' AND a.meta_value <> ''"
		);
		$map = [];
		foreach ( $rows as $row ) {
			$map[ $row->file ] = $row->alt;
		}
		set_transient( 'dekorsever_img_alt_map', $map, DAY_IN_SECONDS );
	}
	return $map;
}

foreach ( [ 'added_post_meta', 'updated_post_meta', 'deleted_post_meta' ] as $dekorsever_hook ) {
	add_action( $dekorsever_hook, function ( $meta_id, $post_id, $meta_key ) {
		if ( '_wp_attachment_image_alt' === $meta_key || '_wp_attached_file' === $meta_key ) {
			delete_transient( 'dekorsever_img_alt_map' );
		}
	}, 10, 3 );
}

/** alt из медиатеки по src картинки из uploads или null. */
function dekorsever_img_alt_lookup( $src ) {
	$pos = strpos( $src, '/wp-content/uploads/' );
	if ( false === $pos ) {
		return null;
	}
	$key = rawurldecode( strtok( substr( $src, $pos + 20 ), '?#' ) );
	$key = preg_replace( '/-\d+x\d+(?=\.\w+$)/', '', $key );
	$map = dekorsever_img_alt_map();
	return isset( $map[ $key ] ) ? $map[ $key ] : null;
}

/**
 * Дописывает alt всем <img> в HTML-странице: для uploads — из медиатеки (dekorsever_img_alt_map()),
 * иначе — тем, у которых его нет, он пустой или "...".
 * Иконки (/img/ico/, .svg) — декоративные: alt="".
 * Остальные — «<заголовок страницы> — фото N».
 */
function dekorsever_fix_img_alts( $html ) {
	if ( false === stripos( $html, '<img' ) ) {
		return $html;
	}
	foreach ( headers_list() as $header ) {
		if ( 0 === stripos( $header, 'content-type:' ) && false === stripos( $header, 'text/html' ) ) {
			return $html;
		}
	}
	$context = dekorsever_alt_context();
	$n       = 0;
	return preg_replace_callback( '/<img\b[^>]*>/i', function ( $m ) use ( $context, &$n ) {
		$tag = $m[0];
		preg_match( '/\ssrc\s*=\s*(["\'])(.*?)\1/is', $tag, $s );
		$mapped = isset( $s[2] ) ? dekorsever_img_alt_lookup( $s[2] ) : null;
		if ( null !== $mapped && '' !== $mapped ) {
			$tag = preg_replace( '/\salt\s*=\s*(["\']).*?\1/is', '', $tag );
			return preg_replace( '/^<img\b/i', '<img alt="' . esc_attr( $mapped ) . '"', $tag );
		}
		if ( preg_match( '/\salt\s*=\s*(["\'])(.*?)\1/is', $tag, $a ) && '' !== trim( $a[2] ) && '...' !== trim( $a[2] ) ) {
			return $tag; // alt уже осмысленный
		}
		$src        = isset( $s[2] ) ? $s[2] : '';
		$decorative = false !== strpos( $src, '/img/ico/' ) || preg_match( '/\.svg(\?|$)/i', $src );
		$alt        = $decorative ? '' : $context . ' — фото ' . ( ++$n );

		$tag = preg_replace( '/\salt\s*=\s*(["\']).*?\1/is', '', $tag );
		return preg_replace( '/^<img\b/i', '<img alt="' . esc_attr( $alt ) . '"', $tag );
	}, $html );
}

add_action( 'template_redirect', function () {
	if ( is_admin() || wp_doing_ajax() || is_feed() || is_robots() || get_query_var( 'sitemap' )
		|| ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	ob_start( 'dekorsever_fix_img_alts' );
}, 99 );

/* =========================================================================
 * CSS: theme.css + style.css + forms.css собраны в css/bundle.min.css
 * Если файла нет — подключаются исходники.
 * ========================================================================= */
// Запоминаем файл шаблона, чтобы понять, есть ли на странице квиз.
add_filter( 'template_include', function ( $template ) {
	$GLOBALS['dekorsever_template'] = basename( (string) $template );
	return $template;
}, 9999 );

/**
 * Какой квиз на странице:
 * 'kitchen' — template-parts/quiz/kitchen (главная, а также поиск/404 через index.php, «Кухни на заказ»);
 * 'catalog' — старый квиз в woocommerce/archive-product.php (каталог, категории, метки);
 * '' — квиза нет.
 */
function dekorsever_quiz_type() {
	$template = isset( $GLOBALS['dekorsever_template'] ) ? $GLOBALS['dekorsever_template'] : '';
	if ( in_array( $template, [ 'index.php', 'archive-product-portfolio-2.php' ], true ) ) {
		return 'kitchen';
	}
	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) ) {
		return 'catalog';
	}
	if ( in_array( $template, [ 'archive-product.php', 'taxonomy-product-cat.php', 'taxonomy-product-tag.php' ], true ) ) {
		return 'catalog';
	}
	return '';
}

/*
 * Бандл: theme.css + style.css + forms.css. Стили квиза подключаются отдельно и только
 * на страницах с квизом: квиз кухни — template-parts/quiz/quiz.min.css (в нём уже есть
 * все правила css/quiz.css), квиз каталога — css/quiz.min.css. Сжатие: npx csso-cli.
 */
function dekorsever_theme_css_links() {
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	if ( file_exists( $dir . '/css/bundle.min.css' ) ) {
		$files = [ 'css/bundle.min.css' ];
	} else {
		$files = [ 'css/theme.css', 'style.css', 'css/forms.css' ];
	}
	$quiz = dekorsever_quiz_type();
	if ( 'kitchen' === $quiz ) {
		$files[] = file_exists( $dir . '/template-parts/quiz/quiz.min.css' ) ? 'template-parts/quiz/quiz.min.css' : 'template-parts/quiz/quiz.css';
	} elseif ( 'catalog' === $quiz ) {
		$files[] = file_exists( $dir . '/css/quiz.min.css' ) ? 'css/quiz.min.css' : 'css/quiz.css';
	}
	foreach ( $files as $file ) {
		echo '<link href="' . esc_url( $uri . '/' . $file . '?ver=' . filemtime( $dir . '/' . $file ) ) . '" rel="stylesheet">' . "\n";
	}
}
