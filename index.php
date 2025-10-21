<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");


$product_all = $db->getAll("SELECT * FROM product");
$product2_all = $db->getAll("SELECT * FROM product2");
$product3_all = $db->getAll("SELECT * FROM product3");
$product4_all = $db->getAll("SELECT * FROM product4");
$product5_all = $db->getAll("SELECT * FROM product5");
$staff_all = $db->getAll("SELECT * FROM staff");

foreach ($product_all as &$staff) {
	$staff['staff_preview'] = 'product/preview/water-activated/' . $staff['staff_id']  . '-' . str_replace(".jpg", ".webp", $staff['staff_preview']);
	$staff['staff_href'] = 'products/water-activated_adhesive_tape/' . $staff['staff_slug'];
}

foreach ($staff_all as &$staff) {
	$staff['staff_preview'] = 'staff/preview/' . $staff['staff_id']  . '-' . str_replace(".jpg", ".webp", $staff['staff_preview']);
	$staff['staff_href'] = 'products/manual_tape_dispensers/' . $staff['staff_slug'];
}

foreach ($product2_all as &$staff) {
	$staff['staff_preview'] = 'product/preview/electric_tape_dispensers/' . $staff['staff_id']  . '-' . str_replace(".jpg", ".webp", $staff['staff_preview']);
	$staff['staff_href'] = 'products/electric_tape_dispensers/' . $staff['staff_slug'];
}
foreach ($product3_all as &$staff) {
	$staff['staff_preview'] = 'product/preview/honeycomb_paper/' . $staff['staff_id']  . '-' . str_replace(".jpg", ".webp", $staff['staff_preview']);
	$staff['staff_href'] = 'products/honeycomb_paper/' . $staff['staff_slug'];
}
foreach ($product4_all as &$staff) {
	$staff['staff_preview'] = 'product/preview/packing_kraft_paper/' . $staff['staff_id']  . '-' . str_replace(".jpg", ".webp", $staff['staff_preview']);
	$staff['staff_href'] = 'products/packing_kraft_paper/' . $staff['staff_slug'];
}
foreach ($product5_all as &$staff) {
	$staff['staff_preview'] = 'product/preview/cellular_paper_dispensers/' . $staff['staff_id']  . '-' . str_replace(".jpg", ".webp", $staff['staff_preview']);
	$staff['staff_href'] = 'products/cellular_paper_dispensers/' . $staff['staff_slug'];
}


$all_products = array_merge($product_all, $product2_all, $product3_all, $product4_all, $product5_all);

// Фильтруем продукты, оставляя только те, где staff_sort равно 1
$filtered_products = array_filter($all_products, function ($product) use ($staff_all) {
	// Проверяем staff_sort и наличие в staff
	return $product['staff_slider'] == 1;
});

// Сортируем продукты по staff_sorted
usort($filtered_products, function ($a, $b) {
	return $a['staff_sorted'] <=> $b['staff_sorted'];
});



// print_r($filtered_staff);
?>


<!DOCTYPE HTML>
<html>

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
	<title>VANPAK - сотовая упаковочная бумага, водоактивируемая клейкая лента, бумажный скотч крафт, диспенсеры и упаковочные материалы</title>
	<meta name="keywords" content="Сотовая бумага, бумажный скотч, скотч, лента, цены, характеристики, цены">
	<meta name="description" content="Упаковочный материал от «VANPAK» оптом и в розницу по выгодным ценам от производителя. Обращаясь в Ванпак вы получаете: ⭐Продукцию высокого качества, ⭐Экологичный материал, ⭐Своевременную доставку.  ☎+7(800)333-1182">
	<style>
		@import url('https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap');
	</style>
	<link href="/css/style.css" rel="stylesheet" type="text/css">
	<link href="/css/hero-section.css" rel="stylesheet" type="text/css">
	<link href="/css/categories.css" rel="stylesheet" type="text/css">
	<link href="/css/industries.css" rel="stylesheet" type="text/css">
	<link href="/css/clients-logos.css" rel="stylesheet" type="text/css">
	<link href="/css/catalog.css" rel="stylesheet" type="text/css">
	<link href="/css/trending.css" rel="stylesheet" type="text/css">
	<link href="/css/blog.css" rel="stylesheet" type="text/css">
	<link href="/css/faq-section.css" rel="stylesheet" type="text/css">
	<?php include('templates/new/favicon.php'); ?>
</head>

