<?php
	
	/**
	 * Template Name: Фасады для мебели
	 * Template Post Type: page
	 */
	
	get_header( '3' );
	
?>
<!-- Home section -->
<div id="sp-home" class="scroll-points"></div>
<section class="main-home-section painting-home-section production-service painting-home-section-painting position-relative ">
	<div class="painting-home-section-production-service" style="min-height: 640px;"></div>
	<header class="d-none d-lg-block">
		<!-- Header nav top -->
		<nav class="header-nav-top navbar navbar-expand-lg navbar-light d-none d-lg-block py-0">
			<div class="container">
				<div class="collapse navbar-collapse">
					<ul class="navbar-nav ms-auto align-items-center">
						<li class="nav-item me-3">
							<a class="nav-link" href="#">
								<div style="display: flex;">
									<div class="nav-li-float-left">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/location-ico.svg">
									</div>
									<div class="nav-li-float-right">
										г.o. Мытищи,<br>д. Грибки
									</div>
									<div style="clear: both;"></div>
								</div>
							</a>
						</li>
						<li class="nav-item me-3">
							<a class="nav-link" href="#">
								<div style="display: flex;">
									<div class="nav-li-float-left">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/clock-ico.svg">
									</div>
									<div class="nav-li-float-right">
										Пн - Пт<br>с 9:00 до 18:00
									</div>
									<div style="clear: both;"></div>
								</div>
							</a>
						</li>
						<li class="nav-item me-3">
							<a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#callbackModal">
								<div style="display: flex;">
									<div class="nav-li-float-left">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/callback-ico.svg">
									</div>
									<div class="nav-li-float-right">
										Обратный звонок
									</div>
									<div style="clear: both;"></div>
								</div>
							</a>
						</li>
						<li class="nav-item me-4">
							<a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#calculatePriceWithDownloadModal">
								<div style="display: flex;">
									<div class="nav-li-float-left">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/calculator-ico.svg">
									</div>
									<div class="nav-li-float-right">
										Рассчитать стоимость
									</div>
									<div style="clear: both;"></div>
								</div>
							</a>
						</li>
						<li class="nav-item me-4">
							<a class="top-menu-tel nav-link" href="tel:84956424787">
								<div style="display: flex;">
									<div class="nav-li-float-left">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/mobile-phone-ico.svg">
									</div>
									<div class="nav-li-float-right" style="text-wrap: nowrap;">
										8 (495) 642-47-87
									</div>
									<div style="clear: both;"></div>
								</div>
							</a>
						</li>
						<li class="nav-item me-4 d-none d-xl-block">
							<a class="top-menu-tel nav-link" href="tel:89256424787">
								<div style="display: flex;">
									<div class="nav-li-float-left">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/mobile-phone-ico.svg">
									</div>
									<div class="nav-li-float-right" style="text-wrap: nowrap;">
										8 (925) 642-47-87
									</div>
									<div style="clear: both;"></div>
								</div>
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link ico-button" href="https://t.me/+79361385058">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/telegram-ico.svg">
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link ico-button" href="https://wa.me/79361385058?web=1&app_absent=1">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/whatsapp-ico.svg">
							</a>
						</li>

						<li class="nav-item">
							<a class="nav-link ico-button" href="https://max.ru/u/f9LHodD0cOIaPC-JT3CO_gR8lX_0r8w8ZdryldFEBqfWiLtrMWwQNmVViZk">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/max.svg">
							</a>
						</li>
					</ul>
				</div>
			</div>
		</nav>
		<!-- /Header nav top -->

		<!-- Header nav bottom -->
		<nav id="top-menu-1" class="header-nav-bottom navbar navbar-expand-lg navbar-light py-0">
			<div class="container">
				<a href="/" class="navbar-brand custom-logo-link new-year" rel="home" aria-current="page">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/logo-transparent.svg" class="custom-logo" alt="Логотип в шапке" decoding="async" />
				</a>

				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mobail-header-collapse" aria-controls="mobail-header-collapse" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse" id="mobail-header-collapse">
					<?php
						wp_nav_menu(array(
							'theme_location' => 'mobail-header-collapse',
							'container' => false,
							'menu_class' => '',
							'fallback_cb' => '__return_false',
							'items_wrap' => '
								<ul id="%1$s" class="navbar-nav align-items-center ms-auto mb-2 mb-lg-0 %2$s">%3$s
									<!-- Mobile menu -->
									<li class="nav-item d-lg-none">
										<div style="font-size: 12px; font-family: HelveticaNeueCyr-Light; text-transform: none;">
											<img src="'.get_stylesheet_directory_uri().'/img/ico/location-ico.svg" style="width: 10px;" class="me-1">
												<span>Мытищи, д. Грибки, ул. Промышленная, 64Д, к2</span>
										</div>
										<a class="nav-link top-menu-tel pt-1 pb-1" href="tel:84956424787">8 (495) 642-47-87</a><a class="nav-link top-menu-tel pt-1 pb-1" href="tel:89256424787">8 (925) 642-47-87</a>
										<div class="mb-2" style="font-size: 12px; font-family: HelveticaNeueCyr-Light; text-transform: none;">
											<img src="'.get_stylesheet_directory_uri().'/img/ico/clock-ico.svg" style="width: 10px; position: relative; top: 2px;" class="me-1 mb-2">Пн-Пт с 9:00 до 18:00
										</div>
									</li>
									<li class="nav-item d-lg-none">
										<a class="ico-button pe-2" href="https://wa.me/79361385058?web=1&app_absent=1">
											<img src="'.get_stylesheet_directory_uri().'/img/ico/whatsapp-ico.svg">
										</a>
										<a class="ico-button pe-2" href="https://t.me/+79361385058">
											<img src="'.get_stylesheet_directory_uri().'/img/ico/telegram-ico.svg">
										</a>
                                        <a class="ico-button pe-0" href="https://max.ru/u/f9LHodD0cOIaPC-JT3CO_gR8lX_0r8w8ZdryldFEBqfWiLtrMWwQNmVViZk">
                                            <img src="'.get_stylesheet_directory_uri().'/img/ico/max.svg">
                                        </a>
									</li>
									<!-- End mobile menu -->
								</ul>
							',
							'depth' => 2,
							'walker' => new bootstrap_5_wp_nav_menu_walker_2()
						));
					?>
				</div>
			</div>
		</nav>
		<!-- /Header nav bottom -->
	</header>


	<header id="sliding-header" class="shadow">
		<!-- Header nav bottom -->
		<nav class="header-nav-bottom navbar navbar-expand-lg navbar-light py-1 py-lg-0">
			<div class="container">
				<a href="/" class="navbar-brand custom-logo-link new-year" rel="home" aria-current="page">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/logo.svg" class="custom-logo" alt="Логотип в шапке" decoding="async" />
				</a>

				<div class="d-lg-none">
					<a class="top-menu-tel pt-1 pb-0" style="font-size: 14px;" href="tel:84956424787">8 (495) 642-47-87</a>
					<div style="font-size: 10px; font-family: Gilroy-Light; text-transform: none;">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/clock-ico.svg" style="width: 12px; position: relative; top: -1px;" class="me-1">Пн-Пт 9:00-18:00
					</div>
				</div>

				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sliding-header-collapse" aria-controls="sliding-header-collapse" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse" id="sliding-header-collapse">
					<?php
						wp_nav_menu(array(
							'theme_location' => 'sliding-header-collapse',
							'container' => false,
							'menu_class' => '',
							'fallback_cb' => '__return_false',
							'items_wrap' => '
								<ul id="%1$s" class="navbar-nav ms-auto mb-2 mb-lg-0 %2$s">%3$s
									<!-- Mobile menu -->
									<li class="nav-item d-lg-none">
										<div style="font-size: 12px; font-family: HelveticaNeueCyr-Light; text-transform: none;">
											<img src="'.get_stylesheet_directory_uri().'/img/ico/location-ico.svg" style="width: 10px;" class="me-1">
												<span>Мытищи, д. Грибки, ул. Промышленная, 64Д, к2</span>
										</div>
										<a class="nav-link top-menu-tel pt-1 pb-1" href="tel:84956424787">8 (495) 642-47-87</a><a class="nav-link top-menu-tel pt-1 pb-1" href="tel:89256424787">8 (925) 642-47-87</a>
										<div class="mb-2" style="font-size: 12px; font-family: HelveticaNeueCyr-Light; text-transform: none;">
											<img src="'.get_stylesheet_directory_uri().'/img/ico/clock-ico.svg" style="width: 10px; position: relative; top: 2px;" class="me-1 mb-2">Пн - Пт, с 9:00 до 18:00
										</div>
									</li>
									<li class="nav-item d-lg-none">
										<a class="ico-button pe-2" href="https://wa.me/79361385058?web=1&app_absent=1">
											<img src="'.get_stylesheet_directory_uri().'/img/ico/whatsapp-ico.svg">
										</a>
										<a class="ico-button pe-2" href="https://t.me/+79361385058">
											<img src="'.get_stylesheet_directory_uri().'/img/ico/telegram-ico.svg">
										</a>
                                        <a class="ico-button pe-0" href="https://max.ru/u/f9LHodD0cOIaPC-JT3CO_gR8lX_0r8w8ZdryldFEBqfWiLtrMWwQNmVViZk">
                                            <img src="'.get_stylesheet_directory_uri().'/img/ico/max.svg">
                                        </a>
									</li>
									<!-- End mobile menu -->
								</ul>
							',
							'depth' => 2,
							'walker' => new bootstrap_5_wp_nav_menu_walker_2()
						));
					?>
				</div>
			</div>
		</nav>
		<!-- /Header nav bottom -->
	</header>
	<div class="container">
		<div class="row align-items-center home-section-height">
			<div class="col-xl-10 col-xxl-12">
				<h1 class="home-title mb-3 mt-4">Изготовление и реставрация Мебельных фасадов</h1>
				<h2 class="home-subtitle mb-4">Для кухонь, шкафов и другой корпусной мебели</h2>
			</div>
			<div class="row advantages">
				<div class="col-lg-4 col-md-6 section_paint_home mb-3 mb-lg-0">
					<div class="row align-items-center gap-3">
						<div class="col-2">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/deadlines2-ico.svg" alt="">
						</div>
						<div class="col-9 section_paint">
							<h2 class="advantage-title text-start" style="color: #fff;">Оперативные сроки</h2>
							<p class="home-advantage-description me-3">Выполняем заказы от 3-х дней</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 section_paint_home mb-3 mb-lg-0">
					<div class="row align-items-center gap-3">
						<div class="col-2">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/sell-ico.svg" alt="">
						</div>
						<div class="col-9 section_paint">
							<h2 class="advantage-title text-start" style="color: #fff;">Скидки от объема</h2>
							<p class="home-advantage-description">На большие заказы особые &nbsp;условия</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 section_paint_home mb-3 mb-lg-0">
					<div class="row align-items-center gap-3">
						<div class="col-2">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/rewerd-ico.svg" alt="">
						</div>
						<div class="col-9 section_paint">
							<h2 class="advantage-title text-start" style="color: #fff;">Гарантия 2 года</h2>
							<p class="home-advantage-description">На материалы и работу</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<a href="#" type="button" class="btn btn-lg btn-corporate-color-1 header_btn" data-bs-toggle="modal" data-bs-target="#calculatePriceWithDownloadModal">Рассчитать стоимость</a>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- /Home section -->


