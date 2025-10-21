<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");


if (!empty($_GET['staff'])) {
	if (substr($_GET['staff'], -1) == "/") $_GET['staff'] = substr($_GET['staff'], 0, -1);

	if (!$staff = $db->getRow("SELECT * FROM product WHERE staff_slug = ?s", $_GET['staff'])) {
		header("location: /404/");
		die();
	}
	$title = $staff['staff_meta_title'];
	$meta_keywords = $staff['staff_meta_keywords'];
	$meta_desription = $staff['staff_meta_description'];

	$staff_all = $db->getAll("SELECT * FROM product");



	$adjacent_staff = $db->getAll("SELECT product.*, IF(staff_id >= ?i, staff_id - ?i, ?i - staff_id) AS diff FROM product WHERE staff_id <> ?i ORDER BY diff LIMIT 4", $staff['staff_id'], $staff['staff_id'], $staff['staff_id'], $staff['staff_id']);
} else {
	$staff_table = $db->getAll("SELECT * FROM product");
	$title = "Бумажный скотч активируемый водой: цены";
	$staff_block[1] = $staff_table[0];
	$staff = $staff_block[1];
	$meta_keywords = "Бумажный скотч активируемый водой Водоактивируемая влагоактивируемая клейкая липкая WAT лента бумажная клеевая с клеем водорастворимый клей цена";
	$meta_desription = "Купить бумажный скотч активируемый водой для упаковки по выгодной стоимости в компании Ванпак. ⭐Опт и розница, ⭐Сертифицированный товар, ⭐Гарантия производителя. Проведем консультацию и предложим лучшее решение из каталога. ☎+7(800)333-1182";
}