<body>
	<div class="mainwrap">
		<?php include "templates/new/header-index.php"; ?>
		<div class="main-content">
			<div class="content-section bg-beige hero-section">
				<h1 class="h1">Эффективные <span class="hide-mobile">экологичные</span> упаковочные решения</h1>
				<div class="wrap-slider categories-slider">
					<div class="swiper">
						<ul class="swiper-wrapper">
							<li class="swiper-slide"> <a class="categories-link" href="/products/honeycomb_paper/">
									<div class="image"><img class="to-scale" src="/img/product/preview/25-50-w2.webp" alt="Сотовая упаковочная крафт бумага" title="Сотовая упаковочная крафт бумага" /></div>
									<div class="text">
										<div>
											<div class="name">Сотовая упаковочная крафт бумага</div>
											от 150 ₽/шт 
										</div>
									</div>
									<!-- end .text-->
								</a>
								<!-- end .categories-link-->
							</li>
							<!-- end .swiper-slide-->
							<li class="swiper-slide"> <a class="categories-link" href="/products/packing_kraft_paper/">
									<div class="image"><img class="to-scale" src="/img/product/preview/25-50-wh2.webp" alt="Упаковочная крафт бумага" title="Упаковочная крафт бумага" /></div>
									<div class="text">                                                 
										<div>
											<div class="name">Упаковочная крафт бумага</div>
											от 50 ₽/шт
										</div>
									</div>
									<!-- end .text-->
								</a>
								<!-- end .categories-link-->
							</li>
							<!-- end .swiper-slide-->
							<li class="swiper-slide"> <a class="categories-link" href="/products/water-activated_adhesive_tape/">
									<div class="image"><img class="to-scale" src="/img/wate3.jpg" alt="Водоактивируемая клейкая лента" title="Водоактивируемая клейкая лента" /></div>
									<div class="text">
										<div>
											<div class="name">Бумажный скотч активируемый водой</div>
											от 400 ₽/шт
										</div>
									</div>
									<!-- end .text-->
								</a>
								<!-- end .categories-link-->
							</li>
							<!-- end .swiper-slide-->
							<li class="swiper-slide"> <a class="categories-link" href="/products/electric_tape_dispensers/">
									<div class="image"><img class="to-scale" src="/img/van-mark.jpg" alt="Электрические диспенсеры" title="Электрические диспенсеры" /></div>
									<div class="text">
										<div>
											<div class="name">Электрические диспенсеры</div>
											от 98 500 ₽
										</div>
									</div>
									<!-- end .text-->
								</a>
								<!-- end .categories-link-->
							</li>
							<!-- end .swiper-slide-->
							<li class="swiper-slide"> <a class="categories-link" href="/products/manual_tape_dispensers/">
									<div class="image"><img class="to-scale" src="img/temp/0.jpg" alt="Ручные диспенсеры" title="Ручные диспенсеры" /></div>
									<div class="text">
										<div>
											<div class="name">Ручные диспенсеры</div>
											от 3 650 ₽
										</div>
									</div>
									<!-- end .text-->
								</a>
								<!-- end .categories-link-->
							</li>
							<!-- end .swiper-slide-->
							<li class="swiper-slide"> <a class="categories-link" href="/products/prints/">
									<div class="image"><img class="to-scale" src="images/prints.png" alt="Принты" title="Принты" /></div>
									<div class="text">
										<div>
											<div class="name">Принты</div>
											490 ₽/шт.
										</div>
									</div>
									<!-- end .text-->
								</a>
								<!-- end .categories-link-->
							</li>
							<!-- end .swiper-slide-->
						</ul>
						<!-- end .swiper-wrapper-->
					</div>
					<!-- end .swiper-->
					<div class="btn btn-stroke-grey slider-arrow prev swiper-button-disabled">
						<svg width="20" height="20">
							<use xlink:href="img/sprite.svg#chevron-left"></use>
						</svg>
					</div>
					<div class="btn btn-stroke-grey slider-arrow next swiper-button-disabled">
						<svg width="20" height="20">
							<use xlink:href="img/sprite.svg#chevron-right"></use>
						</svg>
					</div>
				</div>
				<!-- end .wrap-slider-->
				<h2 class="h2">В каких отраслях используется</h2>
				<div class="wrap-slider industries-slider">
					<div class="swiper">
						<div class="swiper-wrapper">
							<div class="swiper-slide">
								<div class="industries-card"> <a class="image" href="/cases/auto-parts/"><img class="to-scale" src="img/cases/2.jpg" alt="Упаковка автозапчастей" title="Упаковка автозапчастей" /></a>
									<div class="text">
										<h3 class="name">Автозапчасти</h3>
										<ul>
											<li><a href="/products/">Водоактивируемая лента</a></li>
											<li><a href="/products/">Упаковочная бумага</a></li>
											<li><a href="/products/">Диспенсеры</a></li>
										</ul>
										<a class="go" href="/products/">К покупкам
											<svg width="20" height="20">
												<use xlink:href="img/sprite.svg#chevron-right"></use>
											</svg>
										</a>
									</div>
									<!-- end .text-->
								</div>
								<!-- end .industries-card-->
							</div>
							<!-- end .swiper-slide-->

							<div class="swiper-slide">
								<div class="industries-card"> <a class="image" href="/cases/e-commerce/"><img class="to-scale" src="img/cases/1.jpg" alt="Электронная коммерция" title="Электронная коммерция" /></a>
									<div class="text">
										<h3 class="name">Электронная коммерция</h3>
										<ul>
											<li><a href="/products/">Бумажный скотч активируемый водой</a></li>
											<li><a href="/products/">Упаковочная бумага</a></li>
										</ul>
										<a class="go" href="/products/">К покупкам
											<svg width="20" height="20">
												<use xlink:href="img/sprite.svg#chevron-right"></use>
											</svg>
										</a>
									</div>
									<!-- end .text-->
								</div>
								<!-- end .industries-card-->
							</div>
							<!-- end .swiper-slide-->

							<div class="swiper-slide">
								<div class="industries-card"> <a class="image" href="/cases/health-and-beauty/"><img class="to-scale" src="img/cases/3.jpg" alt="Здоровье и красота" title="Здоровье и красота" /></a>
									<div class="text">
										<h3 class="name">Здоровье и красота</h3>
										<ul>
											<li><a href="/products/">Водоактивируемая лента</a></li>
											<li><a href="/products/">Упаковочная бумага</a></li>
											<li><a href="/products/">Диспенсеры</a></li>
										</ul>
										<a class="go" href="/products/">К покупкам
											<svg width="20" height="20">
												<use xlink:href="img/sprite.svg#chevron-right"></use>
											</svg>
										</a>
									</div>
									<!-- end .text-->
								</div>
								<!-- end .industries-card-->
							</div>
							<!-- end .swiper-slide-->

							<div class="swiper-slide">
								<div class="industries-card"> <a class="image" href="/cases/electronics-and-computers/"><img class="to-scale" src="img/cases/4.jpg" alt="Электроника" title="Электроника" /></a>
									<div class="text">
										<h3 class="name">Электроника</h3>
										<ul>
											<li><a href="/products/">Водоактивируемая лента</a></li>
											<li><a href="/products/">Упаковочная бумага</a></li>
											<li><a href="/products/">Диспенсеры</a></li>
										</ul>
										<a class="go" href="/products/">К покупкам
											<svg width="20" height="20">
												<use xlink:href="img/sprite.svg#chevron-right"></use>
											</svg>
										</a>
									</div>
									<!-- end .text-->
								</div>
								<!-- end .industries-card-->
							</div>
							<!-- end .swiper-slide-->

							<div class="swiper-slide">
								<div class="industries-card"> <a class="image" href="/cases/household-goods/"><img class="to-scale" src="img/cases/5.jpg" alt="Товары для дома" title="Товары для дома" /></a>
									<div class="text">
										<h3 class="name">Товары для дома</h3>
										<ul>
											<li><a href="/products/">Водоактивируемая лента</a></li>
											<li><a href="/products/">Упаковочная бумага</a></li>
											<li><a href="/products/">Диспенсеры</a></li>
										</ul>
										<a class="go" href="/products/">К покупкам
											<svg width="20" height="20">
												<use xlink:href="img/sprite.svg#chevron-right"></use>
											</svg>
										</a>
									</div>
									<!-- end .text-->
								</div>
								<!-- end .industries-card-->
							</div>
							<!-- end .swiper-slide-->

							<div class="swiper-slide">
								<div class="industries-card"> <a class="image" href="/cases/jewelry/"><img class="to-scale" src="img/cases/6.jpg" alt="Ювелирные украшения" title="Ювелирные украшения" /></a>
									<div class="text">
										<h3 class="name">Ювелирные украшения</h3>
										<ul>
											<li><a href="/products/">Водоактивируемая лента</a></li>
											<li><a href="/products/">Упаковочная бумага</a></li>
											<li><a href="/products/">Диспенсеры</a></li>
										</ul>
										<a class="go" href="/products/">К покупкам
											<svg width="20" height="20">
												<use xlink:href="img/sprite.svg#chevron-right"></use>
											</svg>
										</a>
									</div>
									<!-- end .text-->
								</div>
								<!-- end .industries-card-->
							</div>
							<!-- end .swiper-slide-->

							<div class="swiper-slide">
								<div class="industries-card"> <a class="image" href="/cases/luxury-goods/"><img class="to-scale" src="img/cases/7.jpg" alt="Предметы роскоши" title="Предметы роскоши" /></a>
									<div class="text">
										<h3 class="name">Предметы роскоши</h3>
										<ul>
											<li><a href="/products/">Водоактивируемая лента</a></li>
											<li><a href="/products/">Упаковочная бумага</a></li>
											<li><a href="/products/">Диспенсеры</a></li>
										</ul>
										<a class="go" href="/products/">К покупкам
											<svg width="20" height="20">
												<use xlink:href="img/sprite.svg#chevron-right"></use>
											</svg>
										</a>
									</div>
									<!-- end .text-->
								</div>
								<!-- end .industries-card-->
							</div>
							<!-- end .swiper-slide-->

							<div class="swiper-slide">
								<div class="industries-card"> <a class="image" href="/cases/sporting-goods/"><img class="to-scale" src="img/cases/8.jpg" alt="Спортивные товары" title="Спортивные товары" /></a>
									<div class="text">
										<h3 class="name">Спортивные товары</h3>
										<ul>
											<li><a href="/products/">Водоактивируемая лента</a></li>
											<li><a href="/products/">Упаковочная бумага</a></li>
											<li><a href="/products/">Диспенсеры</a></li>
										</ul>
										<a class="go" href="/products/">К покупкам
											<svg width="20" height="20">
												<use xlink:href="img/sprite.svg#chevron-right"></use>
											</svg>
										</a>
									</div>
									<!-- end .text-->
								</div>
								<!-- end .industries-card-->
							</div>
							<!-- end .swiper-slide-->
						</div>
						<!-- end .swiper-wrapper-->
					</div>
					<!-- end .swiper-->
					<div class="btn btn-stroke-grey slider-arrow prev swiper-button-disabled">
						<svg width="20" height="20">
							<use xlink:href="img/sprite.svg#chevron-left"></use>
						</svg>
					</div>
					<div class="btn btn-stroke-grey slider-arrow next">
						<svg width="20" height="20">
							<use xlink:href="img/sprite.svg#chevron-right"></use>
						</svg>
					</div>
				</div>
				<!-- end .wrap-slider-->
				<div class="wrap-slider clients-logos">
					<div class="swiper">
						<ul class="swiper-wrapper">
							<li class="swiper-slide"><img src="img/clients/sitescape.svg" alt="Sitescape" /></li>
							<li class="swiper-slide"><img src="img/clients/e.png" alt="E" /></li>
							<li class="swiper-slide"><img src="img/clients/digitalsail.svg" alt="DigitalSail" /></li>
							<li class="swiper-slide"><img src="img/clients/techwave.svg" alt="Techwave" /></li>
							<li class="swiper-slide"><img src="img/clients/sitescape.svg" alt="Sitescape" /></li>
							<li class="swiper-slide"><img src="img/clients/zener.png" alt="Зенер" /></li>
							<li class="swiper-slide"><img src="img/clients/digitalsail.svg" alt="DigitalSail" /></li>
							<li class="swiper-slide"><img src="img/clients/techwave.svg" alt="Techwave" /></li>
						</ul>
						<!-- end .swiper-wrapper-->
					</div>
					<!-- end .swiper-->
				</div>
				<!-- end .clients-logos-->
			</div>
			<!-- end .content-section-->


			<div class="content-section">
				<h2 class="h2">Популярные товары</h2>
				<div class="wrap-slider catalog-slider index-page">
					<div class="swiper">
						<div class="swiper-wrapper">
							<?php

							foreach ($filtered_products as $key => $staff) {

								if ($staff['staff_sort'] == 1) {
									echo '<div class="swiper-slide '. ($key > 7 ? 'pop-prod-slide hide-mobile' : '') .'">
								<div class="catalog-card"   alt="' . $staff['staff_title'] . '"  title="' . $staff['staff_title'] . '" > <a href="' . $staff['staff_href'] . '" class="image"><img class="to-scale img-preview" src="/img/' . $staff['staff_preview'] . '" alt="' . $staff['staff_title'] . '"  title="' . $staff['staff_title'] . '" /></a>
									<div class="text">
										<div class="name"><a class="name-preview" href="' . $staff['staff_href'] . ' "  alt="' . $staff['staff_title'] . '"  title="' . $staff['staff_title'] . '" >' . $staff['staff_title'] . '</a></div>
										<div class="avail ' . ($staff['staff_quantity'] > 0 ? 'green' : 'orange') . '">
						' . ($staff['staff_quantity'] > 0 ? 'В наличии' : 'По запросу') . '
						</div>
										<div class="bottom">
											<div class="price"><strong>' . $staff['staff_price1'] . ' </strong> ₽</div>
																		<a  href="' . $staff['staff_href'] . '" class="btn btn-green btn-link"><span>Подробнее</span></a>
								

											
										</div>
										<!-- end .bottom-->
									</div>
									<!-- end .text-->
								</div>
								<!-- end .catalog-card-->
							</div>';
								}
							}
							?>

							<!-- end .swiper-slide-->
						</div>
						<!-- end .swiper-wrapper-->
					</div>

					<div class="link-more">
                        <span class="btn btn-stroke-dark more-pop-prods-btn popProdsHidden" href="" onclick="togglePopProds()" style="--top: 286.31px; --left: 209.69px;"><span>Больше товаров</span></span>
                    </div>
					<!-- end .swiper-->
					<div class="btn btn-stroke-grey slider-arrow prev swiper-button-disabled">
						<svg width="20" height="20">
							<use xlink:href="img/sprite.svg#chevron-left"></use>
						</svg>
					</div>
					<div class="btn btn-stroke-grey slider-arrow next">
						<svg width="20" height="20">
							<use xlink:href="img/sprite.svg#chevron-right"></use>
						</svg>
					</div>
				</div>
				<!-- end .wrap-slider-->
				<h2 class="h2 mob-center">Брендирование влагоактивируемой ленты Ванпак для вашей упаковки</h2>
				<ul class="trending">
					<li><a><img class="to-scale" src="img/trending/1.jpg" alt="Брендирование влагоактивируемой ленты" /></a></li>
					<li><a><img class="to-scale" src="img/trending/2.jpg" alt="Брендирование влагоактивируемой ленты" /></a></li>
					<li><a><img class="to-scale" src="img/trending/3.jpg" alt="Брендирование влагоактивируемой ленты" /></a></li>
					<li><a><img class="to-scale" src="img/trending/4.jpg" alt="Брендирование влагоактивируемой ленты" /></a></li>
					<li><a><img class="to-scale" src="img/trending/5.jpg" alt="Брендирование влагоактивируемой ленты" /></a></li>
					<li><a><img class="to-scale" src="img/trending/6.jpg" alt="Брендирование влагоактивируемой ленты" /></a></li>
					<li><a><img class="to-scale" src="img/trending/7.jpg" alt="Брендирование влагоактивируемой ленты" /></a></li>
					<li><a><img class="to-scale" src="img/trending/8.jpg" alt="Брендирование влагоактивируемой ленты" /></a></li>
				</ul>
				<!-- end .trending-->
			</div>
			<!-- end .content-section-->
			<div class="content-section bg-beige">
				<h2 class="h2 mob-center">Блог о эффективной и экологичной упаковке</h2>
				<?php
				require_once 'config.php';

				function truncate($string, $length = 110, $append = "&hellip;")
				{
					$string = trim($string);
					if (strlen($string) > $length) {
						$string = wordwrap($string, $length);
						$string = explode("\n", $string, 2);
						$string = $string[0] . $append;
					}
					return $string;
				}

				$news_table = $db->getAll("SELECT * FROM news ORDER BY news_date DESC LIMIT 9");
				?>

				<div class="wrap-slider blog-slider">
					<div class="swiper">
						<div class="swiper-wrapper">
							<?php foreach ($news_table as $newsItem): ?>
								<div class="swiper-slide">
									<a class="blog-card" href="/blog/<?php echo htmlspecialchars($newsItem['news_slug']); ?>">
										<div class="image">
											<img class="to-scale"
												src="/img/news/<?php echo $newsItem['news_id'] . '-' . $newsItem['news_preview']; ?>"
												alt="<?php echo htmlspecialchars($newsItem['news_title']); ?>">
										</div>
										<div class="text">
											<div class="name"><?php echo htmlspecialchars($newsItem['news_title']); ?></div>
											<div class="descr">
												<?php echo truncate(strip_tags($newsItem['news_text']), 110); ?>
											</div>
										</div>
									</a>
								</div>
								<!-- end .swiper-slide -->
							<?php endforeach; ?>
						</div>
						<!-- end .swiper-wrapper -->
					</div>
					<!-- end .swiper -->
					<div class="btn btn-stroke-grey slider-arrow prev swiper-button-disabled">
						<svg width="20" height="20">
							<use xlink:href="img/sprite.svg#chevron-left"></use>
						</svg>
					</div>
					<div class="btn btn-stroke-grey slider-arrow next">
						<svg width="20" height="20">
							<use xlink:href="img/sprite.svg#chevron-right"></use>
						</svg>
					</div>
				</div>
				<!-- end .wrap-slider-->
				<div class="link-more"><a href="/blog/" class="btn btn-stroke-dark"><span>Узнать больше</span></a></div>
			</div>
			<!-- end .content-section-->
			<div class="content-section faq-section">
				<h2 class="h2">Добро пожаловать в интернет-магазин упаковочных материалов &laquo;Ванпак&raquo;! Мы делаем мир вокруг нас лучше, предлагая качественный ассортимент упаковочных материалов, которые соответствуют международным стандартам.</h2>
				<p>В интернет-магазине &laquo;Ванпак&raquo; есть все необходимое для упаковки: начиная от сотовой крафт бумаги и водоактивируемой ленты и до безопасных и удобных диспенсеров. Вы найдете всё, что вам нужно для упаковки, независимо от того, являетесь ли вы владельцем малого бизнеса или представителем крупной корпорации или холдинга. Каждый товар в нашем каталоге проходит строгий контроль качества, что гарантирует вам надежность и безопасность его использования.</p>
				<p><b>Среди наших предложений:</b></p>
				<ul>
					<li><a href="/products/water-activated_adhesive_tape/" title="Водоактивируемая лента" alt="Водоактивируемая лента">Водоактивируемая лента</a>. Решение для надежной фиксации упаковок, обеспечивающее высокую степень герметичности и защиты.</li>
					<li><a href="/products/honeycomb_paper/" title="Сотовая бумага" alt="Сотовая бумага">Сотовая бумага</a>. Универсальный материал для упаковки и защиты хрупких, стеклянных и бьющихся товаров от повреждений.</li>
					<li><a href="/products/packing_kraft_paper/" title="Крафт бумага" alt="Крафт бумага">Крафт бумага</a>. Экологически чистый и прочный упаковочный материал, подходящий для обертывания, заполнения тары и защиты товаров.</li>
					<li><a href="/products/manual_tape_dispensers/" title="Ручные диспенсеры" alt="Ручные диспенсеры">Ручные</a> и <a href="/products/electric_tape_dispensers/" title="электрические диспенсеры" alt="электрические диспенсеры">электрические диспенсеры</a>. Удобные устройства для быстрого и качественного нанесения упаковочной ленты, которые ускоряют рабочие процессы.</li>
					<li><a href="/products/cellular_paper_dispensers/" title="Диспенсеры для сотовой бумаги" alt="Диспенсеры для сотовой бумаги">Диспенсеры для сотовой бумаги</a>. Инструмент, позволяющий легко и эффективно нарезать, и применять сотовую бумагу, обеспечивая процессу упаковки высокую эффективность.</li>
				</ul>
				<p>Сделав шаг к удобному упаковочному материалу с &laquo;Ванпак&raquo;, вы позволяете вашему бизнесу сосредоточиться на главном – на росте и развитии, в то время как мы заботимся о каждой детали упаковки.</p>

				<dl class="faq-list">
					<dt class="faq-title">Преимущества оптовых закупок в &laquo;Ванпак&raquo;</dt>
					<dd class="faq-descr">
						<div>
							<p>Покупка упаковочных материалов оптом — это стратегически важный шаг для бизнеса, стремящегося к максимизации эффективности и сокращению затрат. С &laquo;Ванпак&raquo; вы получаете целый ряд преимуществ, которые внесут вклад в ваш бизнес.</p>
							<ol>
								<li><b>Персональный менеджер на каждом этапе закупки</b>, понимающий ваши задачи.</li>
								<li><b>Глубокое погружение в особенности бизнеса</b> клиента при подборе упаковочных материалов.</li>
								<li><b>Своевременная доставка</b>, исключающая риски задержек и обеспечивающая бесперебойную работу.</li>
								<li><b>Индивидуальные брендированные решения</b> позволяющие отстроить вашу упаковку от конкурентов.</li>
								<li><b>Регулярные поставки и обновляемый ассортимент</b>, что гарантирует наличие необходимых товаров на нашем складе.</li>
							</ol>
							<p>Доверяя нам, вы получаете надежную поддержку на каждом этапе сотрудничества.</p>




						</div>
					</dd>
					<!-- end .faq-descr-->
					<dt class="faq-title">Как выбрать подходящую упаковку?</dt>
					<dd class="faq-descr">
						<div>
							<p>Выбор упаковочных материалов может показаться трудоемкой задачей, но мы поможем. Прежде всего, определите тип вашего товара: его габариты, вес и особенности.</p>
							<p>Сотовая и крафт бумага идеально подойдут для упаковки:</p>
							<ul>
								<li>хрупкой стеклянной посуды;</li>
								<li>электроники и гаджетов;</li>
								<li>антикварных предметов и коллекционных изделий;</li>
								<li>бытовой химии, парфюма, косметических средств в стекле или пластике;</li>
								<li>одежды и обуви.</li>
							</ul>
							<p>Водоактивируемая лента — отличный выбор для запечатывания картонных коробок, обеспечивающий надежное склеивание и защиту содержимого.</p>
							<p>Средства автоматизации упаковочного процесса, диспенсеры, которые помогают сократить влияние человека на процессы, повышая скорость и точность работы.</p>
							<p>Убедитесь, что ваш бизнес идет в ногу со временем и заботится о природе. Выбирая &laquo;Ванпак&raquo; - вы выбираете надежного партнера в мире экологичной упаковки!</p>

						</div>
					</dd>
					<!-- end .faq-descr-->
					<dt class="faq-title">Какой минимальный объем заказа в интернет-магазине &laquo;Ванпак&raquo;?</dt>
					<dd class="faq-descr">
						<div>Минимальный объем заказа зависит от конкретного продукта и может варьироваться от 1 до 1000 штук, или больше. Подробности можно узнать на странице каждого товара.</div>
					</dd>
					<!-- end .faq-descr-->

					<dt class="faq-title">Что включает в себя обслуживание клиентов при оптовых закупках в &laquo;Ванпак&raquo;?</dt>
					<dd class="faq-descr">
						<div>Мы предоставляем персонального менеджера, который учитывает особенности вашего бизнеса, контролирует все этапы доставки товара, и предлагает индивидуальные брендинговые решения.



						</div>
					</dd>
					<!-- end .faq-descr-->
					<dt class="faq-title">Как помогает использование диспенсеров для упаковки товара?</dt>
					<dd class="faq-descr">
						<div>Диспенсеры упрощают процесс нанесения упаковочной ленты и сотовой бумаги, ускоряя рабочие процессы и повышая эффективность упаковки.



						</div>
					</dd>
					<!-- end .faq-descr-->
					<dt class="faq-title">Возможна ли печать логотипа и использование ленты в корпоративных цветах?</dt>
					<dd class="faq-descr">
						<div>Да, мы предлагаем индивидуальное брендирование. Вы можете заказать в &laquo;Ванпак&raquo; упаковочную ленту с логотипом и в ваших корпоративных цветах, что поможет выделить вашу компанию на рынке.



						</div>
					</dd>
					<!-- end .faq-descr-->
					<dt class="faq-title">Из чего изготовлены упаковочные материалы &laquo;Ванпак&raquo;?</dt>
					<dd class="faq-descr">
						<div>Наши упаковочные материалы изготовлены из экологически чистого сырья, которое легко утилизируется.



						</div>
					</dd>
					<!-- end .faq-descr-->
					<dt class="faq-title">Как &laquo;Ванпак&raquo; влияет на сохранение природы?</dt>
					<dd class="faq-descr">
						<div>Мы активно вносим вклад в охрану природы, отправляя часть средств от каждой продажи в фонд сохранения природы, который занимается посадкой деревьев. Таким образом, каждый покупатель &laquo;Ванпак&raquo; делает шаг в сторону возобновления природного ресурса, вместе с нами высаживая новое дерево.



						</div>
					</dd>
					<!-- end .faq-descr-->


				</dl>





				<p>&nbsp;</p>
				<h3 class="name">Наша цель - предоставить вам лучшую упаковку, которая не только защищает ваш товар от повреждений, но и способствует сохранению природы. Мы верим, что выбор упаковочного материала может сыграть ключевую роль в повышении привлекательности вашего продукта на рынке.</h3>







			</div>
			<!-- end .content-section-->
		</div>
		<!-- end .main-content-->
		<?php include "templates/new/footer.php"; ?>
		<script src="/js/jquery-3.7.1.min.js"></script>
		<script src="/js/jquery.inputmask.min.js"></script>
		<script src="/js/main.js"></script>
		<link href="/css/swiper-bundle.min.css" rel="stylesheet" type="text/css">
		<script src="/js/swiper-bundle.min.js"></script>
		<script src="/js/categories-slider.js"></script>
		<script src="/js/industries-slider.js"></script>
		<script src="/js/clients-logos.js"></script>
		<script src="/js/catalog-slider.js"></script>
		<script src="/js/blog-slider.js"></script>
		<script src="/js/faq-section.js"></script>
		<script src="/js/send_callback.js"></script>

		<script>
			const cartBtns = document.querySelectorAll('.cart-btn');
			const priceElement = document.querySelectorAll('.price');

			const retrievedObjectString = localStorage.getItem('cartObj');
			const retrievedObject = JSON.parse(retrievedObjectString);

			const objCart = retrievedObjectString?.length ? retrievedObject : {};

			priceElement.forEach((item) => {
				const num = item.textContent.replace(/\D/g, '');
				item.textContent = `${formattingNumber(num)} ₽`;
			});

			cartBtns.forEach((cartBtn, index) => {
				cartBtn.addEventListener('click', (e) => {
					e.preventDefault();
					e.stopPropagation();
					const slug = cartBtn.getAttribute('data-slug');
					objCart[slug] = objCart[slug] ? Number(objCart[slug]) + 1 : 1;
					localStorage.setItem('cartObj', JSON.stringify(objCart));

					onchangeCount();

					const modal = document.querySelector('#modal-cart');

					const imgModal = document.querySelector('.form-cart-product__img img');
					const titleModal = document.querySelector('.form-cart-product__title');
					const quantityModal = document.querySelector('.form-cart-product__qunatity');
					const priceModal = document.querySelector('.form-cart-product__price');
					const imgElement = document.querySelectorAll('.img-preview');
					const titleElement = document.querySelectorAll('.name-preview');
					const priceElement = document.querySelectorAll('.price');

					// const resultString = priceElement.split("шт")[1].match(/\d+/g);;

					imgModal.src = imgElement[index].src;
					titleModal.textContent = titleElement[index].textContent;
					quantityModal.textContent = `1 шт`;
					priceModal.textContent = priceElement[index].textContent;

					modal.classList.add('open');
					modal.setAttribute('open', 'open');
					modal.removeAttribute('inert');
				});
			});

			function onchangeCount() {
				const numElement = document.querySelector('.num');
				let value = 0;
				for (let key in objCart) {
					value += Number(objCart[key]);
				}

				if (value > 0) {
					numElement.style.display = 'block';
				}

				numElement.textContent = value;
			}

			function formattingNumber(num) {
				return Number(num).toLocaleString('ru-RU');
			}
		</script>

