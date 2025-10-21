<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");


if (!empty($_GET['staff'])) {
	if (substr($_GET['staff'], -1) == "/") $_GET['staff'] = substr($_GET['staff'], 0, -1);

	if (!$staff = $db->getRow("SELECT * FROM staff WHERE staff_slug = ?s", $_GET['staff'])) {
		header("location: /404/");
		die();
	}
	$title = $staff['staff_meta_title'];
	$meta_keywords = $staff['staff_meta_keywords'];
	$meta_desription = $staff['staff_meta_description'];

	$staff_all = $db->getAll("SELECT * FROM staff");


	if ($staff['staff_sort'] == 0) {
		header("Location: /404.php");
	}

	$adjacent_staff = $db->getAll("SELECT staff.*, IF(staff_id >= ?i, staff_id - ?i, ?i - staff_id) AS diff FROM staff WHERE staff_id <> ?i ORDER BY diff LIMIT 4", $staff['staff_id'], $staff['staff_id'], $staff['staff_id'], $staff['staff_id']);
} else {
	$staff_table = $db->getAll("SELECT * FROM staff");
	$title = "Ручные диспенсеры для упаковочной ленты: цены";
	$staff_block[1] = $staff_table[0];
	$staff = $staff_block[1];
	$meta_keywords = "ручные диспенсеры для водоактивируемой ленты";
	$meta_desription = "Купить ручные диспенсеры для водоактивируемой ленты по выгодной стоимости в компании Ванпак. ⭐Опт и розница, ⭐Сертифицированный товар, ⭐Гарантия производителя. Проведем консультацию и предложим лучшее решение из каталога. ☎+7(800)333-1182";
}





