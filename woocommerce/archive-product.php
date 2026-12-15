<?php
/**
 * Архив продуктов 2
 * 
 *
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.6.0
 */


defined( 'ABSPATH' ) || exit;

//get_header( 'shop' );
get_header( '2' );

/**
 * Hook: woocommerce_before_main_content.
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb - 20
 * @hooked WC_Structured_Data::generate_website_data() - 30
 */
do_action( 'woocommerce_before_main_content' );

?>


<!-- Header -->
<header id="header-catalogy" class="woocommerce-products-header">
	<div class="container">
		<div class="row align-items-center text-start" style="min-height: 410px;">
			<div class="col py-5">
				<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
					<h1 class="woocommerce-products-header__title page-title mb-3"><?php woocommerce_page_title(); ?></h1>
				<?php endif; ?>
				<?php
					if ( is_shop() ) {
						echo '<h2 class="mb-4 mb-md-5 home-sub-title">Корпусная мебель на заказ по Вашим размерам</h2>';
					} else {
						echo '<h2 class="mb-4 mb-md-5 home-sub-title">На заказ по Вашим размерам</h2>';
					}
				?>
				<?php
				/**
				 * Hook: woocommerce_archive_description.
				 *
				 * @hooked woocommerce_taxonomy_archive_description - 10
				 * @hooked woocommerce_product_archive_description - 10
				 */
				//do_action( 'woocommerce_archive_description' );
				?>
				<!--p class="home-description mb-0">Собственное производство в Санкт-Петербурге жалюзи и рулонных штор, готовых и на заказ от 540 руб./м2. Оформляем окна любого размера и конфигурации. Бесплатный выезд замерщика с образцами. Срок изготовления и доставки от 2 до 5 дней. Гарантия 2 года. Европейская фурнитура.</p-->
				<!--button type="button" class="btn btn-lg btn-orange mt-4">Вызвать замерщика</button-->
				
				<!-- Home advantages -->
				<div class="row pb-2 align-items-center">
					<div class="col-md-6 col-lg-3 mb-2 mb-md-0">
						<div class="row align-items-center">
							<div class="col-2 col-md-3">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/home-advantage-manufacture-icon.svg">
							</div>
							<div class="col-10 col-md-9">
								<h3 class="text-light mb-0">Собственное производство</h3>
								<p class="home-advantage-description">Сроком от 10 дней</p>
							</div>
						</div>
					</div>
					<!--div class="col-md-6 col-lg-3 mb-2 mb-md-0">
						<div class="row align-items-center">
							<div class="col-2 col-md-3">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/home-advantage-economy-icon.svg">
							</div>
							<div class="col-10 col-md-9">
								<h3 class="text-light mb-0">Рассрочка 0%</h3>
								<p class="home-advantage-description">До 12 месяцев</p>
							</div>
						</div>
					</!--div-->
					<div class="col-md-6 col-lg-3 mb-2 mb-md-0">
						<div class="row align-items-center">
							<div class="col-2 col-md-3">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/home-advantage-free-measure-icon.svg">
							</div>
							<div class="col-10 col-md-9">
								<h3 class="text-light mb-0">Замер с образцами материалов</h3>
								<p class="home-advantage-description">Входит в стоимость кухни</p>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-3 mb-md-0">
						<div class="row align-items-center">
							<div class="col-2 col-md-3">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/home-advantage-discount-icon.svg">
							</div>
							<div class="col-10 col-md-9">
								<h3 class="text-light mb-0">Монтаж с гарантией</h3>
								<p class="home-advantage-description">2 года!</p>
							</div>
						</div>
					</div>
				</div>
				<!-- /Home advantages -->
				<div class="row align-items-center">
					<div class="col">
						<a href="#quiz-sp">
							<button class="btn btn-lg btn-corporate-color-1 ps-3 pe-3 mt-3 mt-md-5">Рассчитать стоимость мебели</button>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</header>
<!-- /Header -->


<!-- Archive product cat -->
<section class="pb-5">
	<div class="container">
		<div class="row">
			<div class="col">
				<div class="breadcrumbs py-4">
					<?php woocommerce_breadcrumb(); ?>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col text-center">
				<h2 class="mb-2">Каталог проектов</h2>
				<p class="section-description text-center mb-3">Выбирайте из нашего каталога или присылайте свои проекты!</p>
				<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/section-title-dec.svg" class="mb-5">
				<div class="row">
					<div class="col-md-2 text-start">
						<?php dynamic_sidebar( 'wsidebar-1' ); ?>
					</div>
					<div class="col-md-10 text-start">
						<div class="row">
							<?php
							
							if ( woocommerce_product_loop() ) {

								/**
								 * Hook: woocommerce_before_shop_loop.
								 *
								 * @hooked woocommerce_output_all_notices - 10
								 * @hooked woocommerce_result_count - 20
								 * @hooked woocommerce_catalog_ordering - 30
								 */
								//do_action( 'woocommerce_before_shop_loop' );
								
								// Нижее выводятся карточки категорий и подкатегорий
								woocommerce_product_loop_start();
							
								
								if ( wc_get_loop_prop( 'total' ) ) {
									
									/* Выводим все товары кроме тех, у которых есть тег Портфолио
									global $query_string;
									// добавляем базовые параметры в массив $args
									parse_str( $query_string, $args );
									// добавляем/заменяем параметр post_type в массиве
									$args['tax_query'] = array(           
										array(
											'taxonomy' => 'product_tag',
											'field' => 'slug',
											'terms' => array( 'portfolio' ),
											'operator' => 'NOT IN'
										)
									);
									query_posts( $args ); */
									/* End Выводим все товары кроме тех, у которых есть тег Портфолио */
									/* Эта функция работает из functions.php */
									
									
									while ( have_posts() ) { the_post();
										
										/**
										 * Hook: woocommerce_shop_loop.
										 */
										
										do_action( 'woocommerce_shop_loop' );
										
										wc_get_template_part( 'content', 'product' );
										
									}
								}

								woocommerce_product_loop_end();

								/**
								 * Hook: woocommerce_after_shop_loop.
								 *
								 * @hooked woocommerce_pagination - 10
								 */
								do_action( 'woocommerce_after_shop_loop' );
							} else {
								/**
								 * Hook: woocommerce_no_products_found.
								 *
								 * @hooked wc_no_products_found - 10
								 */
								do_action( 'woocommerce_no_products_found' );
							}

							/**
							 * Hook: woocommerce_after_main_content.
							 *
							 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
							 */
							do_action( 'woocommerce_after_main_content' );

							/**
							 * Hook: woocommerce_sidebar.
							 *
							 * @hooked woocommerce_get_sidebar - 10
							 */
							//do_action( 'woocommerce_sidebar' );

							?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>


<!-- SECTION PORTFOLIO OLD
<div id="portfolio-scroll-point" class="scroll-point"></div>
<section class="bg-light pb-5">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-10 py-5">
				<h2 class="text-center mb-3">Примеры наших работ</h2>
				<div class="title-line mb-5"></div>
				<div id="carouselExampleIndicators2" class="carousel slide" data-bs-ride="carousel">
					<div class="carousel-indicators" style="bottom: 5%;">
						<?php
							$product_cat = get_queried_object()->name;
							
							$count = 0;
							
							if ( $product_cat == 'product' ) {
								$query = new WP_Query( array(
									'post_type' => 'portfolio'
								) );
								
								
								while ( $query->have_posts() ) { $query->the_post();
									if ( $count == 0 ) { ?>
										<button type="button" data-bs-target="#carouselExampleIndicators2" data-bs-slide-to="<?php echo $count; ?>" class="active" aria-current="true" aria-label="Slide <?php echo $count + 1; ?>"></button>
									<?php $count = $count + 1; } else { ?>
										<button type="button" data-bs-target="#carouselExampleIndicators2" data-bs-slide-to="<?php echo $count; ?>" aria-label="Slide <?php echo $count + 1; ?>"></button>
									<?php $count = $count + 1; }
								}
							} else {
								
								$query = new WP_Query( array(
									'post_type' => 'portfolio',
									/**/
									'tax_query' => array(
										array(
											'taxonomy' => 'portfolio-cat',
											'field' => 'slug',
											'terms' => $product_cat
										)
									)
								) );
								
								while ( $query->have_posts() ) { $query->the_post();
									global $post;
									if ( $count == 0 ) { ?>
										<button type="button" data-bs-target="#carouselExampleIndicators2" data-bs-slide-to="<?php echo $count; ?>" class="active" aria-current="true" aria-label="Slide <?php echo $count + 1; ?>"></button>
									<?php $count = $count + 1; } else { ?>
										<button type="button" data-bs-target="#carouselExampleIndicators2" data-bs-slide-to="<?php echo $count; ?>" aria-label="Slide <?php echo $count + 1; ?>"></button>
									<?php $count = $count + 1; }
								}
								
							}
						?>
					</div>
					<div class="carousel-inner">
						<?php

							
							$product_cat = get_queried_object()->name;
							
							$count = 0;
							
							/* Если НЕ категория, то показываем ВСЕ фото из портфолио */
							if ( $product_cat == 'product' ) {
								$query = new WP_Query( array(
									'post_type' => 'portfolio'
								) );
								
								while ( $query->have_posts() ) { $query->the_post();
									/* */
									if ( $count == 0 ) { ?>
										
										<div class="carousel-item mb-4 active" data-bs-interval="100000">
											<img src="<?php echo get_post_meta($post->ID, '_img-1')[0]; ?>" class="rounded shadow" alt="..." loading="lazy">
										</div>
									<?php $count = $count + 1; } else { ?>
										
										<div class="carousel-item mb-4">
											<img src="<?php echo get_post_meta($post->ID, '_img-1')[0]; ?>" class="rounded shadow" alt="..." loading="lazy">
										</div>
									<?php }
								}
							} else {
								/* Если категория, то показываем фото из этой категории */
								
								$query = new WP_Query( array(
									'post_type' => 'portfolio',
									/**/
									'tax_query' => array(
										array(
											'taxonomy' => 'portfolio-cat',
											'field' => 'slug',
											'terms' => $product_cat
										)
									)
								) );
								
								
								while ( $query->have_posts() ) { $query->the_post();
									global $post;
									if ( $count == 0 ) { ?>
										<div class="carousel-item mb-4 active" data-bs-interval="100000">
											<img src="<?php echo get_post_meta($post->ID, '_img-1')[0]; ?>" class="rounded shadow" alt="..." loading="lazy">
										</div>
									<?php $count = $count + 1; } else { ?>
										
										<div class="carousel-item mb-4">
											<img src="<?php echo get_post_meta($post->ID, '_img-1')[0]; ?>" class="rounded shadow" alt="..." loading="lazy">
										</div>
									<?php }
								}
							}
							
						?>
					</div>
					<button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators2" data-bs-slide="prev">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/arrow-left.svg">
					</button>
					<button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators2" data-bs-slide="next">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/arrow-right.svg">
					</button>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col">
				<div class="row align-items-center text-center">
					<div class="col">
						<a href="https://dekorsever.ru/portfolio/"><button class="btn btn-lg btn-corporate-color-1 ps-3 pe-3">Смотреть все работы</button></a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- END SECTION PORTFOLIO OLD -->