<!-- Archive portfolio section -->
<section class="archive-portfolio-section archive-portfolio bg-white pb-5">
	<div class="container">
		<div class="row">
			<div class="col">
				<div class="breadcrumbs py-4">
					<nav class="woocommerce-breadcrumb" itemprop="breadcrumb">
						<a href="/">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/breadcrumbs-icon.svg">
						</a> / Услуги / Изготовление мебельных фасадов
					</nav>
				</div>
			</div>
		</div>
		<div class="row justify-content-center">
			<div class="col-lg-10 col-md-10 mx-auto item_text">
				<p>Наша компания изготавливает фасады для мебели из МДФ, шпона, массива дерева, ЛДСП. Фасады из МДФ могут быть как прямыми, так и фрезерованными. Затем мы покрасим их в любой, выбранный Вами цвет.</p>
				<p>Все работы проводятся на современном высококлассном оборудовании, благодаря которому обеспечивается качество выполнения заказа.</p>
				<p>При выполнении заказа мы учитываем все индивидуальные пожелания клиента.</p>
			</div>
		</div>
		<div class="row">
			<div class="col text-md-center">
				<h2 style="margin-top: 60px;">Фасады, которые мы изготовляем:</h2>
				<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/section-title-dec.svg" class="mb-5">
			</div>
		</div>
		<div class="row text-start">
			<div class="col-md-3 mb-3">
				<a href="#" data-bs-toggle="modal" data-bs-target="#callbackModal">
					<div class="approximation project-container-2 rounded">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/facades/facades-card-1.jpg" class="img-fluid" alt="Синяя кухня в классическом стиле с винной нишей, стеклянными витринами и островом со столешницей" decoding="async" />
						<div class="card-wrapper project-container-2-footer">
							<div class="row">
								<div class="col-6" style="width: auto;">
									<h3 style="margin: 0 0 11px 15px;">Кухонные фасады</h3>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
			<div class="col-md-3 mb-3">
				<a href="#" data-bs-toggle="modal" data-bs-target="#callbackModal">
					<div class="approximation project-container-2 rounded">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/facades/facades-card-2.jpg" class="img-fluid" alt="Шкаф-купе с белыми глянцевыми вставками и вставками под дерево в чёрном профиле в интерьере" decoding="async" />
						<div class="card-wrapper project-container-2-footer">
							<div class="row">
								<div class="col-6" style="width: auto;">
									<h3 style="margin: 0 0 11px 15px;">Двери-купе</h3>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
			<div class="col-md-3 mb-3">
				<a href="#" data-bs-toggle="modal" data-bs-target="#callbackModal">
					<div class="approximation project-container-2 rounded">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/facades/facades-card-3.jpg" class="img-fluid" alt="Встроенный белый распашной шкаф до потолка с антресолью и металлическими ручками в комнате" decoding="async" fetchpriority="high" />
						<div class="card-wrapper project-container-2-footer">
							<div class="row">
								<div class="col-6" style="width: auto;">
									<h3 style="margin: 0 0 11px 15px;">Распашные двери</h3>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
			<div class="col-md-3 mb-3">
				<a href="#" data-bs-toggle="modal" data-bs-target="#callbackModal">
					<div class="approximation project-container-2 rounded">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/facades/facades-card-4.jpg" class="img-fluid" alt="Бирюзовый комод с девятью ящиками и латунными ручками у кирпичной стены, вид крупнее" decoding="async" />
						<div class="card-wrapper project-container-2-footer">
							<div class="row">
								<div class="col-6" style="width: auto;">
									<h3 style="margin: 0 0 11px 15px;">Прочие фасады</h3>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
		</div>
		<div class="row">
			<div class="col text-md-center">
				<h2 style="margin-top: 60px;">Материалы из которых мы изготовливаем:</h2>
				<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/section-title-dec.svg" class="mb-5">
			</div>
		</div>
		<div class="row text-start">
			<div class="col-md-3 mb-3">
				<a href="#" data-bs-toggle="modal" data-bs-target="#callbackModal">
					<div class="approximation project-container-2 rounded">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/facades/materials-card-1.jpg" class="img-fluid" alt="Мебельная плита с фрезерованными пазами и белым покрытием, крупно срез материала" decoding="async" />
						<div class="card-wrapper project-container-2-footer">
							<div class="row">
								<div class="col-6" style="width: auto;">
									<h3 style="margin: 0 0 11px 15px;">МДФ/ЛМДФ</h3>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
			<div class="col-md-3 mb-3">
				<a href="#" data-bs-toggle="modal" data-bs-target="#callbackModal">
					<div class="approximation project-container-2 rounded">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/facades/materials-card-2.jpg" class="img-fluid" alt="Фасады из шпона орех с прорезными вентиляционными пазами, крупный план текстуры" decoding="async" />
						<div class="card-wrapper project-container-2-footer">
							<div class="row">
								<div class="col-6" style="width: auto;">
									<h3 style="margin: 0 0 11px 15px;">Шпон</h3>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
			<div class="col-md-3 mb-3">
				<a href="#" data-bs-toggle="modal" data-bs-target="#callbackModal">
					<div class="approximation project-container-2 rounded">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/facades/materials-card-3.jpg" class="img-fluid" alt="Фасады из шпона с рисунком ёлочкой и рамочной фрезеровкой, крупный план" decoding="async" fetchpriority="high" />
						<div class="card-wrapper project-container-2-footer">
							<div class="row">
								<div class="col-6" style="width: auto;">
									<h3 style="margin: 0 0 11px 15px;">Дерево</h3>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
			<div class="col-md-3 mb-3">
				<a href="#" data-bs-toggle="modal" data-bs-target="#callbackModal">
					<div class="approximation project-container-2 rounded">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/facades/materials-card-4.jpg" class="img-fluid" alt="Фасады под дерево с выдвинутым ящиком без ручек, крупный план стыка" decoding="async" />
						<div class="card-wrapper project-container-2-footer">
							<div class="row">
								<div class="col-6" style="width: auto;">
									<h3 style="margin: 0 0 11px 15px;">ДСП/ЛДСП/Фанера</h3>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
		</div>
	</div>