?>
<!DOCTYPE HTML>
<html>

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
	<title><?php echo $title; ?></title>
	<meta name="description" content="<?php echo $meta_desription; ?>">
	<meta name="keywords" content="<?php echo $meta_keywords; ?>">
	<style>
		@import url('https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap');
	</style>
	<link href="../../css/style.css" rel="stylesheet" type="text/css">
	<link href="../../css/catalog.css" rel="stylesheet" type="text/css">
	<link href="../../../css/product.css" rel="stylesheet" type="text/css">
	<link href="../../css/about-section.css" rel="stylesheet" type="text/css">
	<link href="../../css/faq-section.css" rel="stylesheet" type="text/css">
	<link href="../css/cart.css" rel="stylesheet" type="text/css">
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
				<h1 class="page-title">Ручные диспенсеры для Ванпак ленты</h1>';
				echo '<ul class="catalog-grid">';

				$staff_table = $db->getAll("SELECT * FROM staff ORDER BY staff_sorted");
				$displayed_series = [];

				foreach ($staff_table as $staff) {
					// Check if the staff is of the specified sort type
					if ($staff['staff_sort'] == 1) {
						// Check if this series has already been displayed
						if (!in_array($staff['staff_series'], $displayed_series)) {
							// Mark this series as displayed
							$displayed_series[] = $staff['staff_series'];




							$isSlug = []; // Новый массив для хранения slug и size

							foreach ($staff_table as $staff2) {
								if ($staff2['staff_sort'] == 1 && $staff2['staff_series'] == $staff['staff_series']) {
									$isSlug[] = [
										'slug' => $staff2['staff_slug'],
										'size' => $staff2['staff_incline']
									];
								}
							}





							// Render the card
							echo '<li>
                <div class="catalog-card">
                    <a href="/products/manual_tape_dispensers/' . $staff['staff_slug'] . '" class="image">
                        <img class="to-scale" src="/img/staff/preview/' . $staff['staff_id'] . '-' . str_replace(".jpg", ".webp", $staff['staff_preview']) . '" alt="" />
                    </a>
                    <div class="text">
                        <div class="name"><a href="/products/manual_tape_dispensers/' . $staff['staff_slug'] . '" >' . $staff['staff_short'] . '</a></div>
                        <ul class="sizes">';
							// Get sizes and display them
							$sizes = explode(',', $staff['staff_dob']);
							foreach ($isSlug as $size) {
								echo '<a class="size-link" href="/products/manual_tape_dispensers/' . $size['slug'] . '">' . htmlspecialchars($size['size']) . '</a>';
							}
							echo '  </ul>
                    <div class="avail ' . (is_array($isSlug) && count($isSlug) > 0 ? 'green' : 'orange') . '">
                        ' . (is_array($isSlug) && count($isSlug) > 0 ? 'В наличии' : 'По запросу') . '
                    </div>
                    <div class="bottom">
                        <div class="price">От ' . $staff['staff_price1'] . ' ₽</div>
                        <a href="/products/manual_tape_dispensers/' . $staff['staff_slug'] . '" class="btn btn-green btn-link"><span>Подробнее</span></a>
                    </div>
                    <!-- end .bottom-->
                </div>
                <!-- end .text-->
            </div>
            <!-- end .catalog-card-->
        </li>';
						}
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
							<li><a href="/products/manual_tape_dispensers/">Ручные диспенсеры для Ванпак ленты</a></li>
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
						echo '<li>
						<label>
							<input type="radio" name="size" checked>
							<span class="btn btn-check"><span>' . htmlspecialchars(trim($size)) . '</span></span></label>
					</li>';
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

						foreach ($colors as $color) {
							$colorElements = explode('-', $color);

							$link = '';
							$isStock = true;

							foreach ($staff_all as $staff_item) {
								if ($colorElements[0] == $staff_item['staff_incline']) {
									$link = $staff_item['staff_slug'];
									if ($staff_item['staff_sort'] == 0) {
										$isStock = false;
									}

									break;
								}
							}

							if ($isStock == false) {
								continue;
							}

							if ($colorElements[0] == $staff['staff_incline']) {
								echo '	<li>
							<label>
								<input  type="radio" name="color" data-name="' . htmlspecialchars(trim($colorElements[0])) . '" checked>
								<span class="btn btn-check"><span style="background-color: ' . htmlspecialchars(trim($colorElements[1])) . '">' . htmlspecialchars(trim($colorElements[0])) . '</span></span></label>
						</li>';
							} else {
								echo '	<li>
			
						<label>
								<input type="radio" name="color" data-name="' . htmlspecialchars(trim($colorElements[0])) . '" >
											<a href="/products/manual_tape_dispensers/' . htmlspecialchars($link) . '">
								<span class="btn btn-check"><span style="background-color: ' . htmlspecialchars(trim($colorElements[1])) . '">' . htmlspecialchars(trim($colorElements[0])) . '</span></span></a></label>
							
						</li>';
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
						</div>--><br/>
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

						<div class="price-current" style="font-size: 14px; padding-top: 15px"></div>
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
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/staff/' . $staff['staff_id'] . '-' . $staff['staff_preview'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview2'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/staff/' . $staff['staff_id'] . '-' . $staff['staff_preview2'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview3'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/staff/' . $staff['staff_id'] . '-' . $staff['staff_preview3'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview4'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/staff/' . $staff['staff_id'] . '-' . $staff['staff_preview4'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview5'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/staff/' . $staff['staff_id'] . '-' . $staff['staff_preview5'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_video'])) {
						echo '<div class="swiper-slide"><video loading="lazy" controls src="' . $staff['staff_video'] . '" poster="/img/staff/' . $staff['staff_id'] . '-' . $staff['staff_preview7'] . '"></video></div>';
					}
					// <div class="swiper-slide">
					// 	<video loading="lazy" controls src="https://www.w3schools.com/html/mov_bbb.mp4" poster="/img/temp/12.png"></video>
					// </div>

					if (!empty($staff['staff_cat'])) {
						$currentSuv = '&quot;mark1/3.jpg&quot;,&quot;mark1/4.jpg&quot;,&quot;mark1/5.jpg&quot;,&quot;mark1/6.jpg&quot;,&quot;mark1/7.jpg&quot;,&quot;mark1/8.jpg&quot;,&quot;mark1/9.jpg&quot;,&quot;mark1/10.jpg&quot;,&quot;mark1/11.jpg&quot;,&quot;mark1/12.jpg&quot;,&quot;mark1/13.jpg&quot;,&quot;mark1/14.jpg&quot;,&quot;mark1/15.jpg&quot;,&quot;mark1/16.jpg&quot;,&quot;mark1/17.jpg&quot;,&quot;mark1/18.jpg&quot;,&quot;mark1/19.jpg&quot;,&quot;mark1/20.jpg&quot;,&quot;mark1/21.jpg&quot;,&quot;mark1/22.jpg&quot;,&quot;mark1/23.jpg&quot;,&quot;mark1/24.jpg&quot;,&quot;mark1/1.jpg&quot;,&quot;mark1/2.jpg&quot;';
						$currentSuv = str_replace('mark1', $staff['staff_cat'], $currentSuv);
						$currentSuv = preg_replace('/\s+/', '', $currentSuv);
						echo '<div class="swiper-slide">
        <div class="cloudimage-360" id="gurkha-suv"  data-speed="140"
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
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/staff/' . $staff['staff_id'] . '-' . $staff['staff_preview'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview2'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/staff/' . $staff['staff_id'] . '-' . $staff['staff_preview2'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview3'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/staff/' . $staff['staff_id'] . '-' . $staff['staff_preview3'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview4'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/staff/' . $staff['staff_id'] . '-' . $staff['staff_preview4'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview5'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/staff/' . $staff['staff_id'] . '-' . $staff['staff_preview5'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview7'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/staff/' . $staff['staff_id'] . '-' . $staff['staff_preview7'] . '" alt="" /><span class="circle bg-play"></span></div>';
						}
						if (!empty($staff['staff_cat'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/staff/' . $staff['staff_id'] . '-' . $staff['staff_preview6'] . '" alt="" /><span class="circle bg-360"></span></div>';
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

			<div class="content-section faq-section ">
				<div style="background: var(--bg-grey); border-radius: 24px; padding: 24px" class="bg">
					<h2 class="h2">Ручные диспенсеры для упаковочной ленты</h2>
					<p>Диспенсеры для упаковочной ленты значительно упрощают и ускоряют процесс, снижая трудозатраты и улучшая качество работы.</p>
					<p>В каталоге ручных диспенсеров от Ванпак представлены различные модели, подходящие как для небольших предприятий, так и для крупных торговых и логистических компаний.</p>
					<dl class="faq-list">
						<h3 class="faq-title">Диспенсеры для ленты – эффективная оптимизация упаковки грузов</h3>
						<dd class="faq-descr">
							<p>Использование диспенсеров для водоактивируемой клейкой ленты упрощает процесс упаковки. Они сделаны с учетом удобства в работе, поэтому обеспечивают быстрое и надежное наклеивание ленты на коробки и другую упаковку.</p>
							<p>Диспенсеры для упаковочной ленты значительно сокращают время, затрачиваемое на упаковочный процесс, повышают производительность труда и уменьшают количество упаковочных материалов, что в конечном итоге приводит к снижению затрат.</p>

						</dd>
						<!-- end .faq-descr-->
						<h3 class="faq-title">Преимущества диспенсеров для водоактивируемой ленты перед оборудованием для скотча</h3>
						<dd class="faq-descr">
							<p>Выбор ручного диспенсера для водоактивируемой ленты имеет свои плюсы по сравнению с моделями для скотча. Наши покупатели и партнеры выделяют несколько причин, по которым они отдают предпочтение оборудованию для упаковки товаров от компании Ванпак:</p>
							<ul>
								<li><strong>Экономия времени.</strong> Диспенсеры для водоактивируемой ленты работают быстрее и требуют меньше усилий.</li>
								<li><strong>Устойчивость к внешним факторам:</strong> Водоактивируемая лента лучше защищает упаковку от влаги и перепадов температуры.</li>
								<li><strong>Прочность соединения:</strong> Диспенсеры работают с водоактивируемой лентой, которая обеспечивает надежное склеивание, снижая риск повреждения товара при его доставке.</li>
								<li><strong>Экологичность.</strong> В упаковочном процессе используется безопасный для окружающей среды материал.</li>
								<li><strong>Удобство в работе:</strong> Некоторые модели оснащены автоматическими механизмами, что делает процесс упаковки товара простым и удобным для сотрудника склада.</li>
							</ul>
							<p>Выбрав ручной диспенсер для водоактивируемой клейкой ленты в Ванпак, вы в разы улучшаете как эффективность упаковочного процесса, так и повышаете качество защиты ваших отправлений.</p>
						</dd>
						<!-- end .faq-descr-->
						<h3 class="faq-title">Какие виды диспенсеров для упаковки товара мы предлагаем</h3>
						<dd class="faq-descr">
							<p>В каталоге Ванпак вы найдете широкий ассортимент ручных диспенсеров для упаковочной водоактивируемой ленты (WAT, клейкая лента, крафт-лента или армированная лента).</p>
							<p>У нас вы сможете выбрать как ручные модели для небольших объемов упаковки, применяемые в магазинах и офисах, так и автоматические устройства для высокой производительности на крупных складах и в логистических компаниях. Диспенсеры доступны в разных цветах, поэтому можно подобрать подходящий вариант, чтобы сделать процесс упаковки посылок увлекательным и творческим занятием.</p>
							<p>Каждый диспенсер прост в использовании, что позволяет быстро ускорить упаковку товара. Выбирая ручной диспенсер для водоактивируемой ленты в нашем каталоге, будьте уверены, что подберете подходящее решение для любого объема отправлений и специфики работы вашей компании.</p>
						</dd>

						<h3 class="faq-title">Преимущества работы с Ванпак</h3>
						<dd class="faq-descr">
							<p>Сотрудничая с компанией Ванпак, Вы получаете:</p>
							<ol>
								<li><strong>Качественную и сертифицированную продукцию.</strong> Мы предлагаем только проверенные и надежные модели диспенсеров.</li>
								<li><strong>Профессиональную поддержку и сервис.</strong> Персональный менеджер поможет выбрать подходящее решение для ваших объемов упаковки.</li>
								<li><strong>Рыночные цены.</strong> У нас одни из самых выгодных условий для оптовых закупок.</li>
								<li><strong>Своевременную доставку.</strong> Гарантируем быструю отправку товаров сразу после оплаты заказа.</li>
								<li><strong>Индивидуальный подход.</strong> Учитываем особенности и требования каждого нашего покупателя.</li>
							</ol>
							<p>Доверьте упаковку товаров профессионалам, выбирая качественную продукцию от компании Ванпак!</p>
						</dd>

					</dl>
				</div>

			</div>

			<!-- end .content-section-->
			<!-- <div class="content-section about-section">
			
					echo '<div class="bg">
					<h2 class="h1">Ручные диспенсеры для упаковочной ленты</h2>
					 <p>Диспенсеры для упаковочной ленты значительно упрощают и ускоряют процесс, снижая трудозатраты и улучшая качество работы.</p>
        <p>В каталоге ручных диспенсеров от Ванпак представлены различные модели, подходящие как для небольших предприятий, так и для крупных торговых и логистических компаний.</p>
        <h3>Диспенсеры для ленты – эффективная оптимизация упаковки грузов</h3>
        <p>Использование диспенсеров для водоактивируемой клейкой ленты упрощает процесс упаковки. Они сделаны с учетом удобства в работе, поэтому обеспечивают быстрое и надежное наклеивание ленты на коробки и другую упаковку.</p>
        <p>Диспенсеры для упаковочной ленты значительно сокращают время, затрачиваемое на упаковочный процесс, повышают производительность труда и уменьшают количество упаковочных материалов, что в конечном итоге приводит к снижению затрат.</p>

        <h3>Преимущества диспенсеров для водоактивируемой ленты перед оборудованием для скотча</h3>
        <p>Выбор ручного диспенсера для водоактивируемой ленты имеет свои плюсы по сравнению с моделями для скотча. Наши покупатели и партнеры выделяют несколько причин, по которым они отдают предпочтение оборудованию для упаковки товаров от компании Ванпак:</p>
        <ul>
            <li><strong>Экономия времени.</strong> Диспенсеры для водоактивируемой ленты работают быстрее и требуют меньше усилий.</li>
            <li><strong>Устойчивость к внешним факторам:</strong> Водоактивируемая лента лучше защищает упаковку от влаги и перепадов температуры.</li>
            <li><strong>Прочность соединения:</strong> Диспенсеры работают с водоактивируемой лентой, которая обеспечивает надежное склеивание, снижая риск повреждения товара при его доставке.</li>
            <li><strong>Экологичность.</strong> В упаковочном процессе используется безопасный для окружающей среды материал.</li>
            <li><strong>Удобство в работе:</strong> Некоторые модели оснащены автоматическими механизмами, что делает процесс упаковки товара простым и удобным для сотрудника склада.</li>
        </ul>
        <p>Выбрав ручной диспенсер для водоактивируемой клейкой ленты в Ванпак, вы в разы улучшаете как эффективность упаковочного процесса, так и повышаете качество защиты ваших отправлений.</p>

        <h3>Какие виды диспенсеров для упаковки товара мы предлагаем</h3>
        <p>В каталоге Ванпак вы найдете широкий ассортимент ручных диспенсеров для упаковочной водоактивируемой ленты (WAT, клейкая лента, крафт-лента или армированная лента).</p>
        <p>У нас вы сможете выбрать как ручные модели для небольших объемов упаковки, применяемые в магазинах и офисах, так и автоматические устройства для высокой производительности на крупных складах и в логистических компаниях. Диспенсеры доступны в разных цветах, поэтому можно подобрать подходящий вариант, чтобы сделать процесс упаковки посылок увлекательным и творческим занятием.</p>
        <p>Каждый диспенсер прост в использовании, что позволяет быстро ускорить упаковку товара. Выбирая ручной диспенсер для водоактивируемой ленты в нашем каталоге, будьте уверены, что подберете подходящее решение для любого объема отправлений и специфики работы вашей компании.</p>

        <h3>Преимущества работы с Ванпак</h3>
        <p>Сотрудничая с компанией Ванпак, Вы получаете:</p>
        <ol>
            <li><strong>Качественную и сертифицированную продукцию.</strong> Мы предлагаем только проверенные и надежные модели диспенсеров.</li>
            <li><strong>Профессиональную поддержку и сервис.</strong> Персональный менеджер поможет выбрать подходящее решение для ваших объемов упаковки.</li>
            <li><strong>Рыночные цены.</strong> У нас одни из самых выгодных условий для оптовых закупок.</li>
            <li><strong>Своевременную доставку.</strong> Гарантируем быструю отправку товаров сразу после оплаты заказа.</li>
            <li><strong>Индивидуальный подход.</strong> Учитываем особенности и требования каждого нашего покупателя.</li>
        </ol>
        <p>Доверьте упаковку товаров профессионалам, выбирая качественную продукцию от компании Ванпак!</p>
				</div>';
				} else {
					echo $staff['staff_info'];
				}
				?>
			</div> -->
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
		<script src="../../js/cart-added.js"></script>
		<script src="../../../js/input-num.js"></script>
		<script src="../../js/faq-section.js"></script>

		<script>

		</script>

		<!-- <script>
			const productHeadElement = document.querySelector('.product-head');

			const currentWidth = window.innerWidth;
			const currentHeight = window.innerHeight;

			document.addEventListener('DOMContentLoaded', e => {
				if (currentWidth > 1000) {
					const current = productHeadElement.getBoundingClientRect()
					const height = current.height

					const sizeTop = height - innerHeight;
					console.log(`-${Math.floor(sizeTop)}`, 'sizeTop');
					console.log(height);
					console.log(innerHeight);
					productHeadElement.style.top = `-${Math.floor(sizeTop)}px`
				}
			})
		</script> -->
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

	.product-graduation__item {
		cursor: pointer;
	}

	@media only screen and (min-width: 1000px) {
		.product-gallery-thumbs .swiper-slide img {
			object-fit: contain;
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
			/* top: -160px; */
			max-height: fit-content;
		}
	}

	@media (max-width: 1402px) and (min-width: 1000px) {
		.product-head {
			height: auto;
			/* top: -160px; */
			max-height: fit-content;
		}
	}

	.size-link {
		display: block;

	}

	.size-link:hover {
		color: var(--green);
	}
</style>

</html>