<!-- SECTION PORTFOLIO -->
<section class="section-portfolio bg-light" style="padding-block: 60px;">
	<div class="container">
		<div class="row">
			<div class="col text-md-center">
				<h2 style="margin-bottom: 15px;">Последние выполненные работы</h2>
				<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/section-title-dec.svg" class="mb-5">
				<div class="row">

					<?php	
						$obj = get_queried_object();
						$portfolio_cat = $obj->name;
						
						switch ( $portfolio_cat ) {
							case 'Кухни':
								$portfolio_cat = '01-кухни';
								$portfolio_link = 'https://dekorsever.ru/portfolio-cat/01-кухни/';
								break;
							case 'Шкафы':
								$portfolio_cat = '02-шкафы';
								$portfolio_link = 'https://dekorsever.ru/portfolio-cat/02-шкафы/';
								break;
							case 'Корпусная мебель':
								$portfolio_cat = ['03-столы', '04-тумбы', '05-разное', ];
								$portfolio_link = 'https://dekorsever.ru/portfolio/';
								break;
							case 'product':
								$portfolio_cat = ['01-кухни', '02-шкафы', '03-столы', '04-тумбы', '05-разное', ];
								$portfolio_link = 'https://dekorsever.ru/portfolio/';
								break;
						}
						
						$args = [
							'post_type'      => 'portfolio',
							'numberposts' 	 => 6,
							'posts_per_page' => 6,
							'portfolio-cat'  => $portfolio_cat
						];
						
						$query = new WP_Query( $args );
						
						while( $query->have_posts() ) : $query->the_post(); ?>
							<div class="col-md-4 mb-5">
								<a onclick="portfolioGalleryOpen( 'portfolio-gallery-<?php echo get_the_ID(); ?>' )">
									<div class="approximation project-container-2 rounded">
										<img src="<?php echo get_post_meta( get_the_ID(), '_img-1' )[0]; ?>" class="img-fluid" alt="<?php echo get_the_title(); ?>" loading="lazy">
										<div class="card-wrapper project-container-2-footer">
                                            <div class="row">
                                                <div class="col-6" style="width: auto;">
                                                    <h3 class="project-container-2-title"><?php echo get_the_title(); ?></h3>		
                                                </div>
                                            </div>
										</div>
									</div>
								</a>
							</div>
						<?php endwhile;
						
						wp_reset_postdata();
					?>
				</div>
				<a href="<?php echo $portfolio_link; ?>" class="btn btn-lg btn-corporate-color-1" style="margin-top: 12px;">Смотреть еще</a>
			</div>
		</div>
	</div>
</section>
<!-- END SECTION PORTFOLIO -->

<!-- SECTION PORTFOLIO GALLERY -->
<div id="portfolioGalleryWrapper" style="display: none;">
	<?php
		$obj = get_queried_object();
		$portfolio_cat = $obj->name;
		
		switch ( $portfolio_cat ) {
			case 'Кухни':
				$portfolio_cat = '01-кухни';
				break;
			case 'Шкафы':
				$portfolio_cat = '02-шкафы';
				break;
			case 'Корпусная мебель':
				$portfolio_cat = ['03-столы', '04-тумбы', '05-разное', ];
				break;
			case 'product':
				$portfolio_cat = ['01-кухни', '02-шкафы', '03-столы', '04-тумбы', '05-разное', ];
				break;
		}
		
		$args = [
			'post_type'      => 'portfolio',
			'numberposts' 	 => 6,
			'posts_per_page' => 6,
			'portfolio-cat'  => $portfolio_cat
		];
		
		$query = new WP_Query( $args );
		
		while( $query->have_posts() ) : $query->the_post(); ?>
			<div id="portfolio-gallery-<?php echo get_the_ID(); ?>" class="carousel slide" data-bs-ride="false" data-bs-interval="false" style="display: none; position: fixed; top: 0; height: 100%; width: 100%; z-index: 9999;">
				
				<div class="carousel-indicators">
					<?php
						$count_2 = 0;
						for ( $i=1; $i<=9; $i++ ) {
							if ( get_post_meta( get_the_ID(), '_img-'.$i ) ) {
								if ( $count_2 == 0 ) { ?>
									
									<button id="ind-<?php echo get_the_ID(); ?>-<?php echo $count_2; ?>" type="button" data-bs-target="#portfolio-gallery-<?php echo get_the_ID(); ?>" data-bs-slide-to="<?php echo $count_2; ?>" aria-label="Slide 3" class="active" aria-current="true"></button>
									
								<?php $count_2 = $count_2 + 1; } else { ?>
									
									<button id="ind-<?php echo get_the_ID(); ?>-<?php echo $count_2; ?>" type="button" data-bs-target="#portfolio-gallery-<?php echo get_the_ID(); ?>" data-bs-slide-to="<?php echo $count_2; ?>" aria-label="Slide 3"></button>
									
								<?php $count_2 = $count_2 + 1; }
							}
						}
					?>
				</div>
				<div class="carousel-inner h-100">
					<?php
						$count_2 = 0;
						for ( $i=1; $i<=9; $i++ ) {
							if ( get_post_meta(get_the_ID(), '_img-'.$i ) ) { ?>
								<div id="img-<?php echo get_the_ID(); ?>-<?php echo $count_2; ?>" class="carousel-item h-100 <?php if ( $i == 1 ) echo ' active'; ?>" data-bs-interval="999999999">
									<div class="row align-items-center h-100">
										<div class="col text-center">
											<img src="<?php echo get_post_meta(get_the_ID(), '_img-'.$i )[0]; ?>" class="img-fluid" style="max-width: 90vw; max-height: 90vh;" alt="...">
										</div>
									</div>
								</div>
							<?php $count_2 = $count_2 + 1; }
						}
					?>
				</div>
				
				<button class="carousel-control-prev" type="button" data-bs-target="#portfolio-gallery-<?php echo get_the_ID(); ?>" data-bs-slide="prev">
					<span class="carousel-control-prev-icon" aria-hidden="true"></span>
					<span class="visually-hidden">Previous</span>
				</button>
				<button class="carousel-control-next" type="button" data-bs-target="#portfolio-gallery-<?php echo get_the_ID(); ?>" data-bs-slide="next">
					<span class="carousel-control-next-icon" aria-hidden="true"></span>
					<span class="visually-hidden">Next</span>
				</button>
			</div>
		<?php endwhile;
		
		wp_reset_postdata();
	?>
	
	<button  type="button" onClick="portfolioGalleryClose();" class="btn-close btn-close-white" style="position: fixed; top: 25px; right: 25px; z-index: 99999" aria-label="Close"></button>
</div>
<!-- END SECTION PORTFOLIO GALLERY -->

