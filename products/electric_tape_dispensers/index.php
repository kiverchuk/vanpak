<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");


if (!empty($_GET['staff'])) {
	if (substr($_GET['staff'], -1) == "/") $_GET['staff'] = substr($_GET['staff'], 0, -1);

	if (!$staff = $db->getRow("SELECT * FROM product2 WHERE staff_slug = ?s", $_GET['staff'])) {
		header("location: /404/");
		die();
	}
	$title = $staff['staff_meta_title'];
	$meta_keywords = $staff['staff_meta_keywords'];
	$meta_desription = $staff['staff_meta_description'];

	$staff_all = $db->getAll("SELECT * FROM product2");

	$adjacent_staff = $db->getAll("SELECT product2.*, IF(staff_id >= ?i, staff_id - ?i, ?i - staff_id) AS diff FROM product2 WHERE staff_id <> ?i ORDER BY diff LIMIT 4", $staff['staff_id'], $staff['staff_id'], $staff['staff_id'], $staff['staff_id']);
} else {
	$staff_table = $db->getAll("SELECT * FROM product2");
	$title = "Купить электрические диспенсеры для ленты: цены";
	$staff_block[1] = $staff_table[0];
	$staff = $staff_block[1];
	$meta_keywords = "электрические диспенсеры водоактивируема лента";
	$meta_desription = "Электрические диспенсеры для водоактивируемой ленты по выгодной стоимости от 392 800 ₽. ⭐Опт и розница, ⭐Сертифицированный товар, ⭐Гарантия производителя. Закажите диспенсер для нарезки лент и автоматизируйте процесс упаковки с удовольствием. ☎+7(800)333-1182";
}





?>

<!DOCTYPE HTML>
<html>

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
	<title><?php echo $title; ?></title>
	<meta name="keywords" content="<?php echo $meta_keywords; ?>">
	<meta name="description" content="<?php echo $meta_desription; ?>">
	<style>
		@import url('https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap');
	</style>
	<link href="../../css/style.css" rel="stylesheet" type="text/css">
	<link href="../../css/catalog.css" rel="stylesheet" type="text/css">
	<link href="../../../css/product.css" rel="stylesheet" type="text/css">
	<link href="../../css/about-section.css" rel="stylesheet" type="text/css">
	<link href="../../css/faq-section.css" rel="stylesheet" type="text/css">
	<?php include('../../templates/new/favicon.php'); ?>
</head>

