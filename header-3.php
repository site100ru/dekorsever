<?php

session_start();
if (isset($_SESSION["win"])) {
	unset($_SESSION["win"]);
	$_SESSION["display"] = "block";
} else {
	$_SESSION["display"] = "none";
}
?>
<!DOCTYPE html>
<html lang="ru">
	<head>
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="<?php dekorsever_the_description(); ?>" />
		<meta property="og:description" content="<?php dekorsever_the_description(); ?>" />
		<meta name="keywords" content="<?php echo wp_get_document_title(); ?>" />
		<meta property="og:locale" content="ru_RU" />
		<meta property="og:type" content="website" />
		<meta property="og:site_name" content="<?php bloginfo("name"); ?>" />
		<meta property="og:title" content="<?php dekorsever_the_title(); ?>" />
		
		<!-- Yandex verification -->
		<meta name="yandex-verification" content="0ee61a335e60e3a2" />
		<meta name="yandex-verification" content="475d1dd359cca0da" />

		<!-- Bootstrap CSS -->
		<link href="<?php echo get_stylesheet_directory_uri(); ?>/css/bootstrap.min.css" rel="stylesheet">
		
		<!-- Theme CSS (theme.css + style.css + quiz.css, см. inc/seo.php) -->
	<?php dekorsever_theme_css_links(); ?>
		
		<link rel="shortcut icon" href="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/favicon.svg" type="image/svg+xml">

		<title><?php dekorsever_the_title(); ?></title>

	<?php dekorsever_seo_head(); ?>
		
		<?php if ($counter_head = get_theme_mod("mytheme_counter_head")): ?>
			<!-- Код счетчика (head) -->
			<?php echo $counter_head; ?>
		<?php endif; ?>
	</head>
	<body <?php body_class(); ?>>