</section>


<section class="about-section bg-light" style="padding-bottom: 60px; padding-top: 3rem !important;">
	<div class="container">
		<div class="row">
			<div class="col text-md-center">
				<h2 style="margin-top: 60px;">Примеры наших работ</h2>
				<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/section-title-dec.svg" class="mb-5">
			</div>
		</div>
		<!-- Desktop version -->
		<div id="carouselExample" class="carousel slide slides" data-bs-ride="carousel">
			<div class="carousel-inner">
				<div class="carousel-item active">
					<div class="row">
						<div class="col-6 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/painting-portfolio/slide1.webp" alt="Белые рамочные фасады с декоративной патиной и орнаментом на просушке после покраски" style="border-radius: 10px;">
						</div>
						<div class="col-6 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/painting-portfolio/slide2.webp" alt="Кухонные фасады из МДФ с фигурной фрезеровкой и патиной, крупный план с фарфоровой ручкой" style="border-radius: 10px;">
						</div>
					</div>
				</div>
				<div class="carousel-item">
					<div class="row">
						<div class="col-6 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-1.webp" alt="Низкая тумба-витрина с раздвижными стеклянными дверями в коричневой раме на заказ" style="border-radius: 10px;">
						</div>
						<div class="col-6 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-2.webp" alt="Антресольные шкафы под потолком с фасадами из шпона дуба и реечной декоративной вставкой" style="border-radius: 10px;">
						</div>
					</div>
				</div>
				<div class="carousel-item">
					<div class="row">
						<div class="col-6 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-3.webp" alt="Ресепшен-стойка бирюзового цвета с объёмным логотипом Midland Plaza, изготовлена на заказ" style="border-radius: 10px;">
						</div>
						<div class="col-6 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-4.webp" alt="Две серо-голубые прикроватные тумбы с ребристыми фасадами, ящиками и золотистыми ножками" style="border-radius: 10px;">
						</div>
					</div>
				</div>
				<div class="carousel-item">
					<div class="row">
						<div class="col-4 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-5.webp" alt="Белый четырёхстворчатый распашной шкаф с рамочными фасадами во всю стену" style="border-radius: 10px;">
						</div>
						<div class="col-4 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-6.webp" alt="Распашной шкаф с серо-бежевыми матовыми фасадами и длинными чёрными ручками в прихожей" style="border-radius: 10px;">
						</div>
						<div class="col-4 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-7.webp" alt="Белый шкаф до потолка с зеркальной дверью, круглыми золотистыми ручками и ящиками внизу" style="border-radius: 10px;">
						</div>
					</div>
				</div>
				<div class="carousel-item">
					<div class="row">
						<div class="col-4 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-8.webp" alt="Белый шкаф-витрина со стеклянными фасадами в мелкую расстекловку и глухими нижними дверцами" style="border-radius: 10px;">
						</div>
						<div class="col-4 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-9.webp" alt="Подвесная тумба с раковиной и пенал с ребристыми фасадами в ванной комнате с зеркалом-подсветкой" style="border-radius: 10px;">
						</div>
						<div class="col-4 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-10.webp" alt="Высокий шкаф с фасадами под дерево без ручек рядом с белым жалюзийным шкафом в прихожей" style="border-radius: 10px;">
						</div>
					</div>
				</div>
				<div class="carousel-item">
					<div class="row">
						<div class="col-4 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-11.webp" alt="Распашной шкаф до потолка с тёмно-синими жалюзийными фасадами в спальне" style="border-radius: 10px;">
						</div>
						<div class="col-4 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-12.webp" alt="Распашной шкаф до потолка с матовыми оливково-зелёными фасадами и скрытыми ручками" style="border-radius: 10px;">
						</div>
						<div class="col-4 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-13.webp" alt="Высокий встроенный шкаф с фасадами под массив дерева и чёрными ручками-профилем в гостиной" style="border-radius: 10px;">
						</div>
					</div>
				</div>
				<div class="carousel-item">
					<div class="row">
						<div class="col-4 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-14.webp" alt="Прямая кухня с верхними фасадами под дерево, белым низом, мраморным фартуком и подвесными светильниками" style="border-radius: 10px;">
						</div>
						<div class="col-4 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-15.webp" alt="Кухня в классическом стиле с серыми фрезерованными фасадами, витринами и белым фартуком ёлочкой" style="border-radius: 10px;">
						</div>
						<div class="col-4 position-relative">
							<img class="d-block w-100 slider" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-16.webp" alt="Кухня с ярко-синими матовыми верхними фасадами и белыми нижними, варочная панель и мойка у стены" style="border-radius: 10px;">
						</div>
					</div>
				</div>
			</div>
			<!-- Кнопки переключения -->
			<button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
				<span class="carousel-control-prev-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Previous</span>
			</button>
			<button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
				<span class="carousel-control-next-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Next</span>
			</button>
		</div><!-- End desktop version -->

		<!-- Mobile version -->
		<div id="carouselExampleMb" class="carousel slide Mb"><!-- data-bs-ride="carousel" -->
			<div class="carousel-inner">
				<div class="carousel-item active">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/painting-portfolio/slide1.webp" alt="Белые рамочные фасады с декоративной патиной и орнаментом на просушке после покраски" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/painting-portfolio/slide2.webp" alt="Кухонные фасады из МДФ с фигурной фрезеровкой и патиной, крупный план с фарфоровой ручкой" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-1.webp" alt="Низкая тумба-витрина с раздвижными стеклянными дверями в коричневой раме на заказ" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-2.webp" alt="Антресольные шкафы под потолком с фасадами из шпона дуба и реечной декоративной вставкой" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-3.webp" alt="Ресепшен-стойка бирюзового цвета с объёмным логотипом Midland Plaza, изготовлена на заказ" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-4.webp" alt="Две серо-голубые прикроватные тумбы с ребристыми фасадами, ящиками и золотистыми ножками" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-5.webp" alt="Белый четырёхстворчатый распашной шкаф с рамочными фасадами во всю стену" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-6.webp" alt="Распашной шкаф с серо-бежевыми матовыми фасадами и длинными чёрными ручками в прихожей" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-7.webp" alt="Белый шкаф до потолка с зеркальной дверью, круглыми золотистыми ручками и ящиками внизу" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-8.webp" alt="Белый шкаф-витрина со стеклянными фасадами в мелкую расстекловку и глухими нижними дверцами" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-9.webp" alt="Подвесная тумба с раковиной и пенал с ребристыми фасадами в ванной комнате с зеркалом-подсветкой" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-10.webp" alt="Высокий шкаф с фасадами под дерево без ручек рядом с белым жалюзийным шкафом в прихожей" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-11.webp" alt="Распашной шкаф до потолка с тёмно-синими жалюзийными фасадами в спальне" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-12.webp" alt="Распашной шкаф до потолка с матовыми оливково-зелёными фасадами и скрытыми ручками" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-13.webp" alt="Высокий встроенный шкаф с фасадами под массив дерева и чёрными ручками-профилем в гостиной" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-14.webp" alt="Прямая кухня с верхними фасадами под дерево, белым низом, мраморным фартуком и подвесными светильниками" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-15.webp" alt="Кухня в классическом стиле с серыми фрезерованными фасадами, витринами и белым фартуком ёлочкой" style="border-radius: 10px;">
				</div>
				<div class="carousel-item">
					<img class="slider d-block w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/img/facade-portfolio/facade-portfolio-img-16.webp" alt="Кухня с ярко-синими матовыми верхними фасадами и белыми нижними, варочная панель и мойка у стены" style="border-radius: 10px;">
				</div>
			</div>
			<button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleMb" data-bs-slide="prev">
				<span class="carousel-control-prev-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Previous</span>
			</button>
			<button class="carousel-control-next" type="button" data-bs-target="#carouselExampleMb" data-bs-slide="next">
				<span class="carousel-control-next-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Next</span>
			</button>
		</div><!-- End mobile version -->
		<div class="slider_btn_block">
			<a href="/portfolio" class="slider_btn btn btn-lg btn-corporate-color-1">Все наши работы</a>
		</div>
	</div>