<body>
	<div class="mainwrap">
		<?php include "../../templates/new/header.php"; ?>
		<div class="main-content">




			<?php
			if (isset($staff_table)) {


				echo '<div class="content-section">
					<nav class="breadcrumbs">
					<ul>
						<li><a href="/">Главная</a></li>
						<li><a href="/products/">Каталог</a></li>
					</ul>
				</nav>
				<!-- end .breadcrumbs-->
				<h1 class="page-title">Электрические диспенсеры для упаковочной ленты</h1>';
				echo '<ul class="catalog-grid">';

				$staff_table = $db->getAll("SELECT * FROM product2 ORDER BY staff_sorted");

				foreach ($staff_table as $staff) {

					if ($staff['staff_sort'] == 1) {
						echo ' <li>
						<div class="catalog-card">
							<a href="/products/electric_tape_dispensers/' . $staff['staff_slug'] . '" class="image"><img class="to-scale" src="/img/product/preview/electric_tape_dispensers/' . $staff['staff_id'] . '-' . str_replace(".jpg", ".webp", $staff['staff_preview']) . '" alt="" /></a>
							<div class="text">
							<div class="name"><a href="/products/electric_tape_dispensers/' . $staff['staff_slug'] . '" >' . $staff['staff_title'] . '</a></div>
								 <ul class="sizes">';

						$sizes = explode(',', $staff['staff_dob']);
						foreach ($sizes as $size) {
							echo '<li>' . htmlspecialchars($size) . '</li>';
						}

						echo '  </ul>
						<div class="avail ' . ($staff['staff_quantity'] > 0 ? 'green' : 'orange') . '">
						' . ($staff['staff_quantity'] > 0 ? 'В наличии' : 'По запросу') . '
						</div>
							<div class="bottom">
								<div class="price">' . $staff['staff_post'] . ' ₽</div>
														<a  href="/products/electric_tape_dispensers/' . $staff['staff_slug'] . '" class="btn btn-green btn-link"><span>Подробнее</span></a>

							</div>
							<!-- end .bottom-->
							</div>
							<!-- end .text-->
						</div>
						<!-- end .catalog-card-->
					</li>';
					}
				}

				echo '</ul>	</div>
				';
			} else {

				echo '	<div class="content-section product-section">
				<div class="product-head">
					<nav class="breadcrumbs">
						<ul>
							<li><a href="/index2.php">Главная</a></li>
							<li><a href="/products/">Каталог</a></li>
							<li><a href="/products/electric_tape_dispensers/">Электрические диспенсеры для Ванпак ленты</a></li>
						</ul>
					</nav>
					<!-- end .breadcrumbs-->
					<h1 class="h1">' . $staff['staff_title'] . '</h1>
					<!--<div class="art">Артикул: ' . $staff['staff_slug'] . '</div>-->
						<div class="avail ' . ($staff['staff_quantity'] > 0 ? 'green' : 'orange') . '">
						' . ($staff['staff_quantity'] > 0 ? 'В наличии' : 'По запросу') . '
						</div>

					<div class="price">' . $staff['staff_post'] . ' ₽</div>';




				$sizes = explode(',', $staff['staff_dob']);
				array_pop($sizes);
				if (!empty($sizes)) {
					echo '<div class="checks sizes">
				<div class="title">Размеры <span class="pic-help"></span><span style="display: none">Size: Length (L) x Width (W) x Depth (D).<br>
						For visual reference <a>see size guides</a>.<br>
						Production can vary by +/- 5% tolerance on color, size and weight.</span></div>
				<ul class="list">';

					foreach ($sizes as $size) {
						$link = '';

						foreach ($staff_all as $staff_item) {
							if ($size == $staff_item['staff_size']) {
								$link = $staff_item['staff_slug'];
								break;
							}
						}


						if ($size == $staff['staff_size']) {
							echo '<li>
							<label>
								<input type="radio" name="size" checked>
								<span class="btn btn-check"><span>' . htmlspecialchars(trim($size)) . '</span></span></label>
						</li>';
						} else {
							echo '<li>
						<label>
							<input type="radio" name="size" >
								<a href="/products/electric_tape_dispensers/' . htmlspecialchars($link) . '">
							<span class="btn btn-check"><span>' . htmlspecialchars(trim($size)) . '</span></span></a></label>
					</li>';
						}
					}

					echo '</ul>
			</div>';
				}


				$series = explode(',', $staff['staff_series_all']);
				array_pop($series);
				if (!empty($series)) {
					echo '<div class="checks sizes">
				<div class="title">Серия <span class="pic-help"></span><span style="display: none">Size: Length (L) x Width (W) x Depth (D).<br>
						For visual reference <a>see size guides</a>.<br>
						Production can vary by +/- 5% tolerance on color, size and weight.</span></div>
				<ul class="list">';

					foreach ($series as $size) {
						$link = '';

						foreach ($staff_all as $staff_item) {
							if ($size == $staff_item['staff_series']) {
								$link = $staff_item['staff_slug'];
								break;
							}
						}


						if ($size == $staff['staff_series']) {
							echo '<li>
							<label>
								<input type="radio" name="series" checked>
								<span class="btn btn-check"><span>' . htmlspecialchars(trim($size)) . '</span></span></label>
						</li>';
						} else {
							echo '<li>
						<label>
							<input type="radio" name="series" >
								<a href="/products/electric_tape_dispensers/' . htmlspecialchars($link) . '">
							<span class="btn btn-check"><span>' . htmlspecialchars(trim($size)) . '</span></span></a></label>
					</li>';
						}
					}

					echo '</ul>
			</div>';
				}



				if (isset($staff_table)) {
					echo '';
				} else {
					$colors = explode(',', $staff['staff_mail']);
					array_pop($colors);
					if (!empty($colors)) {
						echo '	<div class="checks colors">
							<div class="title">Цвет: <span class="name-here">Зеленый</span></div>
							<ul class="list">';

						foreach ($sizes as $size) {
							$link = '';
							$active = 1;

							foreach ($staff_all as $staff_item) {
								if ($size == $staff_item['staff_size'] && $staff['staff_series'] == $staff_item['staff_series'] && $staff['staff_incline'] == $staff_item['staff_incline']) {
									$link = $staff_item['staff_slug'];
									$active = $staff_item['staff_sort'];
									break;
								}
							}



							if ($size == $staff['staff_size']) {
								echo '<li>
									<label>
										<input type="radio" name="size" checked>
										<span class="btn btn-check"><span>' . htmlspecialchars(trim($size)) . '</span></span></label>
								</li>';
							} else {

								if ($active == 1) {
									echo '<li>
								<label>
									<input type="radio" name="size" >
										<a href="/products/water-activated_adhesive_tape/' . htmlspecialchars($link) . '">
									<span class="btn btn-check"><span>' . htmlspecialchars(trim($size)) . '</span></span></a></label>
							</li>';
								}
							}
						}


						echo '</ul>
						</div>';
					}

					$quantity = isset($_GET['quantity']) ? $_GET['quantity'] : null;
					$title = isset($_GET['title']) ? $_GET['title'] : null;

					echo '
						<!--<div class="avail ' . ($staff['staff_quantity'] > 0 ? 'green' : 'orange') . '">
						' . ($staff['staff_quantity'] > 0 ? 'В наличии' : 'По запросу') . '
						</div>-->
						<div class="background">
						<div class="buy">
							<div class="input input-num" data-max="' . ($staff['staff_quantity'] == 0 ? 99999 : $staff['staff_quantity']) . '">
								<div class="minus">-</div>
								<input type="text" inputmode="numeric" value="1">
								<div class="plus">+</div>
							</div>
							<!-- end .input-num-->
							
<a href="' . ($staff['staff_quantity'] > 0 ? '#modal-callback' : '/contacts/?quantity=' . urlencode($staff['staff_quantity']) . '&title=' . urlencode($staff['staff_title'])) . '" 
   class="btn btn-green btn-link js-modal ' . ($staff['staff_quantity'] > 0 ? 'cart-btn' : 'cart-btn-yellow') . '">
   <span>' . ($staff['staff_quantity'] > 0 ? 'В корзину' : 'Запросить') . '</span>
</a>								
						</div>
						<!-- end .buy-->

						<div class="price-current" style="font-size: 14px; padding-top: 15px;"></div>
						</div>

					<div class="product-graduation" >
					<div class="product-graduation__top">
					<span>Количество, шт.</span>
					<span>Цена с НДС</span>
					</div>
					<div class="product-graduation__body">
					' . ($staff['staff_grad1'] ? ' <div class="product-graduation__item ">
					<span>' . htmlspecialchars(trim($staff['staff_grad1'])) . '</span>
					<span>' . htmlspecialchars(trim($staff['staff_price1'])) . ' ₽ / шт</span>
					</div>' : '') . '
					' . ($staff['staff_grad2'] ? ' <div class="product-graduation__item ">
					<span>' . htmlspecialchars(trim($staff['staff_grad2'])) . '</span>
					<span>' . htmlspecialchars(trim($staff['staff_price2'])) . ' ₽ / шт</span>
					</div>' : '') . '
					' . ($staff['staff_grad3'] ? ' <div class="product-graduation__item ">
					<span>' . htmlspecialchars(trim($staff['staff_grad3'])) . '</span>
					<span>' . htmlspecialchars(trim($staff['staff_price3'])) . ' ₽ / шт</span>
					</div>' : '') . '
					' . ($staff['staff_grad4'] ? ' <div class="product-graduation__item ">
					<span>' . htmlspecialchars(trim($staff['staff_grad4'])) . '</span>
					<span>' . htmlspecialchars(trim($staff['staff_price4'])) . ' ₽ / шт</span>
					</div>' : '') . '
					</div>
					</div>';

					include "../../templates/new/wholesale_purchases.php";

					echo '
						<!--<div class="descr">
											<div>Водоактивируемая лента (также известная как WAT, клейкая лента, крафт-лента, бумажная лента, армированная лента и т.д.) предназначена для получения превосходного запечатывания гофрокартона, обеспечивая при этом преимущества, которых нет у других методов запечатывания коробок.</div>
									</div>
									<div class="swiper product-tags">
											<ul class="swiper-wrapper">
													<li class="swiper-slide"><span class="el">Перерабатывается</span></li>
													<li class="swiper-slide"><span class="el">Перерабатывается</span></li>
													<li class="swiper-slide"><span class="el">Перерабатывается</span></li>
											</ul>
									</div>-->
					</div>
					<!-- end .product-head-->';



					echo '<div class="product-gallery">
					<div class="wrap-slider product-gallery-main">
						<div class="swiper">
							<div class="swiper-wrapper">';


					if (!empty($staff['staff_preview'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/electric_tape_dispensers/' . $staff['staff_id'] . '-' . $staff['staff_preview'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview2'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/electric_tape_dispensers/' . $staff['staff_id'] . '-' . $staff['staff_preview2'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview3'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/electric_tape_dispensers/' . $staff['staff_id'] . '-' . $staff['staff_preview3'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview4'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/electric_tape_dispensers/' . $staff['staff_id'] . '-' . $staff['staff_preview4'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview5'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/electric_tape_dispensers/' . $staff['staff_id'] . '-' . $staff['staff_preview5'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_video'])) {
						echo '<div class="swiper-slide"><video loading="lazy" controls src="' . $staff['staff_video'] . '" poster="/img/product/electric_tape_dispensers/' . $staff['staff_id'] . '-' . $staff['staff_preview7'] . '"></video></div>';
					}
					// <div class="swiper-slide">
					// 	<video loading="lazy" controls src="https://www.w3schools.com/html/mov_bbb.mp4" poster="/img/temp/12.png"></video>
					// </div>

					if (!empty($staff['staff_cat'])) {
						$currentSuv = '&quot;mark1/3.jpg&quot;,&quot;mark1/4.jpg&quot;,&quot;mark1/5.jpg&quot;,&quot;mark1/6.jpg&quot;,&quot;mark1/7.jpg&quot;,&quot;mark1/8.jpg&quot;,&quot;mark1/9.jpg&quot;,&quot;mark1/10.jpg&quot;,&quot;mark1/11.jpg&quot;,&quot;mark1/12.jpg&quot;,&quot;mark1/13.jpg&quot;,&quot;mark1/14.jpg&quot;,&quot;mark1/15.jpg&quot;,&quot;mark1/16.jpg&quot;,&quot;mark1/17.jpg&quot;,&quot;mark1/18.jpg&quot;,&quot;mark1/19.jpg&quot;,&quot;mark1/20.jpg&quot;,&quot;mark1/21.jpg&quot;,&quot;mark1/22.jpg&quot;,&quot;mark1/23.jpg&quot;,&quot;mark1/24.jpg&quot;,&quot;mark1/1.jpg&quot;,&quot;mark1/2.jpg&quot;';
						$currentSuv = str_replace('mark1', $staff['staff_cat'], $currentSuv);
						$currentSuv = preg_replace('/\s+/', '', $currentSuv);
						echo '<div class="swiper-slide">
        <div class="cloudimage-360" id="gurkha-suv" data-speed="140"
             data-image-list-x="[' . $currentSuv . ']" 
             data-autoplay="true"> 
        </div>
        <script src="/js/js-cloudimage-360-view.min.js"></script>
      </div>';
					}





					echo '</div>
							<!-- end .swiper-wrapper-->
						</div>
						<!-- end .swiper-->
						<div class="btn btn-stroke-grey slider-arrow prev swiper-button-disabled">
							<svg width="20" height="20">
								<use xlink:href="/img/sprite.svg#chevron-left"></use>
							</svg>
						</div>
						<div class="btn btn-stroke-grey slider-arrow next">
							<svg width="20" height="20">
								<use xlink:href="/img/sprite.svg#chevron-right"></use>
							</svg>
						</div>
						<div class="slider-pagination"></div>
					</div>
					<!-- end .wrap-slider-->
					<div class="wrap-slider product-gallery-thumbs">
						<div class="swiper">
							<div class="swiper-wrapper">';


					if (!empty($staff['staff_preview']) && !empty($staff['staff_preview2']) || !empty($staff['staff_video'])) {
						if (!empty($staff['staff_preview'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/electric_tape_dispensers/' . $staff['staff_id'] . '-' . $staff['staff_preview'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview2'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/electric_tape_dispensers/' . $staff['staff_id'] . '-' . $staff['staff_preview2'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview3'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/electric_tape_dispensers/' . $staff['staff_id'] . '-' . $staff['staff_preview3'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview4'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/electric_tape_dispensers/' . $staff['staff_id'] . '-' . $staff['staff_preview4'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview5'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/electric_tape_dispensers/' . $staff['staff_id'] . '-' . $staff['staff_preview5'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview7'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/electric_tape_dispensers/' . $staff['staff_id'] . '-' . $staff['staff_preview7'] . '" alt="" /><span class="circle bg-play"></span></div>';
						}
						if (!empty($staff['staff_cat'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/electric_tape_dispensers/' . $staff['staff_id'] . '-' . $staff['staff_preview6'] . '" alt="" /><span class="circle bg-360"></span></div>';
						}
					}







					echo '</div>
							<!-- end .swiper-wrapper-->
						</div>
						<!-- end .swiper-->
					</div>
					<!-- end .wrap-slider-->
				</div>';





					echo '<div class="product-content">
						<div class="wrap-slider product-nav">
							<div class="swiper">
								<ul class="swiper-wrapper">
									<li class="swiper-slide"><a href="#description">Описание</a></li>
									<li class="swiper-slide"><a href="#specifications">Характеристики</a></li>
									<li class="swiper-slide"><a href="#how-it-works">Как это работает</a></li>
									<li class="swiper-slide"><a href="#gallery">Галерея</a></li>
								</ul>
								<!-- end .swiper-wrapper-->
							</div>
						</div>
						<!-- end .product-nav-->';

					echo $staff['staff_description'];

					echo '		<!-- end .product-content-wrap-->
					</div>
					<!-- end .product-content-->
				</div>';
				}
			}
			?>
			<!-- end .catalog-grid-->

			<!-- end .content-section-->
			<div class="content-section faq-section ">
				<?php
				if (isset($staff_table)) {
					echo '<div style="background: var(--bg-grey); border-radius: 24px; padding: 24px" class="bg">
						<h2 class="h2">Электрические диспенсеры для упаковочной ленты</h2>
				<p>Электрические диспенсеры для упаковочной ленты — это инновационное оборудование, которое значительно упрощает процесс упаковки и повышает его эффективность. Эти устройства автоматизируют подачу ленты, значительно сокращая время на выполнение упаковочных операций.</p>
				<p>В каталоге от Ванпак представлены электрические диспенсеры, которые подходят для предприятий, отправляющих ежедневно сотни и тысячи посылок.</p>
					<dl class="faq-list">
						<h3 class="faq-title">Преимущества электрических диспенсеров</h3>
						<dd class="faq-descr">
							<p>За счёт своей способности значительно ускорять процессы упаковки, электрические диспенсеры стали неотъемлемой частью логистических и крупных торговых предприятий. Их применение повышает эффективность работы, сводя к минимуму затраты времени и ресурсов.</p>
							<p>Основные плюсы использования электрических диспенсеров:</p>
							<ul>
								<li>Быстрая и непрерывная подача ленты. Автоматические диспенсеры повышают скорость упаковки и снижают затраты на рабочую силу.</li>
								<li>Ровное натяжение и точный отрез водоактивируемой ленты. Это улучшает качество упаковки и защищает товары от повреждений.</li>
								<li>Легкость в использовании. Диспенсеры требуют минимального обучения для персонала и доступны даже для начинающим упаковщикам, благодаря интуитивно понятным панелям управления.</li>
								<li>Сокращение расхода упаковочной ленты. Они предотвращают излишки и порчу материала, что способствует оптимизации затрат.</li>
							</ul>
							<p>Электрические диспенсеры — это решение для бизнеса, ежедневно стремящегося к повышению эффективности упаковочных процессов. Вложения в оборудование для автоматизации помогает вам улучшить качество обработки посылок и оптимизировать затраты на расходный материал.</p>
						</dd>
						<!-- end .faq-descr-->
						<h3 class="faq-title">Кому подходят электрические диспенсеры </h3>
						<dd class="faq-descr">
							<p>Электрические диспенсеры подходят для предприятий различного масштаба и профиля. Их применяют как на производстве, так и при складских операциях, где ежедневно требуется быстрая и качественная упаковка товаров. Особенно актуальны автоматические диспенсеры для компаний, занимающихся логистикой, дистрибуцией и электронной коммерцией.</p>
							<p>Малые и средние предприятия, улучшающие свои операционные процессы и увеличивающие объемы производства, также по достоинству оценят преимущества использования диспенсеров. Автоматика диспенсера позволяет значительно сократить время упаковки и минимизировать затраты на рабочую силу.</p>
							<p>В итоге, электрические диспенсеры подходят как для крупных производств, так и для среднего бизнеса, желающих повысить свою конкурентоспособность. Универсальность и эффективность делают электрические диспенсеры для ленты важным инструментом в современном бизнесе.</p>
						</dd>
						<!-- end .faq-descr-->
						<h3 class="faq-title">Преимущества работы с Ванпак</h3>
						<dd class="faq-descr">
							<p>Сотрудничая с компанией Ванпак, вы получаете высококачественные электрические диспенсеры, которые отвечают международным требованиям рынка. Наша команда профессионалов готова помочь выбрать подходящую модель, исходя из специфики вашего предприятия.</p>
							<p>С нами выгодно, потому что каждый клиент получает:</p>
							<ul>
								<li>Комплексное сопровождение: установку, настройку и обучение персонала.</li>
								<li>Конкурентоспособные цены и гибкие условия сотрудничества.</li>
								<li>Оперативную доставку и послепродажное обслуживание.</li>
							</ul>
							<p>Такие условия позволят вам сосредоточиться на развитии вашего бизнеса, а качество упаковочных процессов доверить нашим электрическим диспенсерам.</p>
						</dd>
						<!-- end .faq-descr-->
					</dl>








				</div>';
				} else {
					echo $staff['staff_info'];
				}
				?>
			</div>



			<!-- end .content-section-->
		</div>
		<!-- end .main-content-->
		<?php include "../../templates/new/footer.php"; ?>
		<script src="../../js/jquery-3.7.1.min.js"></script>
		<script src="../../js/jquery.inputmask.min.js"></script>
		<script src="../../js/main.js"></script>
		<link href="../../css/swiper-bundle.min.css" rel="stylesheet" type="text/css">
		<script src="../../js/swiper-bundle.min.js"></script>
		<script src="../../js/product.js"></script>
		<script src="../../js/catalog-slider.js"></script>
		<script src="../../js/popper.min.js"></script>
		<script src="../../js/tippy-bundle.umd.js"></script>
		<script src="../../js/pic-help.js"></script>
		<script src="../../../js/input-num.js"></script>
		<script src="../../js/cart-added.js"></script>
		<script src="../../js/faq-section.js"></script>

</body>

<style>
	.sizes a {
		color: inherit;
		text-decoration: none;
		outline: none;
		cursor: pointer;
	}

	.orange::before {
		background-color: orange;
	}

	@media only screen and (min-width: 1000px) {
		.product-gallery-thumbs .swiper-slide img {

			cursor: pointer;
		}
	}

	@media only screen and (min-width: 1000px) {
		.product-gallery-thumbs .swiper-slide:after {
			border: 3px solid var(--white);
			transition: opacity 0.4s ease;
			opacity: 0;
		}
	}

	@media only screen and (min-width: 1000px) {
		.product-head {

			height: auto;

			max-height: fit-content;
		}
	}
</style>

</html>