<!-- SECTION PORTFOLIO SCRIPT -->
<script>
	function portfolioGalleryOpen( gal ) {
		var gallery = gal; // Получаем ID галереи

		// Открываем обертку галереи
		document.getElementById( "portfolioGalleryWrapper" ).style.display = "block";

		// Открываем галерею
		document.getElementById( gallery ).style.display = "block";
	}

	function portfolioGalleryClose() {
		// Закрываем обертку галереи
		document.getElementById( "portfolioGalleryWrapper" ).style.display = "none";
		// Закрываем галерею
		<?php	
			$obj = get_queried_object();
		$portfolio_cat = $obj->name;
		
		switch ( $portfolio_cat ) {
			case 'Кухни':
				$portfolio_cat = '01-кухни';
				break;
			case 'Шкафы':
				$portfolio_cat = '02-шкафы';
				break;
			case 'Корпусная мебель':
				$portfolio_cat = ['03-столы', '04-тумбы', '05-разное', ];
				break;
			case 'product':
				$portfolio_cat = ['01-кухни', '02-шкафы', '03-столы', '04-тумбы', '05-разное', ];
				break;
		}
		
		$args = [
			'post_type'      => 'portfolio',
			'numberposts' 	 => 6,
			'posts_per_page' => 6,
			'portfolio-cat'  => $portfolio_cat
		];
		
		$query = new WP_Query( $args );
			
			while( $query->have_posts() ) : $query->the_post(); ?>
				document.getElementById( 'portfolio-gallery-<?php echo get_the_ID(); ?>' ).style.display = "none";
			<?php endwhile;
			
			wp_reset_postdata();
		?>
	}
</script>
<!-- END SECTION PORTFOLIO SCRIPT -->



<!-- Advantages -->
<section class="advantages bg-white py-5">
	<div class="container">
		<div class="row">
			<div class="col text-center">
				<h2 class="mb-3">Преимущества покупки мебели у нас</h2>
				<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/section-title-dec.svg" class="mb-5">
				<div class="row text-start">
					<div class="col-md-6 mb-5">
						<div class="row">
							<div class="col-2 text-center">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/advantage-1.svg" class="img-fluid">
							</div>
							<div class="col-10">
								<h3>Собственное производство</h3>
								<p class="mb-0">Приобретайте напрямую у производителя с опытом работы более 9 лет, без переплаты посредникам.</p>
							</div>
						</div>
					</div>
					<div class="col-md-6 mb-5">
						<div class="row">
							<div class="col-2 text-center">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/advantage-2.svg" class="img-fluid">
							</div>
							<div class="col-10">
								<h3>Замер с образцами материалов</h3>
								<p class="mb-0">Замерщик приезжает, производит замер и делает расчет стоимости. Заказчик оплачивает выезд замерщика в размере 2000 руб, 
									и если заключается договор, то тогда замер бесплатный и оплаченный выезд засчитывается в сумму предоплаты.</p>
							</div>
						</div>
					</div>
					<div class="col-md-6 mb-5">
						<div class="row">
							<div class="col-2 text-center">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/advantage-3.svg" class="img-fluid">
							</div>
							<div class="col-10">
								<h3>Максимальная гарантия в России</h3>
								<p class="mb-0">Мы даем 2 года гарантии.</p>
							</div>
						</div>
					</div>
					<div class="col-md-6 mb-5">
						<div class="row">
							<div class="col-2 text-center">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/advantage-4.svg" class="img-fluid">
							</div>
							<div class="col-10">
								<h3>Доставляем и устанавливаем</h3>
								<p class="mb-0">Установка "под ключ". Самовывоз г.о. Мытищи. Доставка по Москве и МО.</p>
							</div>
						</div>
					</div>
					<!--div class="col-md-6 mb-5">
						<div class="row">
							<div class="col-2 text-center">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/advantage-5.svg" class="img-fluid">
							</div>
							<div class="col-10">
								<h3>Рассрочка 0%</h3>
								<p class="mb-0">Благодаря собственному производству предлагаем беспроцентную рассрочку на 12 месяцев.</p>
							</div>
						</div>
					</div-->
					<div class="col-md-6 mb-5">
						<div class="row">
							<div class="col-2 text-center">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/advantage-6.svg" class="img-fluid">
							</div>
							<div class="col-10">
								<h3>Удобная оплата</h3>
								<ul class="mb-0 text-corporate-color-1 ps-0" style="">
									<li style="line-height: 24px;"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/menu-point.svg" class="me-2">Банковской картой на замере (по банковскому терминалу)</li>
									<li style="line-height: 24px;"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/menu-point.svg" class="me-2">Наличными </li>
									<li style="line-height: 24px;"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/menu-point.svg" class="me-2">Онлайн</li>
									<li style="line-height: 24px;"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/menu-point.svg" class="me-2">Безналичный расчет</li>
								</ul>
							</div>
						</div>
					</div>
					<!--div class="col-md-6 mb-5 mb-md-0">
						<div class="row">
							<div class="col-2 text-center">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/advantage-7.svg" class="img-fluid">
							</div>
							<div class="col-10">
								<h3>Большой выбор готовой продукции и материалов</h3>
								<p class="mb-0">Более 900 готовых изделий, декоров и фасадов.</p>
							</div>
						</div>
					</div-->
					<!--div class="col-md-6 mb-0">
						<div class="row">
							<div class="col-2 text-center">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/advantage-8.svg" class="img-fluid">
							</div>
							<div class="col-10">
								<h3>Регулярные акции и подарки</h3>
								<p class="mb-0">Регулярно проводим акции, делаем существенные скидки, дарим подарки.</p>
							</div>
						</div>
					</div-->
				</div>
			</div>
		</div>
	</div>
</section>
<!-- /Advantages -->