</section>

<section class="archive-portfolio-section archive-portfolio bg-white pb-5 prices-section">
	<div class="container single-product">
		<div class="row justify-content-center">
			<div class="col-xl-10">
				<div class="col text-md-center">
					<h2 style="margin-top: 60px;">Цены за изготовление</h2>

					<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/section-title-dec.svg" class="mb-5">
				</div>

				<div class="table-responsive">
					<table class="table">
						<tbody>
							<tr class="bg-white">
								<td>
									<span class="bg-white">Изготовление кухонного фасада</span>
								</td>
								<td class="text-end">
									<span class="price-discount bg-white" style="color: #FF5147; font-weight: 600;">по договоренности</span>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>


<section class="gradient-order-section bg-light" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/gradient-order-section-bg-bl.jpg); padding-top: 85px; padding-bottom: 84px;">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-5 ">
				<h2 class="text-light calcul">Рассчитаем стоимость по фото за 15 минут</h2>
				<p class="section-description archive-portfolio text-light mb-3">Для расчета присылайте фото или видео с комментариями нам в мессенджер или через форму на сайте. Ответим на вопросы о покраске.</p>
				<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/section-title-dec.svg" style="margin-bottom: 60px;">
				<br>
				<a href="#" type="button" class="btn btn-lg btn-corporate-color-1" data-bs-toggle="modal" data-bs-target="#calculatePriceWithDownloadModal">Рассчитать стоимость</a>
				<div class="d-flex calcul_mess" style="margin-top: 40px;">
					<a class="nav-link ico-button" href="https://t.me/+79361385058" style="margin-right: 20px;">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/telegram-ico.svg">
					</a>
					<a class="nav-link ico-button" href="https://wa.me/79361385058?web=1&app_absent=1" style="margin-right: 20px;">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/whatsapp-ico.svg">
					</a>
					<a class="nav-link ico-button" href="https://max.ru/u/f9LHodD0cOIaPC-JT3CO_gR8lX_0r8w8ZdryldFEBqfWiLtrMWwQNmVViZk">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/max.svg">
					</a>
				</div>
			</div>
			<div class="col-lg-7"></div>
		</div>
	</div>