</body>

<style>
	.orange::before {
		background-color: orange;
	}

/*	@media only screen and (max-width: 639px) {
		.catalog-slider .swiper-slide:not(:nth-child(-n + 4)) {
			display: block !important;
		}
	}*/

	@media only screen and (min-width: 1000px) {

	  .link-more{
	    display: none!important;
	  }
	}
</style>

<script>
	
	function togglePopProds() {
  // Находим ссылку с классом more-pop-prods-btn
  const link = document.querySelector('.more-pop-prods-btn');
  
  // Проверяем, есть ли у ссылки класс popProdsHidden
  if (link.classList.contains('popProdsHidden')) {
    // Если класс есть:
    // 1. Меняем текст ссылки на "Скрыть товары"
    link.textContent = 'Скрыть товары';
    
    // 2. У всех элементов с классом swiper-slide удаляем класс hide-mobile
    const slides = document.querySelectorAll('.pop-prod-slide');
    slides.forEach(slide => {
      slide.classList.remove('hide-mobile');
    });
    
    // 3. Удаляем класс popProdsHidden у ссылки
    link.classList.remove('popProdsHidden');
  } else {
    // Если класса нет:
    // 1. Меняем текст ссылки на "Показать товары"
    link.textContent = 'Показать товары';
    
    // 2. Добавляем класс hide-mobile для элементов swiper-slide с индексом > 7
    const slides = document.querySelectorAll('.pop-prod-slide');
    slides.forEach((slide, index) => {
    	console.log(index);
      if (index > 7) {
        slide.classList.add('hide-mobile');
      }
    });
    
    // 3. Добавляем класс popProdsHidden к ссылке
    link.classList.add('popProdsHidden');
  }
}
</script>

</html>