$hashtag = $db->getAll("SELECT * FROM hashtag2 ORDER BY hashtag_id DESC");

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
	<link href="../../css/faq-section.css" rel="stylesheet" type="text/css">
	<link href="../../css/filter-types.css" rel="stylesheet" type="text/css">
	<link href="../../../css/product.css" rel="stylesheet" type="text/css">
	<link href="../../css/about-section.css" rel="stylesheet" type="text/css">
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
				<h1 class="page-title">Бумажный скотч активируемый водой</h1>
	 			<div><p>Vanpak предлагает бумажный скотч активируемый водой &mdash; армированная клейкая WAT лента и не армированная, различных размеров и цветов: белый, коричневый, желтый, синий и другие. 
					В стандартном ассортименте доступна влагоактивируемая лента с водорастворимым клеем на бумажной основе шириной 48 мм и 70 мм для защиты как узких, так и более широких зон. Можем изготовить бумажную ленту любой длины и ширины по вашему запросу.
					 </p>
				     </div>
	                        <br/><br/>
				';

				echo '  
            <ul class="filter-types">
               <li>
                  <label>
                     <input data-filter="Все" class="filter-type" type="checkbox" name="filter-types" checked>
                     <span class="btn btn-check"><span>Все</span></span></label>
               </li>';

				foreach ($hashtag as $item) {
					echo '
                   <li>
                  <label>
                     <input data-filter="' . $item['hashtag_code'] . '" class="filter-type" type="checkbox" name="filter-types">
                     <span class="btn btn-check"><span>' . $item['hashtag_code'] . '</span></span></label>
               </li>
                  ';
				}


				echo ' <li class="more"> <span class="btn btn-stroke-green"><span class="to-open">Еще <span class="num-here"></span></span><span class="to-close">Свернуть</span></span> </li>
            </ul><br/>';



				echo '<ul class="catalog-grid">';



				$staff_table = $db->getAll("SELECT * FROM product ORDER BY staff_sorted");

				$displayed_series = []; // Array to keep track of displayed series
				$displayed_incline = []; // Array to keep track of displayed series


				$displayed = []; // Ассоциативный массив для отслеживания отображенных комбинаций





				foreach ($staff_table as $staff) {
					// Check if the staff is of the specified sort type
					if ($staff['staff_sort'] == 1) {
						// Check if this series has already been displayed
						$key = $staff['staff_series'] . '_' . $staff['staff_incline'];

						if (!isset($displayed[$key])) {
							// Mark this series as displayed
							$displayed[$key] = true;
							$displayed_series[] = $staff['staff_series'];
							$displayed_incline[] = $staff['staff_incline'];


							$isStock = false;


							$isSlug = []; // Новый массив для хранения slug и size

							foreach ($staff_table as $staff2) {
								if ($staff2['staff_sort'] == 1 && $staff2['staff_series'] == $staff['staff_series'] && $staff2['staff_incline'] == $staff['staff_incline']) {
									$isSlug[] = [
										'slug' => $staff2['staff_slug'],
										'size' => $staff2['staff_size']
									];
									if ($staff2['staff_sort'] == 1 && $staff2['staff_quantity'] > 0) {
										$isStock = true;
									}
								}
							}

							$previewValue = null;
							$previewId = null;
							foreach ($staff_table as $staff2) {
								if ($staff2['staff_sort'] == 1 && $staff2['staff_series'] == $staff['staff_series'] && $staff2['staff_incline'] == $staff['staff_incline']) {
									$previewValue = $staff2['staff_preview'];
									$previewId = $staff2['staff_id'];
								}
							}



							// Render the card
							echo '<li data-series="' . $staff['staff_hashtag'] . '" class="catalog-card-hashtag">
                <div  class="catalog-card">
                    <a href="/products/water-activated_adhesive_tape/' . $staff['staff_slug'] . '" class="image">
                        <img class="to-scale" src="/img/product/preview/water-activated/' . $previewId . '-' . str_replace(".jpg", ".webp", $previewValue) . '" alt="" />
                    </a>
                    <div class="text">
                        <div class="name"><a href="/products/water-activated_adhesive_tape/' . $staff['staff_slug'] . '" >' . $staff['staff_short'] . '</a></div>
                        <ul class="sizes">';
							// Get sizes and display them
							$sizes = explode(',', $staff['staff_dob']);
							foreach ($isSlug as $size) {
								echo '<a class="size-link" href="/products/water-activated_adhesive_tape/' . $size['slug'] . '">' . htmlspecialchars($size['size']) . '</a>';
							}
							echo '  </ul>
                    <div class="avail ' . ($isStock == true ? 'green' : 'orange') . '">
                        ' . ($isStock == true ? 'В наличии' : 'По запросу') . '
                    </div>
                    <div class="bottom">
                        <div class="price">От ' . $staff['staff_price1'] . ' ₽</div>
                        <a href="/products/water-activated_adhesive_tape/' . $staff['staff_slug'] . '" class="btn btn-green btn-link"><span>Подробнее</span></a>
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
							<li><a href="/products/water-activated_adhesive_tape/">Водоактивируемая клейкая лента</a></li>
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
				<div class="title">Длина <span class="pic-help"></span><span style="display: none">
						Ниже указана доступная длина ленты. Если вам нужна другая длина — <a href="/contacts/?title=' . urlencode($staff['staff_title']) . '" targer="_blank">отправьте запрос</a> на индивидуальную поставку.</span></div>
				<ul class="list">';

					$isSlug = []; // Новый массив для хранения slug и size
					$staff_tables = $db->getAll("SELECT * FROM product ORDER BY staff_sorted");
					foreach ($staff_tables as $staff2) {
						if ($staff2['staff_sort'] == 1 && $staff2['staff_series'] == $staff['staff_series'] && $staff2['staff_incline'] == $staff['staff_incline']) {
							$isSlug[] = [
								'slug' => $staff2['staff_slug'],
								'size' => $staff2['staff_size']
							];
						}
					}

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
								<a href="/products/water-activated_adhesive_tape/' . htmlspecialchars($item['slug']) . '">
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
						// 			<a href="/products/honeycomb_paper/' . htmlspecialchars($link) . '">
						// 		<span class="btn btn-check"><span>' . htmlspecialchars(trim($size)) . '</span></span></a></label>
						// </li>';
						// 	}
					}



					// foreach ($sizes as $size) {
					// 	$link = '';
					// 	$active = 1;

					// 	foreach ($staff_all as $staff_item) {
					// 		if ($size == $staff_item['staff_size'] && $staff['staff_series'] == $staff_item['staff_series'] && $staff['staff_incline'] == $staff_item['staff_incline']) {
					// 			$link = $staff_item['staff_slug'];
					// 			$active = $staff_item['staff_sort'];
					// 			break;
					// 		}
					// 	}



					// 	if ($size == $staff['staff_size']) {
					// 		echo '<li>
					// 		<label>
					// 			<input type="radio" name="size" checked>
					// 			<span class="btn btn-check"><span>' . htmlspecialchars(trim($size)) . '</span></span></label>
					// 	</li>';
					// 	} else {

					// 		if ($active == 1) {
					// 			echo '<li>
					// 	<label>
					// 		<input type="radio" name="size" >
					// 			<a href="/products/water-activated_adhesive_tape/' . htmlspecialchars($link) . '">
					// 		<span class="btn btn-check"><span>' . htmlspecialchars(trim($size)) . '</span></span></a></label>
					// </li>';
					// 		}
					// 	}
					// }

					echo '</ul>
			</div>';
				}

// file_put_contents('filename.log', 
//     json_encode($staff_all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . 
//     json_encode($staff, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
// );
				$series = explode(',', $staff['staff_series_all']);
				array_pop($series);
				if (!empty($series)) {
					echo '<div class="checks sizes">
				<div class="title">Ширина <span class="pic-help"></span>
				<span style="display: none">
						Ниже указана доступная ширина ленты. Если вам нужна другая ширина — <a href="/contacts/?title=' . urlencode($staff['staff_title']) . '&sh=1" targer="_blank">отправьте запрос</a> на индивидуальную поставку.</span>
						</div>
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

						foreach ($staff_all as $staff_item) {
							if ($size == $staff_item['staff_series'] && $staff['staff_incline'] == $staff_item['staff_incline'] && $staff_item['staff_sort'] == 1 && $staff['staff_sort'] == 1) {
								$link = $staff_item['staff_slug'];
								$isActive = 1;

								break;
							}
						}
						foreach ($staff_all as $staff_item) {
							if ($size == $staff_item['staff_series'] && $staff['staff_incline'] == $staff_item['staff_incline'] && $staff_item['staff_sort'] == 1 && $staff['staff_sort'] == 1 && $staff['staff_size'] == $staff_item['staff_size']) {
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
							<a href="/products/water-activated_adhesive_tape/' . htmlspecialchars($link) . '">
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
							<div class="title">Цвет: <span class="name-here"></span></div>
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



							foreach ($staff_all as $staff_item) {
								if ($colorElements[0] == $staff_item['staff_incline'] && $staff_item['staff_series'] == $staff['staff_series'] && $staff_item['staff_sort'] == 1 && $staff['staff_sort'] == 1) {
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
													<a href="/products/water-activated_adhesive_tape/' . htmlspecialchars($link) . '">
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
						</div> --><br/>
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
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/water-activated/' . $staff['staff_id'] . '-' . $staff['staff_preview'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview2'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/water-activated/' . $staff['staff_id'] . '-' . $staff['staff_preview2'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview3'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/water-activated/' . $staff['staff_id'] . '-' . $staff['staff_preview3'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview4'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/water-activated/' . $staff['staff_id'] . '-' . $staff['staff_preview4'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_preview5'])) {
						echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/water-activated/' . $staff['staff_id'] . '-' . $staff['staff_preview5'] . '" alt="" /></div>';
					}
					if (!empty($staff['staff_video'])) {
						echo '<div class="swiper-slide"><video loading="lazy" controls src="' . $staff['staff_video'] . '" poster="/img/product/water-activated/' . $staff['staff_id'] . '-' . $staff['staff_preview7'] . '"></video></div>';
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
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/water-activated/' . $staff['staff_id'] . '-' . $staff['staff_preview'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview2'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/water-activated/' . $staff['staff_id'] . '-' . $staff['staff_preview2'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview3'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/water-activated/' . $staff['staff_id'] . '-' . $staff['staff_preview3'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview4'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/water-activated/' . $staff['staff_id'] . '-' . $staff['staff_preview4'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview5'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/water-activated/' . $staff['staff_id'] . '-' . $staff['staff_preview5'] . '" alt="" /></div>';
						}
						if (!empty($staff['staff_preview7'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/water-activated/' . $staff['staff_id'] . '-' . $staff['staff_preview7'] . '" alt="" /><span class="circle bg-play"></span></div>';
						}
						if (!empty($staff['staff_cat'])) {
							echo '<div class="swiper-slide"><img loading="lazy" src="/img/product/water-activated/' . $staff['staff_id'] . '-' . $staff['staff_preview6'] . '" alt="" /><span class="circle bg-360"></span></div>';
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
				<div style="background: var(--bg-grey); border-radius: 24px; padding: 24px" class="bg">
					<h2 class="h2">Бумажная клеящаяся лента (водоактивируемый скотч) – надёжная и экологичная упаковка</h2>
					<p><strong>Водоактивируемая клейкая армированная WAT лента</strong> — это экологичный упаковочный скотч бумажный удобный и современный способ упаковки коробок и соединения упаковочного материала. Она отличается высокой надежностью и прочностью, что делает ее особенно популярной в сфере торговли.</p>
					<p>Липкая бумажная лента для упаковки от Ванпак активируется водой, что позволяет легко и быстро использовать ее в работе. Роль армированной структуры ленты в упаковочном процессе очень важна, так как она помогает лучше защитить продукцию от повреждений при транспортировке или хранении.
					Ванпак лента бумажная с клеем для упаковки, подходит как для ручной работы, так и для использования в больших объёмах, выберите то, что лучше всего соответствует вашим задачам. Это надёжный и экологичный выбор для упаковочной линии любого масштаба.</p>
					<dl class="faq-list">
						<h3 class="faq-title">Преимущества водоактивируемой ленты от Ванпак </h3>
						<dd class="faq-descr">
							<p>Ванпак предлагает водоактивируемую клейкую ленту, которая имеет ряд преимуществ по сравнению с обычным скотчем:</p>
							<ul>
								<li><strong>Экологичность:</strong> лента изготовлена из материалов, которые легко утилизируются и перерабатываются.</li>
								<li><strong>Надежность соединений:</strong> обеспечивает прочное соединение, которое выдерживает нагрузку и воздействие внешней среды.</li>
								<li><strong>Устойчивость к влаге:</strong> активируется водой, что позволяет избежать использования растворов и химикатов.</li>
								<li><strong>Универсальность:</strong> подходит для упаковки различных типов груза, включая хрупкие и тяжелые предметы.</li>
								<li><strong>Эстетичный дизайн:</strong> водоактивируемая лента выглядит аккуратно и современно, что особенно актуально при упаковке товаров премиум-класса.</li>
								<li><strong>Возможность брендирования:</strong> материал ленты может быть легко адаптирован под ваш бренд, включая нанесение логотипа и фирменных цветов.</li>
							</ul>
							<p>Таким образом, водоактивируемая клейкая лента от Ванпак — это решение для тех, кто ценит качество, экологичность и эстетику в упаковке своей продукции.</p>

						</dd>
						<!-- end .faq-descr-->
						<h3 class="faq-title">Какие отрасли используют водоактивируемую ленту</h3>
						<dd class="faq-descr">
							<p>Наша водоактивируемая клейкая лента широко применяется в различных отраслях:</p>
							<ol>
								<li><strong>Логистика.</strong> Используется для надежной упаковки и защиты грузов во время транспортировки, на много снижая риск повреждения товаров.</li>
								<li><strong>Склады.</strong> Применяется для консолидации и обеспечения сохранности грузов, позволяя упростить и улучшить процесс хранения.</li>
								<li><strong>Производство.</strong> Широко используется для упаковки готовой продукции, обеспечивая защиту и последующую целостность коробок с содержимым.</li>
								<li><strong>Ювелирная индустрия.</strong> Обеспечивает безопасное и привлекательное оформление упаковки для драгоценных изделий.</li>
								<li><strong>Фармацевтика и косметология.</strong> Водоактивируемая лента гарантирует надежное запечатывание упаковок с лекарственными препаратами и косметической продукцией, что важно для сохранения их качества и продления сроков годности.</li>
							</ol>
							<p>Водоактивируемая клейкая лента от Ванпак — это универсальный инструмент, который эффективно решает задачи упаковки и защиты товара в разных сегментах бизнеса.</p>
						</dd>
						<!-- end .faq-descr-->
						<h3 class="faq-title">Где купить водоактивируемую бумажную ленту?</h3>
						<dd class="faq-descr">
							<p>Закажите нужное количество прямо сейчас в нашем интернет магазине или на маркетплейсах! Купите качественную водоактивируемую бумажную ленту прямо сейчас по лучшей цене! Мы предлагаем купить влагоактивируемую ленту с быстрой доставкой по всей России. Сравните цены на нашу ленту с обычной бумажной малярной лентой в нашем каталоге – мы гарантируем лучшие условия! Уточнить наличие и купить водоактивируемую ленту вы можете в соответствующем разделе нашего сайта.</p>
							<p>В ассортименте бумажный скотч белый   Выберите размер (48мм или 70мм), добавьте в корзину и оформите заказ. Не знаете, как выглядит? Посмотрите фото товара в карточке! Ищете водяной скотч или водную ленту? Да, это она, то что вы давно так искали! Наша простая малярная лента с клеем на водной основе – ваш надежный помощник в экологичной упаковке для вашего бизнеса, хобби или ремонте.  Доставка по всей России! </p>
						</dd>
						<!-- end .faq-descr-->
						<h3 class="faq-title">Почему стоит обратиться в Ванпак </h3>
						<dd class="faq-descr">
							<p>Выбирая Ванпак в качестве партнера, вы получаете не только водоактивируемую клейкую ленту по привлекательной цене, но и целый ряд дополнительных преимуществ:</p>
							<ul>
								<li><strong>Индивидуальный подход:</strong> Мы учитываем все ваши пожелания и находим лучшее решение вопроса.</li>
								<li><strong>Консультации и поддержка:</strong> Наши специалисты помогут выбрать лучший упаковочный материал и ответят на любые вопросы.</li>
								<li><strong>Быстрая доставка:</strong> Мы гарантируем своевременную доставку заказов, что помогает вам эффективно организовать упаковку и логистику.</li>
							</ul>
							<p><strong>Водоактивируемая клейкая лента от Ванпак</strong> — это надежное решение для упаковки с высокими стандартами качества, обеспечивающее прочное и долговечное соединение.</p>
						</dd>

					</dl>
				</div>

			</div>

			<!-- <div class="content-section about-section">
			
			
					echo '<div class="bg">
					<h2 class="h1">Водоактивируемая клейкая лента</h2>
        <p><strong>Водоактивируемая клейкая армированная лента</strong> — это удобный и современный способ упаковки и соединения упаковочного материала. Она отличается высокой надежностью и прочностью, что делает ее особенно популярной в сфере торговли.</p>
        <p>Лента для упаковки от Ванпак активируется водой, что позволяет легко и быстро использовать ее в работе. Роль армированной структуры ленты в упаковочном процессе очень важна, так как она помогает лучше защитить продукцию от повреждений при транспортировке или хранении.</p>

        <h3>Преимущества водоактивируемой ленты от Ванпак</h3>
        <p>Ванпак предлагает водоактивируемую клейкую ленту, которая имеет ряд преимуществ по сравнению с обычным скотчем:</p>
        <ul>
            <li><strong>Экологичность:</strong> лента изготовлена из материалов, которые легко утилизируются и перерабатываются.</li>
            <li><strong>Надежность соединений:</strong> обеспечивает прочное соединение, которое выдерживает нагрузку и воздействие внешней среды.</li>
            <li><strong>Устойчивость к влаге:</strong> активируется водой, что позволяет избежать использования растворов и химикатов.</li>
            <li><strong>Универсальность:</strong> подходит для упаковки различных типов груза, включая хрупкие и тяжелые предметы.</li>
            <li><strong>Эстетичный дизайн:</strong> водоактивируемая лента выглядит аккуратно и современно, что особенно актуально при упаковке товаров премиум-класса.</li>
            <li><strong>Возможность брендирования:</strong> материал ленты может быть легко адаптирован под ваш бренд, включая нанесение логотипа и фирменных цветов.</li>
        </ul>
        <p>Таким образом, водоактивируемая клейкая лента от Ванпак — это решение для тех, кто ценит качество, экологичность и эстетику в упаковке своей продукции.</p>

        <h3>Какие отрасли используют водоактивируемую ленту</h3>
        <p>Наша водоактивируемая клейкая лента широко применяется в различных отраслях:</p>
        <ol>
            <li><strong>Логистика.</strong> Используется для надежной упаковки и защиты грузов во время транспортировки, на много снижая риск повреждения товаров.</li>
            <li><strong>Склады.</strong> Применяется для консолидации и обеспечения сохранности грузов, позволяя упростить и улучшить процесс хранения.</li>
            <li><strong>Производство.</strong> Широко используется для упаковки готовой продукции, обеспечивая защиту и последующую целостность коробок с содержимым.</li>
            <li><strong>Ювелирная индустрия.</strong> Обеспечивает безопасное и привлекательное оформление упаковки для драгоценных изделий.</li>
            <li><strong>Фармацевтика и косметология.</strong> Водоактивируемая лента гарантирует надежное запечатывание упаковок с лекарственными препаратами и косметической продукцией, что важно для сохранения их качества и продления сроков годности.</li>
        </ol>
        <p>Водоактивируемая клейкая лента от Ванпак — это универсальный инструмент, который эффективно решает задачи упаковки и защиты товара в разных сегментах бизнеса.</p>

        <h3>Почему стоит обратиться в Ванпак</h3>
        <p>Выбирая Ванпак в качестве партнера, вы получаете не только водоактивируемую клейкую ленту по привлекательной цене, но и целый ряд дополнительных преимуществ:</p>
        <ul>
            <li><strong>Индивидуальный подход:</strong> Мы учитываем все ваши пожелания и находим лучшее решение вопроса.</li>
            <li><strong>Консультации и поддержка:</strong> Наши специалисты помогут выбрать лучший упаковочный материал и ответят на любые вопросы.</li>
            <li><strong>Быстрая доставка:</strong> Мы гарантируем своевременную доставку заказов, что помогает вам эффективно организовать упаковку и логистику.</li>
        </ul>
        <p><strong>Водоактивируемая клейкая лента от Ванпак</strong> — это надежное решение для упаковки с высокими стандартами качества, обеспечивающее прочное и долговечное соединение.</p>
    
				</div>';
				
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
			const itemsPrint = document.querySelectorAll('.catalog-card-hashtag');
			const filterTypes = document.querySelectorAll('.filter-type');

			filterTypes.forEach((item) => {
				console.log(item)
				item.addEventListener('change', e => {
					const currentTypes = []

					const currentFilter = item.getAttribute('data-filter');

					if (currentFilter === 'Все' && item.checked) {
						filterTypes.forEach((item, index) => {
							if (index > 0) {
								item.checked = false;
							}
						})
					} else {
						filterTypes[0].checked = false;
					}

					filterTypes.forEach((item) => {
						if (item.checked) {
							const currentFilter = item.getAttribute('data-filter');
							currentTypes.push(currentFilter.toLocaleLowerCase())
						}
					})

					if (currentTypes.length === 0) {
						filterTypes[0].checked = true;
						currentTypes.push('Все')
					}

					itemsPrintAddFolded()



					currentTypes.forEach((item) => {
						if (item.toLowerCase() === 'все') {
							itemsPrintRemoveHidden()
						} else {
							for (let i = 0; i < itemsPrint.length; i++) {
								let current = itemsPrint[i].getAttribute('data-series').split(',')
								current = current.map((item) => item.toLocaleLowerCase())


								if (current.includes(item)) {

									console.log(current, 'current')
									console.log(item, 'item')
									itemsPrint[i].classList.remove('folded')
								}
							}
						}
					})


				})
			})

			function itemsPrintRemoveHidden() {
				itemsPrint.forEach((item) => {
					item.classList.remove('folded')
				})
			}

			function itemsPrintAddFolded() {
				itemsPrint.forEach((item) => {
					item.classList.add('folded')
				})
			}
		</script>

		<script>
			const productHeadElement = document.querySelector('.product-head');

			const currentWidth = window.innerWidth;
			const currentHeight = window.innerHeight;

			document.addEventListener('DOMContentLoaded', e => {
				if (productHeadElement) {
					if (currentWidth > 1000) {
						const current = productHeadElement.getBoundingClientRect()
						const height = current.height

						const sizeTop = height - innerHeight;
						console.log(`-${Math.floor(sizeTop)}`, 'sizeTop');
						console.log(height);
						console.log(innerHeight);
						productHeadElement.style.top = `-${Math.floor(sizeTop)}px`
					}
				}

			})
		</script>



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
		.product-head {

			height: auto;
			top: -160px;
			max-height: fit-content;
		}
	}

	@media (max-width: 1402px) and (min-width: 1000px) {
		.product-head {
			height: auto;
			top: -160px;
			max-height: fit-content;
		}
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

	.folded {
		display: none !important;
	}
</style>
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

	@media (max-width: 639px) {
		.catalog-card .sizes {
			display: flex !important;
		}
	}
</style>

</html>