</section>
<!-- /Archive-portfolio section -->

<div class="Mb_back"></div>

<!-- About section -->
<section class="about-section bg-light py-5">
	<div class="container">
		<div class="row justify-content-between">
			<div class="col-12 col-lg-6 order-2 order-lg-first text-center">
				<img alt="Светлая кухня-столовая с белым низом, верхними шкафами цвета капучино и подсветкой рабочей зоны" src="<?php echo get_stylesheet_directory_uri(); ?>/img/single-prod-img.jpg" class="img-fluid">
			</div>
			<div class="col-12 col-lg-5 offset-lg-1 order-1 order-lg-last mb-5 mb-lg-0 about" style="padding-left: 24px;">
				<h2 class="mb-3">О нас</h2>
				<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/section-title-dec.svg" class="mb-5">
				<p class="text-start" style="line-height: 27px; margin-bottom: 60px;">За много лет работы компании «Декор-Север» нами накоплен большой практический опыт в изготовлении мебельных фасадов. Мы тщательно подобрали профессиональное оборудование и полностью укомплектованы высококлассными специалистами, в совершенстве владеющими различными технологическими приемами и изучившими мельчайшие нюансы своего дела. Нашим клиентам гарантированы качественные и красивые фасады для любого вида мебели, из всех возможных выпускающихся материалов, в самые короткие сроки и по очень привлекательным расценкам, которые оговариваются при заказе требуемой услуги.</p>
				<a href="/about-us" style="padding: 8px 40px;" class="btn btn-lg btn-corporate-color-1">Узнать больше</a>
			</div>
		</div>
	</div>