<!-- Quiz section -->
<div id="quiz-sp" class="scroll-points"></div>
<section id="quiz" class="bg-light py-5">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col">
			<?php
				$obj = get_queried_object();
				$cat_name = $obj->name;
				//echo $cat_name;
				/**/
				if ( $cat_name == 'Кухни' ) { ?>
				<h2 class="text-center mb-3">Ответьте на 6 вопросов ниже<br>и узнайте предварительную стоимость Вашей кухни</h2>
				<div class="title-line mb-5"></div>
				<div class="row justify-content-center">

					<!-- ВОПРОСЫ ПО КУХНЯМ -->
					<div class="col-12" id="2-1">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">1/6</span>Какая планировка кухни Вам нужна?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-1-1">
									<input type="radio" id="answer-2-1-1" name="quostion-2-1" class="checkbox" value="Прямая">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Эскиз планировки прямой кухни с мойкой и варочной панелью в один ряд вдоль стены" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-1-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Прямая</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-1-2">
									<input type="radio" id="answer-2-1-2" name="quostion-2-1" class="checkbox" value="Угловая">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Эскиз планировки угловой кухни с закруглённым углом, мойкой и варочной панелью" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-1-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Угловая</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-1-3">
									<input type="radio" id="answer-2-1-3" name="quostion-2-1" class="checkbox" value="П-образная">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Эскиз планировки П-образной кухни с мойкой и варочной панелью" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-1-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">П-образная</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-1-4">
									<input type="radio" id="answer-2-1-4" name="quostion-2-1" class="checkbox" value="С островком">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Эскиз планировки кухни Г-образной формы с островом посередине" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-1-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">С островком</h3>
							</div>
							<!--div class="col-2">
								<label class="option_item mb-3" for="answer-2-1-5">
									<input type="radio" id="answer-2-1-5" name="quostion-2-1" class="checkbox" value="Пока не знаю">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-1-5.jpg" style="width: 100%;">
									</div>
								</label>
								<h3>Пока не знаю</h3>
							</div-->
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '2-1' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '2-1' );">
							</div>
						</div>
					</div>
					
					<!-- Один размер -->
					<div class="col-md-6" id="3-1-1" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">2/6</span>Укажите размеры</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-md-4">
								<label for="answer-3-1-1" class="form-label">Длинна 1, см</label>
								<input type="text" class="form-control" id="answer-3-1-1-1" name="quostion-3-1-1">
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '3-1-1' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '3-1-1' );">
							</div>
						</div>
					</div>
					
					<!-- Два размера -->
					<div class="col-md-6" id="3-1-2" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">2/6</span>Укажите размеры</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-md-4">
								<label for="answer-3-1-1" class="form-label">Длинна 1, см</label>
								<input type="text" class="form-control" id="answer-3-1-1-2" name="quostion-3-1-2">
							</div>
							<div class="col-md-4">
								<label for="answer-3-1-2" class="form-label">Длинна 2, см</label>
								<input type="text" class="form-control" id="answer-3-1-2-2" name="quostion-3-1-2">
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '3-1-2' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '3-1-2' );">
							</div>
						</div>
					</div>
					
					<!-- Три размера -->
					<div class="col-md-6" id="3-1-3" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">2/6</span>Укажите размеры</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-md-4">
								<label for="answer-3-1-1" class="form-label">Длинна 1, см</label>
								<input type="text" class="form-control" id="answer-3-1-1-3" name="quostion-3-1-2">
							</div>
							<div class="col-md-4">
								<label for="answer-3-1-2" class="form-label">Длинна 2, см</label>
								<input type="text" class="form-control" id="answer-3-1-2-3" name="quostion-3-1-2">
							</div>
							<div class="col-md-4">
								<label for="answer-3-1-3" class="form-label">Длинна 3, см</label>
								<input type="text" class="form-control" id="answer-3-1-3-3" name="quostion-3-1-2">
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '3-1-3' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '3-1-3' );">
							</div>
						</div>
					</div>
					
					<!-- Четыре размера -->
					<div class="col-md-6" id="3-1-4" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">2/6</span>Укажите размеры в сантиметрах</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-md-3">
								<label for="answer-3-1-1" class="form-label">Длинна 1</label>
								<input type="text" class="form-control" id="answer-3-1-1-4" name="quostion-3-1-2">
							</div>
							<div class="col-md-3">
								<label for="answer-3-1-2" class="form-label">Длинна 2</label>
								<input type="text" class="form-control" id="answer-3-1-2-4" name="quostion-3-1-2">
							</div>
							<div class="col-md-3">
								<label for="answer-3-1-3" class="form-label">Длинна 3</label>
								<input type="text" class="form-control" id="answer-3-1-3-4" name="quostion-3-1-2">
							</div>
							<div class="col-md-3">
								<label for="answer-3-1-4" class="form-label">Длинна островка</label>
								<input type="text" class="form-control" id="answer-3-1-4-4" name="quostion-3-1-2">
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '3-1-4' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '3-1-4' );">
							</div>
						</div>
					</div>
					
					<!-- 4/7 -->
					<div class="col-12" id="4-1" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">3/6</span>Какой стиль кухни Вы рассматриваете?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-4-1-1">
									<input type="radio" id="answer-4-1-1" name="quostion-4-1" class="checkbox" value="Современный">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Кухня с островом, тёмной каменной столешницей, серо-бежевыми фасадами и тремя подвесными светильниками" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/4-1-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Современный</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-4-1-2">
									<input type="radio" id="answer-4-1-2" name="quostion-4-1" class="checkbox" value="Классический">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Классическая кухня в светлых кремовых тонах с резными фасадами, островом и тёмной столешницей" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/4-1-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Классический</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-4-1-3">
									<input type="radio" id="answer-4-1-3" name="quostion-4-1" class="checkbox" value="Лофт">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Кухня в стиле лофт с фасадами под тёмное дерево, кирпичной стеной и двумя встроенными духовыми шкафами" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/4-1-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Лофт</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-4-1-4">
									<input type="radio" id="answer-4-1-4" name="quostion-4-1" class="checkbox" value="Пока не знаю, нужна консультация">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Вариант ответа в квизе: пока не знаю, нужна консультация по кухне" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/4-1-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Пока не знаю, нужна консультация</h3>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '4-1' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '4-1' );">
							</div>
						</div>
					</div>
					
					<!-- 5/7 -->
					<div class="col-12" id="5-1" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">4/6</span>Какой материал фасада кухни Вы хотите?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-1-1">
									<input type="radio" id="answer-5-1-1" name="quostion-5-1" class="checkbox" value="ЛДСП/ЛМДФ">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловая кухня с классическими фасадами цвета орех, встроенным духовым шкафом и подсветкой фартука" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-1-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">ЛДСП/ЛМДФ</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-1-2">
									<input type="radio" id="answer-5-1-2" name="quostion-5-1" class="checkbox" value="Пленка">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловая кухня с полосатыми фасадами под зебрано, тёмным фартуком и встроенным духовым шкафом" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-1-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Пленка</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-1-3">
									<input type="radio" id="answer-5-1-3" name="quostion-5-1" class="checkbox" value="Эмаль">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловая кухня с бежевыми глянцевыми фасадами, тёмной столешницей и встроенной техникой в колонне" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-1-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Эмаль</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-1-4">
									<input type="radio" id="answer-5-1-4" name="quostion-5-1" class="checkbox" value="Пластик">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловая кухня с чёрными глянцевыми нижними и красными верхними фасадами в алюминиевых рамках" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-1-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Пластик</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-1-5">
									<input type="radio" id="answer-5-1-5" name="quostion-5-1" class="checkbox" value="Массив">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловая кухня из массива дерева с классическими фасадами, витринами и светлой столешницей" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-1-5.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Массив</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-1-6">
									<input type="radio" id="answer-5-1-6" name="quostion-5-1" class="checkbox" value="Пока не знаю, нужна консультация">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Вариант ответа в квизе: пока не знаю, нужна консультация по кухне" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-1-6.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Пока не знаю, нужна консультация</h3>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '5-1' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '5-1' );">
							</div>
						</div>
					</div>
					
					<!-- 6/7 -->
					<div class="col-12" id="6-1" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">5/6</span>Какой подарок Вы хотите получить в случае заказа?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-6-1-1">
									<input type="radio" id="answer-6-1-1" name="quostion-6-1" class="checkbox" value="Скидка 10%">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловая кухня с бордовыми глянцевыми нижними фасадами, белыми верхними и угловыми открытыми полками" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-1-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Скидка 10%</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-6-1-2">
									<input type="radio" id="answer-6-1-2" name="quostion-6-1" class="checkbox" value="Беспроцентная рассрочка на 6 месяцев">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Баннер Рассрочка 0 на фоне кухонного гарнитура с серыми фасадами и открытыми полками" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-1-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Беспроцентная рассрочка на 6 месяцев</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-6-1-3">
									<input type="radio" id="answer-6-1-3" name="quostion-6-1" class="checkbox" value="Скидка 15% на заказ шкафа в теченее года">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с чёрными стёклами и вставками под дерево, четыре двери, вид по центру" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-1-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Скидка 15% на заказ шкафа в теченее года</h3>
							</div>
							<!--div class="col-2">
								<label class="option_item mb-3" for="answer-6-1-4">
									<input type="radio" id="answer-6-1-4" name="quostion-6-1" class="checkbox" value="С островком">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с чёрными стёклами и вставками под дерево, четыре двери, вид по центру" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-1-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3>Пластик</h3>
							</div-->
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '6-1' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '6-1' );">
							</div>
						</div>
					</div>
					
					<!-- 7/1 -->
					<div class="col-md-6" id="7-1" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">6/6</span>Введите Ваши контакты</h3>
						<form method="post" action="<?php echo get_stylesheet_directory_uri(); ?>/mails/get_calculate_kitchen.php">
							<div class="row justify-content-center">
								<div class="col-md-4">
									<label for="exampleFormControlInput1" class="form-label">Ваше имя</label>
									<input type="text" class="form-control" id="exampleFormControlInput1" name="name">
								</div>
								<div class="col-md-4">
									<label for="exampleFormControlInput2" class="form-label">Ваш телефон</label>
									<input type="text" class="form-control telMask" id="exampleFormControlInput2" name="phone">
								</div>
							</div>
							<div class="row">
								<div class="col text-center" style="margin-top: 45px;">
									<input type="hidden" id="answer1-1" name="answer1">
									<input type="hidden" id="answer2-1" name="answer2">
									<input type="hidden" id="answer3-1-1" name="answer3-1">
									<input type="hidden" id="answer3-1-2" name="answer3-2">
									<input type="hidden" id="answer3-1-3" name="answer3-3">
									<input type="hidden" id="answer3-1-4" name="answer3-4">
									<input type="hidden" id="answer4-1" name="answer4">
									<input type="hidden" id="answer5-1" name="answer5">
									<input type="hidden" id="answer6-1" name="answer6">
									<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '7-1' );">
									
									<input type="hidden" id="g-recaptcha-response-calculate-kitchen-price" name="g-recaptcha-response">
									<input type="submit" class="btn btn-corporate-color-1" value="Отправить">

									<div class="form-check mt-3">
										<input class="form-check-input" type="checkbox" id="gridCheck-3" checked>
										<label class="form-check-label" for="gridCheck-3">
											<p class="mb-0"><small>Даю согласие на обработку персональных данных. Подробнее об обработке персональных данных в <a href="<?php echo get_stylesheet_directory_uri(); ?>/docs/Privacy-Policy.pdf" target="_blank">Политике конфиденциальности.</a></small></p>
										</label>
									</div>		
								</div>
							</div>
						</form>
					</div>
					<!-- /ВОПРОСЫ ПО КУХНЯМ -->						
				</div>
				
				<?php } else if ( $cat_name == 'Шкафы' ) { ?>
					<!-- Расчет любой мебели -->
				<h2 class="text-center mb-3">Ответьте на 6 вопросов ниже<br>и узнайте предварительную стоимость Вашего шкафа</h2>
				<div class="title-line mb-5"></div>
				<div class="row justify-content-center">
					<!-- ВОПРОСЫ ПО ШКАФАМ -->
					<div class="col-12" id="2-2">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">2/7</span>Какой тип шкафа Вам нужен?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-2-1">
									<input type="radio" id="answer-2-2-1" name="quostion-2-2" class="checkbox" value="Корпусный">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с бежевыми матовыми и зеркальными бронзовыми вставками в светлой спальне" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-2-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Корпусный</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-2-2">
									<input type="radio" id="answer-2-2-2" name="quostion-2-2" class="checkbox" value="Встроенный">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе на всю стену с тёмными стёклами и вставками под полосатое дерево, четыре двери" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-2-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Встроенный</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-2-3">
									<input type="radio" id="answer-2-2-3" name="quostion-2-2" class="checkbox" value="Угловой">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловой шкаф с тёмными раздвижными дверями и открытыми угловыми полками по бокам" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-2-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Угловой</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-2-4">
									<input type="radio" id="answer-2-2-4" name="quostion-2-2" class="checkbox" value="Радиусный">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Радиусный шкаф-купе с изогнутыми дверями и горизонтальными полосами в прихожей" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-2-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Радиусный</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-2-5">
									<input type="radio" id="answer-2-2-5" name="quostion-2-2" class="checkbox" value="Гардеробный">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловая гардеробная с открытыми полками, штангами для одежды и выдвижными ящиками" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-2-5.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Гардеробный</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-2-6">
									<input type="radio" id="answer-2-2-6" name="quostion-2-2" class="checkbox" value="Пока не знаю">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Вариант ответа в квизе: пока не знаю, нужна консультация по кухне" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-2-6.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Пока не знаю</h3>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '2-2' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '2-2' );">
							</div>
						</div>
					</div>
					
					<div class="col-12" id="3-2" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">3/7</span>Какой материал фасада шкафа Вы хотите?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-3-2-1">
									<input type="radio" id="answer-3-2-1" name="quostion-3-2" class="checkbox" value="ЛДСП">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с тремя светлыми дверями под выбеленное дерево в интерьере с тёмной стеной" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/3-2-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">ЛДСП</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-3-2-2">
									<input type="radio" id="answer-3-2-2" name="quostion-3-2" class="checkbox" value="Пескоструй">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе на всю стену с зеркальными дверями и матовым цветочным узором пескоструя в спальне" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/3-2-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Пескоструй</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-3-2-3">
									<input type="radio" id="answer-3-2-3" name="quostion-3-2" class="checkbox" value="Зеркало">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Зеркальный шкаф-купе во всю стену с тёмным зеркалом, отражающим гостиную" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/3-2-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Зеркало</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-3-2-4">
									<input type="radio" id="answer-3-2-4" name="quostion-3-2" class="checkbox" value="Фотопечать">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с фотопечатью Парижа и Эйфелевой башни на дверях и открытыми угловыми полками" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/3-2-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Фотопечать</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-3-2-5">
									<input type="radio" id="answer-3-2-5" name="quostion-3-2" class="checkbox" value="Комбинированный">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Белый шкаф-купе с зеркальными вставками и горизонтальными профилями в светлой комнате" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/3-2-5.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Комбинированный</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-3-2-6">
									<input type="radio" id="answer-3-2-6" name="quostion-3-2" class="checkbox" value="Пока не знаю">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Вариант ответа в квизе: пока не знаю, нужна консультация по кухне" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/3-2-6.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Пока не знаю, нужна консультация</h3>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '3-2' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '3-2' );">
							</div>
						</div>
					</div>
					
					<div class="col-12" id="4-2" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">4/7</span>Какая ориентировочная ширина шкафа планируется?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-1">
									<input type="radio" id="answer-4-2-1" name="quostion-4-2" class="checkbox" value="1">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">1</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-2">
									<input type="radio" id="answer-4-2-2" name="quostion-4-2" class="checkbox" value="1,5">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">1,5</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-3">
									<input type="radio" id="answer-4-2-3" name="quostion-4-2" class="checkbox" value="2">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">2</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-4">
									<input type="radio" id="answer-4-2-4" name="quostion-4-2" class="checkbox" value="2,5">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">2,5</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-5">
									<input type="radio" id="answer-4-2-5" name="quostion-4-2" class="checkbox" value="3">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">3</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-6">
									<input type="radio" id="answer-4-2-6" name="quostion-4-2" class="checkbox" value="3,5">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">3,5</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-7">
									<input type="radio" id="answer-4-2-7" name="quostion-4-2" class="checkbox" value="4">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">4</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-8">
									<input type="radio" id="answer-4-2-8" name="quostion-4-2" class="checkbox" value="4,5">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">4,5</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-9">
									<input type="radio" id="answer-4-2-9" name="quostion-4-2" class="checkbox" value="5">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">5</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-10">
									<input type="radio" id="answer-4-2-10" name="quostion-4-2" class="checkbox" value=">5">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">>5</h3>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '4-2' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '4-2' );">
							</div>
						</div>
					</div>
					
					<div class="col-12" id="5-2" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">5/7</span>Какое количество дверей Вы предполагаете?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-2-1">
									<input type="radio" id="answer-5-2-1" name="quostion-5-2" class="checkbox" value="1 дверь">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Двухдверный шкаф-пенал цвета венге с двумя выдвижными ящиками внизу у светлой стены" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-2-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">1 дверь</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-2-2">
									<input type="radio" id="answer-5-2-2" name="quostion-5-2" class="checkbox" value="2 двери">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с двумя дверями в чёрной раме со вставками из бежевой ткани и зеркальными секциями" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-2-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">2 двери</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-2-3">
									<input type="radio" id="answer-5-2-3" name="quostion-5-2" class="checkbox" value="3 двери">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Трёхдверный шкаф-купе под светлое дерево, вид сбоку в интерьере с тёмной панелью" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-2-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">3 двери</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-2-4">
									<input type="radio" id="answer-5-2-4" name="quostion-5-2" class="checkbox" value="4 двери">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с четырьмя дверями, чёрными стёклами и вставками под полосатое дерево, широкий ракурс" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-2-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">4 двери</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-2-5">
									<input type="radio" id="answer-5-2-5" name="quostion-5-2" class="checkbox" value="5 дверей">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Распашной шкаф для спальни с белыми глянцевыми дверями, зеркалом и комодом в центре" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-2-5.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">5 дверей</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-2-6">
									<input type="radio" id="answer-5-2-6" name="quostion-5-2" class="checkbox" value="Более 5 дверей">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Распашной шкаф для спальни с тёмными зеркальными дверями и фасадами под дерево с рисунком" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-2-6.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Более 5 дверей</h3>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '5-2' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '5-2' );">
							</div>
						</div>
					</div>
					
					<div class="col-12" id="6-2" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">6/7</span>Какой подарок Вы хотите получить в случае заказа?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-6-2-1">
									<input type="radio" id="answer-6-2-1" name="quostion-6-2" class="checkbox" value="Скидка 15%">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Баннер Скидка 15 процентов на распашной шкаф со светлыми и зеркальными фасадами" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-2-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Скидка 15%</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-6-2-2">
									<input type="radio" id="answer-6-2-2" name="quostion-6-2" class="checkbox" value="Беспроцентная рассрочка на 6 месяцев">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Баннер Рассрочка на 6 месяцев под 0 процентов на шкаф-купе с чёрной рамой и зеркальными вставками" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-2-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Беспроцентная рассрочка на 6 месяцев</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-6-2-3">
									<input type="radio" id="answer-6-2-3" name="quostion-6-2" class="checkbox" value="Бесплатная доставка и установка">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Баннер Доставка и установка бесплатно: мастера собирают шкаф в комнате" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-2-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Бесплатная доставка и установка</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-6-2-4">
									<input type="radio" id="answer-6-2-4" name="quostion-6-2" class="checkbox" value="Скидка 10% на заказ кухни в теченее года">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Баннер Скидка 10 процентов на заказ кухни, кухня с фасадами под тёмное дерево и обеденным столом" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-2-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Скидка 10% на заказ кухни в теченее года</h3>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '6-2' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '6-2' );">
							</div>
						</div>
					</div>
					
					<div class="col-md-6" id="7-2" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">7/7</span>Введите Ваши контакты</h3>
						<form method="post" action="<?php echo get_stylesheet_directory_uri(); ?>/mails/get_calculate_closet.php">
							<div class="row justify-content-center">
								<div class="col-md-4">
									<label for="exampleFormControlInput1" class="form-label">Ваше имя</label>
									<input type="text" class="form-control" id="exampleFormControlInput1" name="name">
								</div>
								<div class="col-md-4">
									<label for="exampleFormControlInput2" class="form-label">Ваш телефон</label>
									<input type="text" class="form-control telMask" id="exampleFormControlInput2" name="phone" required>
								</div>
							</div>
							<div class="row">
								<div class="col text-center" style="margin-top: 45px;">
									<input type="hidden" id="answer1-2" name="answer1">
									<input type="hidden" id="answer2-2" name="answer2">
									<input type="hidden" id="answer3-2" name="answer3">
									<input type="hidden" id="answer4-2" name="answer4">
									<input type="hidden" id="answer5-2" name="answer5">
									<input type="hidden" id="answer6-2" name="answer6">
									<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '7-2' );">
									
									<input type="hidden" id="g-recaptcha-response-calculate-closet-price" name="g-recaptcha-response">
									<input type="submit" class="btn btn-corporate-color-1" value="Отправить">

									<div class="form-check mt-3">
										<input class="form-check-input" type="checkbox" id="gridCheck-4" checked>
										<label class="form-check-label" for="gridCheck-4">
											<p class="mb-0"><small>Даю согласие на обработку персональных данных. Подробнее об обработке персональных данных в <a href="<?php echo get_stylesheet_directory_uri(); ?>/docs/Privacy-Policy.pdf" target="_blank">Политике конфиденциальности.</a></small></p>
										</label>
									</div>		
								</div>
							</div>
						</form>
					</div><!-- /ВОПРОСЫ ПО ШКАФАМ -->
				</div><!-- /Расчет шкафа -->
				
				<?php } else { ?>
		
				<!-- Расчет любой мебели -->
				<h2 class="text-center mb-3">Ответьте на несколько вопросов ниже<br>и узнайте предварительную стоимость Вашей мебели</h2>
				<div class="title-line mb-5"></div>
				<div class="row justify-content-center">
			
					<!--  ПЕРВЫЙ ОБЩИЙ ВОПРОС -->
					<div class="col-12" id="1">
						<h3 class="text-center mb-5"><!--span class="me-2" style="color: #A5A5A5;">1/7</span-->Какая мебель Вас интересует?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-1-1">
									<input type="radio" id="answer-1-1" name="quostion-1" class="checkbox" value="Кухня">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Прямая кухня с белыми глянцевыми нижними ящиками и верхними шкафами под светлое дерево" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/1-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Кухня</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-1-2">
									<input type="radio" id="answer-1-2" name="quostion-1" class="checkbox" value="Шкаф или гардеробная">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с чёрными стёклами и вставками под дерево в тёмном профиле в интерьере" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/1-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Шкаф или гардеробная</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-1-3">
									<input type="radio" id="answer-1-3" name="quostion-1" class="checkbox" value="Другая корпусная мебель">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Стенка в гостиную с белыми глянцевыми фасадами, стеклянными витринами с подсветкой и тумбой под ТВ" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/1-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Другая корпусная мебель</h3>
							</div>
						</div>
						<div class="row">
							<div class="col text-center">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" style="width: 175px;" onclick="nextQuostion( '1' );">
							</div>
						</div>
					</div>
					<!--  /ПЕРВЫЙ ОБЩИЙ ВОПРОС -->
					
					
					<!-- ВОПРОСЫ ПО КУХНЯМ -->
					<div class="col-12" id="2-1" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">2/7</span>Какая планировка кухни Вам нужна?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-1-1">
									<input type="radio" id="answer-2-1-1" name="quostion-2-1" class="checkbox" value="Прямая">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Эскиз планировки прямой кухни с мойкой и варочной панелью в один ряд вдоль стены" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-1-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Прямая</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-1-2">
									<input type="radio" id="answer-2-1-2" name="quostion-2-1" class="checkbox" value="Угловая">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Эскиз планировки угловой кухни с закруглённым углом, мойкой и варочной панелью" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-1-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Угловая</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-1-3">
									<input type="radio" id="answer-2-1-3" name="quostion-2-1" class="checkbox" value="П-образная">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Эскиз планировки П-образной кухни с мойкой и варочной панелью" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-1-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">П-образная</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-1-4">
									<input type="radio" id="answer-2-1-4" name="quostion-2-1" class="checkbox" value="С островком">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Эскиз планировки кухни Г-образной формы с островом посередине" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-1-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">С островком</h3>
							</div>
							<!--div class="col-2">
								<label class="option_item mb-3" for="answer-2-1-5">
									<input type="radio" id="answer-2-1-5" name="quostion-2-1" class="checkbox" value="Пока не знаю">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-1-5.jpg" style="width: 100%;">
									</div>
								</label>
								<h3>Пока не знаю</h3>
							</div-->
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '2-1' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '2-1' );">
							</div>
						</div>
					</div>
					
					<!-- Один размер -->
					<div class="col-md-6" id="3-1-1" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">3/7</span>Укажите размеры</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-md-4">
								<label for="answer-3-1-1" class="form-label">Длинна 1, см</label>
								<input type="text" class="form-control" id="answer-3-1-1-1" name="quostion-3-1-1">
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '3-1-1' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '3-1-1' );">
							</div>
						</div>
					</div>
					
					<!-- Два размера -->
					<div class="col-md-6" id="3-1-2" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">3/7</span>Укажите размеры</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-md-4">
								<label for="answer-3-1-1" class="form-label">Длинна 1, см</label>
								<input type="text" class="form-control" id="answer-3-1-1-2" name="quostion-3-1-2">
							</div>
							<div class="col-md-4">
								<label for="answer-3-1-2" class="form-label">Длинна 2, см</label>
								<input type="text" class="form-control" id="answer-3-1-2-2" name="quostion-3-1-2">
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '3-1-2' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '3-1-2' );">
							</div>
						</div>
					</div>
					
					<!-- Три размера -->
					<div class="col-md-6" id="3-1-3" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">3/7</span>Укажите размеры</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-md-4">
								<label for="answer-3-1-1" class="form-label">Длинна 1, см</label>
								<input type="text" class="form-control" id="answer-3-1-1-3" name="quostion-3-1-2">
							</div>
							<div class="col-md-4">
								<label for="answer-3-1-2" class="form-label">Длинна 2, см</label>
								<input type="text" class="form-control" id="answer-3-1-2-3" name="quostion-3-1-2">
							</div>
							<div class="col-md-4">
								<label for="answer-3-1-3" class="form-label">Длинна 3, см</label>
								<input type="text" class="form-control" id="answer-3-1-3-3" name="quostion-3-1-2">
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '3-1-3' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '3-1-3' );">
							</div>
						</div>
					</div>
					
					<!-- Четыре размера -->
					<div class="col-md-6" id="3-1-4" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">3/7</span>Укажите размеры в сантиметрах</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-md-3">
								<label for="answer-3-1-1" class="form-label">Длинна 1</label>
								<input type="text" class="form-control" id="answer-3-1-1-4" name="quostion-3-1-2">
							</div>
							<div class="col-md-3">
								<label for="answer-3-1-2" class="form-label">Длинна 2</label>
								<input type="text" class="form-control" id="answer-3-1-2-4" name="quostion-3-1-2">
							</div>
							<div class="col-md-3">
								<label for="answer-3-1-3" class="form-label">Длинна 3</label>
								<input type="text" class="form-control" id="answer-3-1-3-4" name="quostion-3-1-2">
							</div>
							<div class="col-md-3">
								<label for="answer-3-1-4" class="form-label">Длинна островка</label>
								<input type="text" class="form-control" id="answer-3-1-4-4" name="quostion-3-1-2">
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '3-1-4' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '3-1-4' );">
							</div>
						</div>
					</div>
					
					<!-- 4/7 -->
					<div class="col-12" id="4-1" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">4/7</span>Какой стиль кухни Вы рассматриваете?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-4-1-1">
									<input type="radio" id="answer-4-1-1" name="quostion-4-1" class="checkbox" value="Современный">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Кухня с островом, тёмной каменной столешницей, серо-бежевыми фасадами и тремя подвесными светильниками" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/4-1-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Современный</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-4-1-2">
									<input type="radio" id="answer-4-1-2" name="quostion-4-1" class="checkbox" value="Классический">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Классическая кухня в светлых кремовых тонах с резными фасадами, островом и тёмной столешницей" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/4-1-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Классический</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-4-1-3">
									<input type="radio" id="answer-4-1-3" name="quostion-4-1" class="checkbox" value="Лофт">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Кухня в стиле лофт с фасадами под тёмное дерево, кирпичной стеной и двумя встроенными духовыми шкафами" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/4-1-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Лофт</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-4-1-4">
									<input type="radio" id="answer-4-1-4" name="quostion-4-1" class="checkbox" value="Пока не знаю, нужна консультация">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Вариант ответа в квизе: пока не знаю, нужна консультация по кухне" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/4-1-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Пока не знаю, нужна консультация</h3>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '4-1' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '4-1' );">
							</div>
						</div>
					</div>
					
					<!-- 5/7 -->
					<div class="col-12" id="5-1" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">5/7</span>Какой материал фасада кухни Вы хотите?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-1-1">
									<input type="radio" id="answer-5-1-1" name="quostion-5-1" class="checkbox" value="ЛДСП/ЛМДФ">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловая кухня с классическими фасадами цвета орех, встроенным духовым шкафом и подсветкой фартука" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-1-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">ЛДСП/ЛМДФ</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-1-2">
									<input type="radio" id="answer-5-1-2" name="quostion-5-1" class="checkbox" value="Пленка">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловая кухня с полосатыми фасадами под зебрано, тёмным фартуком и встроенным духовым шкафом" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-1-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Пленка</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-1-3">
									<input type="radio" id="answer-5-1-3" name="quostion-5-1" class="checkbox" value="Эмаль">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловая кухня с бежевыми глянцевыми фасадами, тёмной столешницей и встроенной техникой в колонне" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-1-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Эмаль</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-1-4">
									<input type="radio" id="answer-5-1-4" name="quostion-5-1" class="checkbox" value="Пластик">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловая кухня с чёрными глянцевыми нижними и красными верхними фасадами в алюминиевых рамках" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-1-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Пластик</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-1-5">
									<input type="radio" id="answer-5-1-5" name="quostion-5-1" class="checkbox" value="Массив">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловая кухня из массива дерева с классическими фасадами, витринами и светлой столешницей" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-1-5.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Массив</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-1-6">
									<input type="radio" id="answer-5-1-6" name="quostion-5-1" class="checkbox" value="Пока не знаю, нужна консультация">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Вариант ответа в квизе: пока не знаю, нужна консультация по кухне" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-1-6.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Пока не знаю, нужна консультация</h3>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '5-1' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '5-1' );">
							</div>
						</div>
					</div>
					
					<!-- 6/7 -->
					<div class="col-12" id="6-1" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">6/7</span>Какой подарок Вы хотите получить в случае заказа?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-6-1-1">
									<input type="radio" id="answer-6-1-1" name="quostion-6-1" class="checkbox" value="Скидка 10%">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловая кухня с бордовыми глянцевыми нижними фасадами, белыми верхними и угловыми открытыми полками" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-1-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Скидка 10%</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-6-1-2">
									<input type="radio" id="answer-6-1-2" name="quostion-6-1" class="checkbox" value="Беспроцентная рассрочка на 6 месяцев">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Баннер Рассрочка 0 на фоне кухонного гарнитура с серыми фасадами и открытыми полками" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-1-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Беспроцентная рассрочка на 6 месяцев</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-6-1-3">
									<input type="radio" id="answer-6-1-3" name="quostion-6-1" class="checkbox" value="Скидка 15% на заказ шкафа в теченее года">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с чёрными стёклами и вставками под дерево, четыре двери, вид по центру" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-1-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Скидка 15% на заказ шкафа в теченее года</h3>
							</div>
							<!--div class="col-2">
								<label class="option_item mb-3" for="answer-6-1-4">
									<input type="radio" id="answer-6-1-4" name="quostion-6-1" class="checkbox" value="С островком">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с чёрными стёклами и вставками под дерево, четыре двери, вид по центру" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-1-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3>Пластик</h3>
							</div-->
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '6-1' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '6-1' );">
							</div>
						</div>
					</div>
					
					<!-- 7/1 -->
					<div class="col-md-6" id="7-1" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">7/7</span>Введите Ваши контакты</h3>
						<form method="post" action="<?php echo get_stylesheet_directory_uri(); ?>/mails/get_calculate_kitchen.php">
							<div class="row justify-content-center">
								<div class="col-md-4">
									<label for="exampleFormControlInput1" class="form-label">Ваше имя</label>
									<input type="text" class="form-control" id="exampleFormControlInput1" name="name">
								</div>
								<div class="col-md-4">
									<label for="exampleFormControlInput2" class="form-label">Ваш телефон</label>
									<input type="text" class="form-control telMask" id="exampleFormControlInput2" name="phone">
								</div>
							</div>
							<div class="row">
								<div class="col text-center" style="margin-top: 45px;">
									<input type="hidden" id="answer1-1" name="answer1">
									<input type="hidden" id="answer2-1" name="answer2">
									<input type="hidden" id="answer3-1-1" name="answer3-1">
									<input type="hidden" id="answer3-1-2" name="answer3-2">
									<input type="hidden" id="answer3-1-3" name="answer3-3">
									<input type="hidden" id="answer3-1-4" name="answer3-4">
									<input type="hidden" id="answer4-1" name="answer4">
									<input type="hidden" id="answer5-1" name="answer5">
									<input type="hidden" id="answer6-1" name="answer6">
									<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '7-1' );">
									
									<input type="hidden" id="g-recaptcha-response-calculate-kitchen-price" name="g-recaptcha-response">
									<input type="submit" class="btn btn-corporate-color-1" value="Отправить">

									<div class="form-check mt-3">
										<input class="form-check-input" type="checkbox" id="gridCheck-5" checked>
										<label class="form-check-label" for="gridCheck-5">
											<p class="mb-0"><small>Даю согласие на обработку персональных данных. Подробнее об обработке персональных данных в <a href="<?php echo get_stylesheet_directory_uri(); ?>/docs/Privacy-Policy.pdf" target="_blank">Политике конфиденциальности.</a></small></p>
										</label>
									</div>		
								</div>
							</div>
						</form>
					</div>
					<!-- /ВОПРОСЫ ПО КУХНЯМ -->
					
					
					<!-- ВОПРОСЫ ПО ШКАФАМ -->
					<div class="col-12" id="2-2" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">2/7</span>Какой тип шкафа Вам нужен?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-2-1">
									<input type="radio" id="answer-2-2-1" name="quostion-2-2" class="checkbox" value="Корпусный">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с бежевыми матовыми и зеркальными бронзовыми вставками в светлой спальне" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-2-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Корпусный</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-2-2">
									<input type="radio" id="answer-2-2-2" name="quostion-2-2" class="checkbox" value="Встроенный">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе на всю стену с тёмными стёклами и вставками под полосатое дерево, четыре двери" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-2-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Встроенный</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-2-3">
									<input type="radio" id="answer-2-2-3" name="quostion-2-2" class="checkbox" value="Угловой">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловой шкаф с тёмными раздвижными дверями и открытыми угловыми полками по бокам" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-2-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Угловой</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-2-4">
									<input type="radio" id="answer-2-2-4" name="quostion-2-2" class="checkbox" value="Радиусный">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Радиусный шкаф-купе с изогнутыми дверями и горизонтальными полосами в прихожей" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-2-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Радиусный</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-2-5">
									<input type="radio" id="answer-2-2-5" name="quostion-2-2" class="checkbox" value="Гардеробный">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Угловая гардеробная с открытыми полками, штангами для одежды и выдвижными ящиками" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-2-5.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Гардеробный</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-2-2-6">
									<input type="radio" id="answer-2-2-6" name="quostion-2-2" class="checkbox" value="Пока не знаю">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Вариант ответа в квизе: пока не знаю, нужна консультация по кухне" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/2-2-6.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Пока не знаю</h3>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '2-2' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '2-2' );">
							</div>
						</div>
					</div>
					
					<div class="col-12" id="3-2" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">3/7</span>Какой материал фасада шкафа Вы хотите?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-3-2-1">
									<input type="radio" id="answer-3-2-1" name="quostion-3-2" class="checkbox" value="ЛДСП">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с тремя светлыми дверями под выбеленное дерево в интерьере с тёмной стеной" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/3-2-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">ЛДСП</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-3-2-2">
									<input type="radio" id="answer-3-2-2" name="quostion-3-2" class="checkbox" value="Пескоструй">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе на всю стену с зеркальными дверями и матовым цветочным узором пескоструя в спальне" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/3-2-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Пескоструй</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-3-2-3">
									<input type="radio" id="answer-3-2-3" name="quostion-3-2" class="checkbox" value="Зеркало">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Зеркальный шкаф-купе во всю стену с тёмным зеркалом, отражающим гостиную" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/3-2-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Зеркало</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-3-2-4">
									<input type="radio" id="answer-3-2-4" name="quostion-3-2" class="checkbox" value="Фотопечать">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с фотопечатью Парижа и Эйфелевой башни на дверях и открытыми угловыми полками" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/3-2-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Фотопечать</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-3-2-5">
									<input type="radio" id="answer-3-2-5" name="quostion-3-2" class="checkbox" value="Комбинированный">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Белый шкаф-купе с зеркальными вставками и горизонтальными профилями в светлой комнате" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/3-2-5.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Комбинированный</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-3-2-6">
									<input type="radio" id="answer-3-2-6" name="quostion-3-2" class="checkbox" value="Пока не знаю">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Вариант ответа в квизе: пока не знаю, нужна консультация по кухне" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/3-2-6.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Пока не знаю, нужна консультация</h3>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '3-2' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '3-2' );">
							</div>
						</div>
					</div>
					
					<div class="col-12" id="4-2" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">4/7</span>Какая ориентировочная ширина шкафа планируется?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-1">
									<input type="radio" id="answer-4-2-1" name="quostion-4-2" class="checkbox" value="1">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">1</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-2">
									<input type="radio" id="answer-4-2-2" name="quostion-4-2" class="checkbox" value="1,5">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">1,5</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-3">
									<input type="radio" id="answer-4-2-3" name="quostion-4-2" class="checkbox" value="2">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">2</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-4">
									<input type="radio" id="answer-4-2-4" name="quostion-4-2" class="checkbox" value="2,5">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">2,5</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-5">
									<input type="radio" id="answer-4-2-5" name="quostion-4-2" class="checkbox" value="3">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">3</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-6">
									<input type="radio" id="answer-4-2-6" name="quostion-4-2" class="checkbox" value="3,5">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">3,5</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-7">
									<input type="radio" id="answer-4-2-7" name="quostion-4-2" class="checkbox" value="4">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">4</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-8">
									<input type="radio" id="answer-4-2-8" name="quostion-4-2" class="checkbox" value="4,5">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">4,5</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-9">
									<input type="radio" id="answer-4-2-9" name="quostion-4-2" class="checkbox" value="5">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">5</h3>
							</div>
							<div class="col-3 col-md-1">
								<label class="option_item mb-3" for="answer-4-2-10">
									<input type="radio" id="answer-4-2-10" name="quostion-4-2" class="checkbox" value=">5">
									<div class="option_inner">
										<div class="shadow-wrapper-box"></div>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/ico/check-background.png" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">>5</h3>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '4-2' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '4-2' );">
							</div>
						</div>
					</div>
					
					<div class="col-12" id="5-2" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">5/7</span>Какое количество дверей Вы предполагаете?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-2-1">
									<input type="radio" id="answer-5-2-1" name="quostion-5-2" class="checkbox" value="1 дверь">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Двухдверный шкаф-пенал цвета венге с двумя выдвижными ящиками внизу у светлой стены" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-2-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">1 дверь</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-2-2">
									<input type="radio" id="answer-5-2-2" name="quostion-5-2" class="checkbox" value="2 двери">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с двумя дверями в чёрной раме со вставками из бежевой ткани и зеркальными секциями" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-2-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">2 двери</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-2-3">
									<input type="radio" id="answer-5-2-3" name="quostion-5-2" class="checkbox" value="3 двери">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Трёхдверный шкаф-купе под светлое дерево, вид сбоку в интерьере с тёмной панелью" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-2-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">3 двери</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-2-4">
									<input type="radio" id="answer-5-2-4" name="quostion-5-2" class="checkbox" value="4 двери">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Шкаф-купе с четырьмя дверями, чёрными стёклами и вставками под полосатое дерево, широкий ракурс" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-2-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">4 двери</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-2-5">
									<input type="radio" id="answer-5-2-5" name="quostion-5-2" class="checkbox" value="5 дверей">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Распашной шкаф для спальни с белыми глянцевыми дверями, зеркалом и комодом в центре" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-2-5.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">5 дверей</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-5-2-6">
									<input type="radio" id="answer-5-2-6" name="quostion-5-2" class="checkbox" value="Более 5 дверей">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Распашной шкаф для спальни с тёмными зеркальными дверями и фасадами под дерево с рисунком" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/5-2-6.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Более 5 дверей</h3>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '5-2' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '5-2' );">
							</div>
						</div>
					</div>
					
					<div class="col-12" id="6-2" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">6/7</span>Какой подарок Вы хотите получить в случае заказа?</h3>
						<div class="row justify-content-md-center mb-5">
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-6-2-1">
									<input type="radio" id="answer-6-2-1" name="quostion-6-2" class="checkbox" value="Скидка 15%">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Баннер Скидка 15 процентов на распашной шкаф со светлыми и зеркальными фасадами" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-2-1.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Скидка 15%</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-6-2-2">
									<input type="radio" id="answer-6-2-2" name="quostion-6-2" class="checkbox" value="Беспроцентная рассрочка на 6 месяцев">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Баннер Рассрочка на 6 месяцев под 0 процентов на шкаф-купе с чёрной рамой и зеркальными вставками" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-2-2.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Беспроцентная рассрочка на 6 месяцев</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-6-2-3">
									<input type="radio" id="answer-6-2-3" name="quostion-6-2" class="checkbox" value="Бесплатная доставка и установка">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Баннер Доставка и установка бесплатно: мастера собирают шкаф в комнате" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-2-3.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Бесплатная доставка и установка</h3>
							</div>
							<div class="col-6 col-md-2">
								<label class="option_item mb-3" for="answer-6-2-4">
									<input type="radio" id="answer-6-2-4" name="quostion-6-2" class="checkbox" value="Скидка 10% на заказ кухни в теченее года">
									<div class="option_inner">
										<div class="shadow-wrapper"><div class="shadow-wrapper-decoration"></div></div>
										<img alt="Баннер Скидка 10 процентов на заказ кухни, кухня с фасадами под тёмное дерево и обеденным столом" src="<?php echo get_stylesheet_directory_uri(); ?>/img/quiz/6-2-4.jpg" style="width: 100%;">
									</div>
								</label>
								<h3 class="mb-3 mb-md-0">Скидка 10% на заказ кухни в теченее года</h3>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col text-center" style="margin-top: 35px;">
								<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '6-2' );">
								<input type="button" value="Далее" class="btn btn-corporate-color-1" onclick="nextQuostion( '6-2' );">
							</div>
						</div>
					</div>
					
					<div class="col-md-6" id="7-2" style="display: none;">
						<h3 class="text-center mb-5"><span class="me-2" style="color: #A5A5A5;">7/7</span>Введите Ваши контакты</h3>
						<form method="post" action="<?php echo get_stylesheet_directory_uri(); ?>/mails/get_calculate_closet.php">
							<div class="row justify-content-center">
								<div class="col-md-4">
									<label for="exampleFormControlInput1" class="form-label">Ваше имя</label>
									<input type="text" class="form-control" id="exampleFormControlInput1" name="name">
								</div>
								<div class="col-md-4">
									<label for="exampleFormControlInput2" class="form-label">Ваш телефон</label>
									<input type="text" class="form-control telMask" id="exampleFormControlInput2" name="phone" required>
								</div>
							</div>
							<div class="row">
								<div class="col text-center" style="margin-top: 45px;">
									<input type="hidden" id="answer1-2" name="answer1">
									<input type="hidden" id="answer2-2" name="answer2">
									<input type="hidden" id="answer3-2" name="answer3">
									<input type="hidden" id="answer4-2" name="answer4">
									<input type="hidden" id="answer5-2" name="answer5">
									<input type="hidden" id="answer6-2" name="answer6">
									<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '7-2' );">
									
									<input type="hidden" id="g-recaptcha-response-calculate-closet-price" name="g-recaptcha-response">
									<input type="submit" class="btn btn-corporate-color-1" value="Отправить">

									<div class="form-check mt-3">
										<input class="form-check-input" type="checkbox" id="gridCheck-6" checked>
										<label class="form-check-label" for="gridCheck-6">
											<p class="mb-0"><small>Даю согласие на обработку персональных данных. Подробнее об обработке персональных данных в <a href="<?php echo get_stylesheet_directory_uri(); ?>/docs/Privacy-Policy.pdf" target="_blank">Политике конфиденциальности.</a></small></p>
										</label>
									</div>		
								</div>
							</div>
						</form>
					</div>
					<!-- /ВОПРОСЫ ПО ШКАФАМ -->
					
					
					<!-- ВЛПРОСЫ ПО ДРУГОЙ МЕБЕЛИ -->
					<div class="col-12" id="2-3" style="display: none;">
						<h3 class="text-center mb-5">Для расчета стоимости опишите Ваше изделие</h3>
						<form method="post" action="<?php echo get_stylesheet_directory_uri(); ?>/mails/get_calculate.php" enctype="multipart/form-data">
							<div class="row justify-content-center py-2">
								<div class="col-8 mb-3">
									<textarea type="text" rows="3" name="mes" class="form-control form-control-corporate-color-1" placeholder="Опишите изделие своими словами, укажите размеры, материалы и другую информацию"></textarea>
								</div>
								<div class="col-8">
									<p>Прикрепите изображение изделия или схематично нарисованный Вами рисунок.</p>
								</div>
								<div class="col-8 mb-3">
									<div class="input-group custom-file-button">
										<label class="input-group-text" for="inputGroupFile">Прикрепить</label>
										<input type="file" name="mail_file" accept=".jpg,.jpeg,.png,.pdf,.heic" class="form-control" id="inputGroupFile">
									</div>
								</div>
							</div>
							<div class="row justify-content-center">
								<div class="col-4 mb-3">
									<input type="text" name="name" class="form-control form-control-corporate-color-1" placeholder="Ваше имя">
								</div>
								<div class="col-4 mb-3">
									<input type="text" name="tel" class="form-control form-control-corporate-color-1 telMask" placeholder="Ваш телефон*" required="" inputmode="text">
								</div>
							</div>
							<div class="row justify-content-center">
								<div class="col text-center" style="margin-top: 35px;">
									<input type="button" value="Назад" class="btn btn-corporate-color-1-outline" onclick="previousQuostion( '2-3' );">
									
									<input type="hidden" id="g-recaptcha-response-calculate-other-price" name="g-recaptcha-response">
									<input type="submit" value="Отправить" class="btn btn-corporate-color-1">
								</div>

								<div class="form-check mt-3 ">
									<div class="mx-auto" style="max-width: max-content">
										<input class="form-check-input" type="checkbox" id="gridCheck-6" checked>
										<label class="form-check-label" for="gridCheck-6">
											<p class="mb-0 mx-auto" style="max-width: 570px;"><small>Даю согласие на обработку персональных данных. Подробнее об обработке персональных данных в <a href="<?php echo get_stylesheet_directory_uri(); ?>/docs/Privacy-Policy.pdf" target="_blank">Политике конфиденциальности.</a></small></p>
										</label>
									</div>
								</div>
							</div>
						</form>
					</div><!-- /ВОПРОСЫ ПО ДРУГОЙ МЕБЕЛИ -->			
				</div><!-- /Расчет любой мебели -->
			
			<?php } ?>
			</div>
		</div>
	</div>
</section>
<!-- End Quiz section -->


<?php //get_footer( 'shop' ); ?>
<?php get_footer( '2' ); ?>