<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");


if (!empty($_GET['staff'])) {
	if (substr($_GET['staff'], -1) == "/") $_GET['staff'] = substr($_GET['staff'], 0, -1);

	if (!$staff = $db->getRow("SELECT * FROM product4 WHERE staff_slug = ?s", $_GET['staff'])) {
		header("location: /404/");
		die();
	}
	$title = $staff['staff_meta_title'];
	$meta_keywords = $staff['staff_meta_keywords'];
	$meta_desription = $staff['staff_meta_description'];

	$staff_all = $db->getAll("SELECT * FROM product4");

	if ($staff['staff_sort'] == 0) {
		header("Location: /404.php");
	}

	$adjacent_staff = $db->getAll("SELECT product4.*, IF(staff_id >= ?i, staff_id - ?i, ?i - staff_id) AS diff FROM product4 WHERE staff_id <> ?i ORDER BY diff LIMIT 4", $staff['staff_id'], $staff['staff_id'], $staff['staff_id'], $staff['staff_id']);
} else {
	$staff_table = $db->getAll("SELECT * FROM product4");
	$title = "Купить сотовую бумагу для упаковки: цены, характеристики";
	$staff_block[1] = $staff_table[0];
	$staff = $staff_block[1];
	$meta_keywords = "Упаковочная крафт бумага сетчатая крафт";
	$meta_desription = "Сотовая (сетчатая) бумага для упаковки по стоимости от {…} ₽. Рулоны разной длины и ширины. Обращаясь в Ванпак вы получаете: ⭐Упаковку высокого качества, ⭐Экологичный материал, ⭐Своевременную доставку.  ⭐Продажи оптом и в розницу. ☎+7(800)333-1182";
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
				<h1 class="page-title">Упаковочная крафт бумага</h1>';
				echo '<ul class="catalog-grid">';

				$staff_table = $db->getAll("SELECT * FROM product4 ORDER BY staff_sorted");

				$displayed_series = []; // Array to keep track of displayed series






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
										'size' => $staff2['staff_size']
									];
								}
							}





							// Render the card
							echo '<li>
                <div class="catalog-card">
                    <a href="/products/packing_kraft_paper/' . $staff['staff_slug'] . '" class="image">
                        <img class="to-scale" src="/img/product/preview/packing_kraft_paper/' . $staff['staff_id'] . '-' . str_replace(".jpg", ".webp", $staff['staff_preview']) . '" alt="" />
                    </a>
                    <div class="text">
                        <div class="name"><a href="/products/packing_kraft_paper/' . $staff['staff_slug'] . '" >' . $staff['staff_short'] . '</a></div>
                        <ul class="sizes">';
							// Get sizes and display them
							$sizes = explode(',', $staff['staff_dob']);
							foreach ($isSlug as $size) {
								echo '<a class="size-link" href="/products/packing_kraft_paper/' . $size['slug'] . '">' . htmlspecialchars($size['size']) . '</a>';
							}
							echo '  </ul>
                    <div class="avail ' . (is_array($isSlug) && count($isSlug) > 0 ? 'green' : 'orange') . '">
                        ' . (is_array($isSlug) && count($isSlug) > 0 ? 'В наличии' : 'По запросу') . '
                    </div>
                    <div class="bottom">
                        <div class="price">От ' . $staff['staff_price1'] . ' ₽</div>
                        <a href="/products/packing_kraft_paper/' . $staff['staff_slug'] . '" class="btn btn-green btn-link"><span>Подробнее</span></a>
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
							<li><a href="/products/packing_kraft_paper/">Упаковочная крафт бумага</a></li>
						</ul>
					</nav>
					<!-- end .breadcrumbs-->
					<h1 class="h1">' . $staff['staff_title'] . '</h1>
					<!--<div class="art">Артикул: ' . $staff['staff_slug'] . '</div>-->
						<div class="avail ' . ($staff['staff_quantity'] > 0 ? 'green' : 'orange') . '">
						' . ($staff['staff_quantity'] > 0 ? 'В наличии' : 'По запросу') . '
						</div>

					<div class="price">' . $staff['staff_price1'] . ' ₽</div>';








				$sizes = explode(',', $staff['staff_dob']);
				array_pop($sizes);
				if (!empty($sizes)) {
					echo '<div class="checks sizes">
				<div class="title">Длина <span  class="pic-help"></span><span style="display: none">
				
				Ниже указаны доступные длины бумаги. Если вам нужна другая длина — <a href="/contacts/?title=' . urlencode($staff['staff_title']) . '" targer="_blank">отправьте запрос</a>  на индивидуальную поставку.
				</span></div>
				<ul class="list">';

					$isSlug = []; // Новый массив для хранения slug и size
					$staff_tables = $db->getAll("SELECT * FROM product4 ORDER BY staff_sorted");
					foreach ($staff_tables as $staff2) {
						if ($staff2['staff_sort'] == 1 && $staff2['staff_series'] == $staff['staff_series']) {
							$isSlug[] = [
								'slug' => $staff2['staff_slug'],
								'size' => $staff2['staff_size']
							];
						}
					}

					// print_r($isSlug);


					foreach ($isSlug as $item) {
						if ($item['size'] == $staff['staff_size']) {
							echo '<li>
							<label>
								<input type="radio" name="size" checked>
								<span class="btn btn-check size__checked"><span>' . htmlspecialchars(trim($item['size'])) . '</span></span></label>
						</li>';
						} else {
							echo '<li>
						<label>
							<input type="radio" name="size" >
								<a href="/products/packing_kraft_paper/' . htmlspecialchars($item['slug']) . '">
							<span class="btn btn-check"><span>' . htmlspecialchars(trim($item['size'])) . '</span></span></a></label>
					</li>';
						}
					}




					foreach ($sizes as $size) {
						$link = '';

						foreach ($staff_all as $staff_item) {
							if ($size == $staff_item['staff_size'] && $staff['staff_series'] == $staff_item['staff_series']) {
								$link = $staff_item['staff_slug'];
								break;
							}
						}


						// 	if ($size == $staff['staff_size']) {
						// 		echo '<li>
						// 		<label>
						// 			<input type="radio" name="size" checked>
						// 			<span class="btn btn-check size__checked"><span>' . htmlspecialchars(trim($size)) . '</span></span></label>
						// 	</li>';
						// 	} else {
						// 		echo '<li>
						// 	<label>
						// 		<input type="radio" name="size" >
						// 			<a href="/products/packing_kraft_paper/' . htmlspecialchars($link) . '">
						// 		<span class="btn btn-check"><span>' . htmlspecialchars(trim($size)) . '</span></span></a></label>
						// </li>';
						// 	}
					}

					echo '</ul>
			</div>';
				}


				$series = explode(',', $staff['staff_series_all']);
				array_pop($series);
				if (!empty($series)) {
					echo '<div class="checks sizes">
				<div class="title">Ширина <span  class="pic-help"></span><span style="display: none">
				
				Ниже указана доступная длина. Если вам нужна другая ширина — <a href="/contacts/?title=' . urlencode($staff['staff_title']) . '&sh=1" targer="_blank">отправьте запрос</a>  на индивидуальную поставку.
				</span></div>
				<ul class="list">';

					foreach ($series as $size) {
						$link = '';
						$active = 1;
						$isActive = 0;
						$hasProds = 0;
						foreach ($staff_all as $staff_item) {
							if ($size == $staff_item['staff_series'] && $staff['staff_incline'] == $staff_item['staff_incline'] && $staff_item['staff_sort'] == 1) {
								$hasProds = 1;
								break;
							}
						}

						foreach ($staff_all as $staff_item) {
							if ($size == $staff_item['staff_series']) {
								$link = $staff_item['staff_slug'];
								break;
							}
						}

						foreach ($staff_all as $staff_item) {
							if ($size == $staff_item['staff_series'] && $staff['staff_size'] == $staff_item['staff_size'] && $staff_item['staff_sort'] == 1 && $staff['staff_sort'] == 1) {
								$link = $staff_item['staff_slug'];
								$isActive = 1;
								break;
							}
						}

						if ($isActive == 0) {
							foreach ($staff_all as $staff_item) {
								if ($size == $staff_item['staff_series'] && $staff_item['staff_sort']  == 1) {
									$link = $staff_item['staff_slug'];
									break;
								}
							}
						}



						if ($size == $staff['staff_series']) {
							echo '<li>
						<label>
							<input type="radio" name="size" checked>
							<span class="btn btn-check"><span>' . htmlspecialchars(trim($size)) . '</span></span></label>
					</li>';
						} else {

							if ($active == 1 && $hasProds == 1) {
								echo '<li>
					<label>
						<input type="radio" name="size" >
							<a href="/products/packing_kraft_paper/' . htmlspecialchars($link) . '">
						<span class="btn btn-check"><span>' . htmlspecialchars(trim($size)) . '</span></span></a></label>
				</li>';
							}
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

						foreach ($colors as $color) {
							$colorElements = explode('-', $color);

							$link = '';

							foreach ($staff_all as $staff_item) {
								if ($colorElements[0] == $staff_item['staff_incline']) {
									$link = $staff_item['staff_slug'];
									break;
								}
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
													<a href="/products/packing_kraft_paper/' . htmlspecialchars($link) . '">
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
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/packing_kraft_paper/' . $staff['staff_id'] . '-' . $staff['staff_preview'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview2'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/packing_kraft_paper/' . $staff['staff_id'] . '-' . $staff['staff_preview2'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview3'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/packing_kraft_paper/' . $staff['staff_id'] . '-' . $staff['staff_preview3'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview4'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/packing_kraft_paper/' . $staff['staff_id'] . '-' . $staff['staff_preview4'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview5'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/packing_kraft_paper/' . $staff['staff_id'] . '-' . $staff['staff_preview5'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_video'])) {
						echo '<div class="swiper-slide"><video loading="lazy" controls src="' . $staff['staff_video'] . '" poster="/img/product/packing_kraft_paper/' . $staff['staff_id'] . '-' . $staff['staff_preview7'] . '"></video></div>';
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
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/packing_kraft_paper/' . $staff['staff_id'] . '-' . $staff['staff_preview'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview2'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/packing_kraft_paper/' . $staff['staff_id'] . '-' . $staff['staff_preview2'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview3'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/packing_kraft_paper/' . $staff['staff_id'] . '-' . $staff['staff_preview3'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview4'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/packing_kraft_paper/' . $staff['staff_id'] . '-' . $staff['staff_preview4'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview5'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/packing_kraft_paper/' . $staff['staff_id'] . '-' . $staff['staff_preview5'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview7'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/packing_kraft_paper/' . $staff['staff_id'] . '-' . $staff['staff_preview7'] . '" alt="" /><span class="circle bg-play"></span></div>';
						}
						if (!empty($staff['staff_cat'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/packing_kraft_paper/' . $staff['staff_id'] . '-' . $staff['staff_preview6'] . '" alt="" /><span class="circle bg-360"></span></div>';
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
						<h2 class="h2">Сотовая крафт-бумага: инновация в мире экологичной упаковки</h2>
						<p>Сотовая крафт-бумага — это упаковочный материал с 3D-структурой, который заменяет воздушно-пузырьковую пленку. Упаковочная крафт бумага обеспечивает надежную защиту товаров при транспортировке и придаёт упаковке красивый вид.</p>
						<p>Экологически чистая и полностью биоразлагаемая, сетчатая бумага от Ванпак - выбор для технологичных, современных и следящих за тенденциями в индустрии упаковочного материала компаний. Бумага подходит как для промышленной упаковки, так и для декора, не причиняя вреда природе и сохраняя индивидуальный стиль вашего товара.</p>

					<dl class="faq-list">
						<h3 class="faq-title">Преимущества сотовой крафт-бумаги</h3>
						<dd class="faq-descr">
						<p>Сетчатая крафт-бумага быстро завоевывает популярность как универсальный и экологически чистый упаковочный материал. Ее свойства делают ее выбором для защиты товаров при транспортировке и хранении.</p>
						<p>Преимущества сотовой бумаги от Ванпак:</p>
						<ul>
							<li>Простота использования: в зависимости от ваших нужд и предпочтений сотовая структура растягивается до нужного состояния надежно обволакивая изделие.</li>
							<li>Защита: эффективно сохраняет целостность товаров от повреждений.</li>
							<li>Экологичность: изготавливается из натуральных материалов и является лучшей перерабатываемой альтернативой воздушно-пузырьковой пленке;</li>
							<li>Универсальность: идеальна для упаковки посуды, бутылок, подарков, стеклянных изделий, а также крупных и нестандартных предметов;</li>
							<li>Экономия места: рулоны не занимают много места, как при хранении, так и в процессе транспортировки.</li>
						</ul>
						<p>Сотовая крафт-бумага подходит тем, кто ценит качество и надежность. Став отличным помощником как для бизнеса, так и для домашнего рукоделия, сетчатая бумага гарантирует защиту и удобство, упрощая упаковочные процессы.</p>
						</dd>
						<!-- end .faq-descr-->
						<h3 class="faq-title">Особенности сотовой крафт бумаги</h3>
						<dd class="faq-descr">
						<p>Уникальные свойства сетчатой бумаги обеспечивают надежную защиту и эстетическую привлекательность товара. Этот материал подходит для упаковки, ювелирных изделий, предметов из стекла и фарфора, дорогих аксессуаров, гаджетов, гарантируя их сохранность при транспортировке.</p>
						<p>Особенности сотовой крафт бумаги:</p>
						<ol>
							<li>Текстура. Вы сможете подчеркнуть индивидуальность товара.</li>
							<li>Прочность. Не рвется, не мнется, обеспечивая надежную упаковку.</li>
							<li>Способность создать свой микроклимат для упаковки. Сетчатая структура позволяет вложению "дышать".</li>
							<li>Экономия на расходах. Не требует скотча для фиксации.</li>
							<li>Компактность. В 4 раза меньше по объему по сравнению с воздушно-пузырчатой пленкой.</li>
							<li>Приятные тактильные ощущения. Мягкая и комфортная на ощупь, сетчатая бумага создает положительное первое впечатление у покупателей, добавляя им положительных эмоций при взаимодействии с упаковкой.</li>
						</ol>
						<p>Используя сетчатую бумагу, вы надежно защищаете свой продукт и оставляете у клиентов яркое первое впечатление. Эта упаковка не только функциональна, но и превращает распаковку посылки в искусство, добавляя элемент радости и положительных эмоций каждому покупателю.</p>
						</dd>
						<!-- end .faq-descr-->
						<h3 class="faq-title">Сферы применения сотовой бумаги</h3>
						<dd class="faq-descr">
						<p>Упаковочная крафт бумага применяется в различных отраслях:</p>
						<ul>
							<li>Производственные предприятия: для упаковки и транспортировки готовой продукции.</li>
							<li>Логистика и дистрибуция: защита товаров от повреждений во время транспортировки.</li>
							<li>Электронная коммерция: надежная упаковка для доставки товаров покупателям.</li>
							<li>Мебельная отрасль: упаковка для хрупких и крупных предметов, таких как стекло или керамика.</li>
							<li>Ювелирная индустрия: безопасная упаковка для дорогих украшений, таких как кольца, серьги и ожерелья, обеспечивая их сохранность и подчеркивая их элегантность при продаже.</li>
						</ul>
						<p>С каждым годом всё больше предприятий внедряют сотовую бумагу в упаковку, осознавая ее преимущества. Этот легкий и прочный материал обеспечивает надежную защиту товаров, снижая риск повреждений и затраты на упаковку.</p>
						<p>В условиях растущей конкуренции, Упаковочная крафт бумага привлекает компании как своей стоимостью, так и стильным дизайном, укрепляя репутацию бренда, работая на имидж и сокращая расходы на упаковку продукции.</p>
						</dd>
						<!-- end .faq-descr-->
						<h3 class="faq-title">Ванпак - современные упаковочные решения</h3>
						<dd class="faq-descr">
						<p>Мы в Ванпак гордимся тем, что предлагаем своим клиентам современные упаковочные решения, которые соответствуют международным стандартам качества. Мы понимаем, что успех вашего бизнеса зависит от надежной защиты товаров и оптимизации процессов упаковки.</p>
						<p>Сотрудничая с нами Вас ждет:</p>
						<ol>
							<li>Высокое качество продукта: наша Упаковочная крафт бумага отвечает самым строгим стандартам, гарантируя надежную защиту товара.</li>
							<li>Эффективность: легкость и прочность материала обеспечат большую эффективность упаковочного процесса и приведут к снижению затрат.</li>
							<li>Инновационные решения: мы постоянно внедряем передовые технологии, следуя последним тенденциям упаковочной индустрии.</li>
							<li>Надежность и поддержка: с нашей опытной командой вы можете рассчитывать на профессиональную консультацию и поддержку на каждом этапе сотрудничества.</li>
							<li>Экологичность: Ванпак предлагает упаковочные решения, которые минимизируют негативное влияние на окружающую среду.</li>
							<li>Укрепление репутации: выбор качественной упаковки от Ванпак способствует укреплению вашего бренда.</li>
						</ol>
						<p>С Ванпак вы выбираете надежного партнера, который поможет вашему бизнесу расти и достигать новых высот!</p>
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
		<script src="../../js/cart-added.js"></script>
		<script src="../../../js/input-num.js"></script>
		<script src="../../js/faq-section.js"></script>
</body>

<style>
	.size__checked {
		background-color: var(--stroke);
		text-shadow: 0.01em 0.01em 0 currentColor;
	}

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

	.size-link {
		display: block;

	}

	.size-link:hover {
		color: var(--green);
	}
</style>



</html>