</section>
<!-- /About section -->


<!-- Advantage section -->
<section class="advantage bg-white py-5" style="padding-top: 60px;">
	<div class="container">
		<div class="row">
			<div class="col align-items-center text-md-center">
				<h2 class="mb-3">Наши преимущества</h2>
				<!-- <p class="section-description archive-portfolio mb-3">Почему стоит выбрать компанию «Декор-Север»</p> -->
				<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/section-title-dec.svg" class="mb-5">
				<div class="row">
					<div class="col-lg-6 mb-4">
						<div class="row">
							<div class="col-3 col-md-2">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/facades/icon-1.svg" class="img-fluid">
							</div>
							<div class="col-9 col-md-10">
								<h3 class="advantage-title text-start">Большой опыт</h3>
								<p class="text-start">Мы выполнили более полутора тысяч работ по покраске</p>
							</div>
						</div>
					</div>
					<div class="col-lg-6 mb-4">
						<div class="row">
							<div class="col-3 col-md-2">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/facades/icon-2.svg" class="img-fluid">
							</div>
							<div class="col-9 col-md-10">
								<h3 class="advantage-title text-start">Качество</h3>
								<p class="text-start">Используем качественные материалы и профессиональное оборудование</p>
							</div>
						</div>
					</div>
					<div class="col-lg-6 mb-4">
						<div class="row">
							<div class="col-3 col-md-2">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/facades/icon-3.svg" class="img-fluid">
							</div>
							<div class="col-9 col-md-10">
								<h3 class="advantage-title text-start">Вариативность</h3>
								<p class="text-start">Применяем различные варианты окрашивания по желанию заказчика</p>
							</div>
						</div>
					</div>
					<div class="col-lg-6 mb-4">
						<div class="row">
							<div class="col-3 col-md-2">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/facades/icon-4.svg" class="img-fluid">
							</div>
							<div class="col-9 col-md-10">
								<h3 class="advantage-title text-start">Сниженные цены</h3>
								<p class="text-start">Предоставляем вам скидки на крупные заказы</p>
							</div>
						</div>
					</div>
					<div class="col-lg-6 mb-4">
						<div class="row">
							<div class="col-3 col-md-2">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/facades/icon-5.svg" class="img-fluid">
							</div>
							<div class="col-9 col-md-10">
								<h3 class="advantage-title text-start">Скорость</h3>
								<p class="text-start">Сдаем работу в заранее оговоренные сроки</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>


<?php get_footer( '3' ); ?>
