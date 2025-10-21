 <?php
	require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");

	$product3 = $db->getAll("SELECT * FROM product3 ORDER BY staff_sorted");
	$displayed_series11 = [];

	$product4 = $db->getAll("SELECT * FROM product4 ORDER BY staff_sorted");
	$displayed_series14 = [];

	$product0 = $db->getAll("SELECT * FROM product ORDER BY staff_sorted");


	$product22 = $db->getAll("SELECT * FROM product2 ORDER BY staff_sorted");

	$product5 = $db->getAll("SELECT * FROM product5 ORDER BY staff_sorted");


	$product8 = $db->getAll("SELECT * FROM staff ORDER BY staff_sorted");
	$displayed_series8 = [];


	?>


 <div class="top-content">
 	<header class="header"> <a class="head-logo" href="/"><img src="/img/logo.svg" alt="Ванпак - сотовая упаковочная бумага крафт, бумажный скотч крафт, водоактивируемая клейкая лента, диспенсеры и упаковочные материалы" /></a> <a class="head-toggle-menu" title="Открыть меню" href="#menu"><span></span></a>
 		<nav class="head-menu">
 			<button class="link-close head-menu-close" title="Закрыть"></button>
 			<ul class="main" id="menu">
 				<li class="head-contact"> <a href="tel:+78003331182">8 800 333-11-82</a> <a class="btn btn-stroke-green js_modal" href="#modal-callback"><span>Заказать звонок</span></a> </li>
 				<li class="head-production"><a class="head-menu-link" href="/products/">Каталог</a>
 					<ul class="sub sub-mob">
 						<li><a href="/products/honeycomb_paper/">Сотовая бумага
 								<svg class="arrow" width="20" height="20">
 									<use xlink:href="/img/sprite.svg#arrow-right"></use>
 								</svg>
 							</a>
 							<ul class="sub-sub">
 								<li class="back"> <span>
 										<svg class="arrow" width="20" height="20">
 											<use xlink:href="/img/sprite.svg#arrow-right"></use>
 										</svg>
 										Сотовая бумага</span></li>

 								<?php foreach ($product3 as $product) {
										if ($product['staff_sort'] == 1) {

											if (!in_array($product['staff_series'], $displayed_series11)) {

												$displayed_series11[] = $product['staff_series'];

												$isSlug11 = []; // Новый массив для хранения slug и size

												foreach ($product3 as $product2) {
													if ($product2['staff_sort'] == 1 && $product2['staff_series'] == $product['staff_series']) {
														$isSlug11[] = [
															'slug' => $product2['staff_slug'],
															'size' => $product2['staff_size']
														];
													}
												}


												echo '<li> <a href="/products/honeycomb_paper/' . $product['staff_slug'] . '" class="head-production-sublink-big">
										<div class="image"><img src="/img/product/honeycomb_paper/' . $product['staff_id'] . '-' . $product['staff_preview'] . '" alt="Сотовая крафт бумага упаковочная" title="Сотовая крафт бумага упаковочная" /></div>
										 ' . $product['staff_short'] . '
									</a> </li>';
											}
										}
									} ?>





 								<li class="other">
 									<!-- <div>Другое</div>
									<ul>
										<li><a>Скотч бумажный</a></li>
										<li><a>Скотч бумажный</a></li>
									</ul> -->
 									<a href="/products/honeycomb_paper" class="btn btn-stroke-green"><span>Смотреть все</span></a>
 								</li>
 							</ul>
 						</li>
 						<li><a href="/products/packing_kraft_paper/">Крафт бумага
 								<svg class="arrow" width="20" height="20">
 									<use xlink:href="/img/sprite.svg#arrow-right"></use>
 								</svg>
 							</a>
 							<ul class="sub-sub">
 								<li class="back"> <span>
 										<svg class="arrow" width="20" height="20">
 											<use xlink:href="/img/sprite.svg#arrow-right"></use>
 										</svg>
 										Крафт бумага</span></li>
 								<?php foreach ($product4 as $product) {
										if ($product['staff_sort'] == 1) {

											if (!in_array($product['staff_series'], $displayed_series14)) {

												$displayed_series14[] = $product['staff_series'];

												$isSlug14 = []; // Новый массив для хранения slug и size

												foreach ($product4 as $product2) {
													if ($product2['staff_sort'] == 1 && $product2['staff_series'] == $product['staff_series']) {
														$isSlug14[] = [
															'slug' => $product2['staff_slug'],
															'size' => $product2['staff_size']
														];
													}
												}


												echo '<li> <a href="/products/packing_kraft_paper/' . $product['staff_slug'] . '" class="head-production-sublink-big">
										<div class="image"><img src="/img/product/packing_kraft_paper/' . $product['staff_id'] . '-' . $product['staff_preview'] . '" alt="Упаковочная крафт бумага" title="Упаковочная крафт бумага" /></div>
										 ' . $product['staff_short'] . '
									</a> </li>';
											}
										}
									} ?>
 								<li class="other">
 									<!-- <div>Другое</div>
 									<ul>
 										<li><a>Диспенсеры</a></li>
 										<li><a>Диспенсеры</a></li>
 										<li><a>Диспенсеры</a></li>
 										<li><a>Диспенсеры</a></li>
 										<li><a>Диспенсеры</a></li>
 									</ul> -->
 									<a href="/products/packing_kraft_paper" class="btn btn-stroke-green"><span>Смотреть все</span></a>
 								</li>
 							</ul>
 						</li>
 						<li><a href="/products/cellular_paper_dispensers/">Диспенсеры для сотовой бумаги
 								<svg class="arrow" width="20" height="20">
 									<use xlink:href="/img/sprite.svg#arrow-right"></use>
 								</svg>
 							</a>
 							<ul class="sub-sub">
 								<li class="back"> <span>
 										<svg class="arrow" width="20" height="20">
 											<use xlink:href="/img/sprite.svg#arrow-right"></use>
 										</svg>
 										Диспенсеры для сотовой бумаги</span></li>
 								<?php foreach ($product5 as $product) {
										if ($product['staff_sort'] == 1) {




											echo '<li> <a href="/products/cellular_paper_dispensers/' . $product['staff_slug'] . '" class="head-production-sublink-big">
										<div class="image"><img src="/img/product/cellular_paper_dispensers/' . $product['staff_id'] . '-' . $product['staff_preview'] . '" alt="Диспенсеры для сотовой бумаги"  title="Диспенсеры для сотовой бумаги" /></div>
										 ' . $product['staff_title'] . '
									</a> </li>';
										}
									} ?>
 								<li class="other">
 									<!-- <div>Другое</div>
 									<ul>
 										<li><a>Диспенсеры</a></li>
 										<li><a>Диспенсеры</a></li>
 										<li><a>Диспенсеры</a></li>
 										<li><a>Диспенсеры</a></li>
 										<li><a>Диспенсеры</a></li>
 									</ul> -->
 									<a href="/products/cellular_paper_dispensers" class="btn btn-stroke-green"><span>Смотреть все</span></a>
 								</li>

 							</ul>
 						</li>
 						<li><a href="/products/water-activated_adhesive_tape/">Водоактивируемая клейкая лента
 								<svg class="arrow" width="20" height="20">
 									<use xlink:href="/img/sprite.svg#arrow-right"></use>
 								</svg>
 							</a>
 							<ul class="sub-sub">
 								<li class="back"> <span>
 										<svg class="arrow" width="20" height="20">
 											<use xlink:href="/img/sprite.svg#arrow-right"></use>
 										</svg>
 										Водоактивируемая клейкая лента</li>
 								<?php


									$displayed_series10 = [];
									$displayed_incline10 = [];
									$displayed10 = [];

									foreach ($product0 as $product) {
										if ($product['staff_sort'] == 1) {

											$key = $product['staff_series'] . '_' . $product['staff_incline'];

											if (!isset($displayed10[$key])) {

												$displayed10[$key] = true;
												$displayed_series10[] = $product['staff_series'];
												$displayed_incline10[] = $product['staff_incline'];


												$isStock = false;

												$isSlug10 = []; // Новый массив для хранения slug и size

												foreach ($product0 as $product2) {
													if ($product2['staff_sort'] == 1 && $product2['staff_series'] == $product['staff_series'] && $product2['staff_incline'] == $product['staff_incline']) {
														$isSlug10[] = [
															'slug' => $product2['staff_slug'],
															'size' => $product2['staff_size']
														];
														if ($product2['staff_sort'] == 1 && $product2['staff_quantity'] > 0) {
															$isStock = true;
														}
													}
												}

												$previewValue = null;
												$previewId = null;
												foreach ($product0 as $product2) {
													if ($product2['staff_sort'] == 1 && $product2['staff_series'] == $product['staff_series'] && $product2['staff_incline'] == $product['staff_incline']) {
														$previewValue = $product2['staff_preview'];
														$previewId = $product2['staff_id'];
													}
												}


												echo '<li> <a href="/products/water-activated_adhesive_tape/' . $product['staff_slug'] . '" class="head-production-sublink-big">
										<div class="image"><img src="/img/product/water-activated/' . $product['staff_id'] . '-' . $product['staff_preview'] . '" alt="Бумажный скотч активируемый водой" title="Бумажный скотч активируемый водой" /></div>
										 ' . $product['staff_short'] . '
									</a> </li>';
											}
										}
									} ?>
 								<li class="other">
 									<!-- <div>Другое</div>
 									<ul>
 										<li><a>Диспенсеры</a></li>
 										<li><a>Диспенсеры</a></li>
 										<li><a>Диспенсеры</a></li>
 										<li><a>Диспенсеры</a></li>
 										<li><a>Диспенсеры</a></li>
 									</ul> -->
 									<a href="/products/water-activated_adhesive_tape" class="btn btn-stroke-green"><span>Смотреть все</span></a>
 								</li>
 							</ul>
 						</li>
 						<li><a href="/products/manual_tape_dispensers/">Ручные диспенсеры
 								<svg class="arrow" width="20" height="20">
 									<use xlink:href="/img/sprite.svg#arrow-right"></use>
 								</svg>
 							</a>
 							<ul class="sub-sub">
 								<li class="back"> <span>
 										<svg class="arrow" width="20" height="20">
 											<use xlink:href="/img/sprite.svg#arrow-right"></use>
 										</svg>
 										Ручные диспенсеры</span></li>

 								<?php foreach ($product8 as $product) {
										if ($product['staff_sort'] == 1) {

											if (!in_array($product['staff_series'], $displayed_series8)) {

												$displayed_series8[] = $product['staff_series'];

												$isSlug8 = []; // Новый массив для хранения slug и size

												foreach ($product8 as $product2) {
													if ($product2['staff_sort'] == 1 && $product2['staff_series'] == $product['staff_series']) {
														$isSlug8[] = [
															'slug' => $product2['staff_slug'],
															'size' => $product2['staff_size']
														];
													}
												}


												echo '<li> <a href="/products/manual_tape_dispensers/' . $product['staff_slug'] . '" class="head-production-sublink-big">
										<div class="image"><img src="/img/staff/' . $product['staff_id'] . '-' . $product['staff_preview'] . '" alt="Ручные диспенсеры для упаковочной бумажного скотч ленты активируемого водой" title="Ручные диспенсеры для упаковочной бумажного скотч ленты активируемого водой" /></div>
										 ' . $product['staff_short'] . '
									</a> </li>';
											}
										}
									} ?>
 								<li class="other">
 									<!-- <div>Другое</div>
 									<ul>
 										<li><a>Сотовая бумага</a></li>
 										<li><a>Сотовая бумага</a></li>
 										<li><a>Сотовая бумага</a></li>
 										<li><a>Сотовая бумага</a></li>
 										<li><a>Сотовая бумага</a></li>
 										<li><a>Сотовая бумага</a></li>
 										<li><a>Сотовая бумага</a></li>
 									</ul> -->
 									<a href="/products/manual_tape_dispensers" class="btn btn-stroke-green"><span>Смотреть все</span></a>

 								</li>
 							</ul>
 						</li>
 						<li><a href="/products/electric_tape_dispensers/">Электрические диспенсеры
 								<svg class="arrow" width="20" height="20">
 									<use xlink:href="/img/sprite.svg#arrow-right"></use>
 								</svg>
 							</a>
 							<ul class="sub-sub">

 								<li class="back"> <span>
 										<svg class="arrow" width="20" height="20">
 											<use xlink:href="/img/sprite.svg#arrow-right"></use>
 										</svg>
 										Электрические диспенсеры</span></li>

 								<?php foreach ($product22 as $product) {
										if ($product['staff_sort'] == 1) {




											echo '<li> <a href="/products/electric_tape_dispensers/' . $product['staff_slug'] . '" class="head-production-sublink-big">
										<div class="image"><img src="/img/product/electric_tape_dispensers/' . $product['staff_id'] . '-' . $product['staff_preview'] . '" alt="Электрические диспенсеры для упаковочной бумажного скотч ленты активируемого водой" title="Электрические диспенсеры для упаковочной бумажного скотч ленты активируемого водой" /></div>
										 ' . $product['staff_title'] . '
									</a> </li>';
										}
									} ?>
 								<li class="other">
 									<!-- <div>Другое</div>
 									<ul>
 										<li><a>Сотовая бумага</a></li>
 										<li><a>Сотовая бумага</a></li>
 										<li><a>Сотовая бумага</a></li>
 										<li><a>Сотовая бумага</a></li>
 										<li><a>Сотовая бумага</a></li>
 										<li><a>Сотовая бумага</a></li>
 										<li><a>Сотовая бумага</a></li>
 									</ul> -->
 									<a href="/products/electric_tape_dispensers" class="btn btn-stroke-green"><span>Смотреть все</span></a>

 								</li>
 							</ul>
 						</li>

 					</ul>
 				</li>
 				<li class="head-status"><a class="js_modal" href="#modal-status">
 						<svg class="icon" width="20" height="20">
 							<use xlink:href="/img/sprite.svg#circle-question"></use>
 						</svg>
 						Статус заказа</a></li>
 				<li><a class="head-menu-link" href="/about/">О бренде</a></li>
 				<li><a class="head-menu-link" href="/wholesale_purchases/">Опт</a></li>
 				<li><a class="head-menu-link" href="/cases/">Кейсы</a></li>
 				<li><a class="head-menu-link" href="/blog/">Блог</a></li>
 				<li><a class="head-menu-link" href="/contacts/">Контакты</a></li>
 			</ul>
 		</nav>
 		<!-- end .head-menu-->
 		<div class="head-menu-fader"></div>
 		<a class="head-cart-link" title="Моя корзина" href="/cart/">
 			<svg class="icon" width="30" height="30">
 				<use xlink:href="/img/sprite.svg#cart"></use>
 			</svg>
 			<span class="num">0</span></a>
 		<!-- end .head-cart-link-->
 		<dialog class="head-cart-popup" inert id="cart">
 			<div class="inner">
 				<button class="link-close" title="Закрыть"></button>
 				dsdsds
 			</div>
 			<div class="head-cart-fader"></div>
 		</dialog>
 		<!-- end .head-cart-popup-->
 	</header>
 	<!-- end .header-->
 	<?php include('header-banner.php'); ?>
 </div>
 <!-- end .top-content-->

 <script>
 	const linksHeader = document.querySelectorAll('.head-menu-link');
 	const currentHref = window.location.href;

 	linksHeader.forEach((item) => {
 		const href = item.href;

 		if (currentHref == href) {
 			console.log('ccc')
 			item.classList.add('active')
 			item.removeAttribute('href')
 			item.style.cursor = 'auto'
 		} else {
 			if (currentHref.indexOf(href) !== -1) {
 				item.classList.add('active')
 			}
 		}
 	})
 </script>


 <script>
 	const retrievedObjectString2 = localStorage.getItem('cartObj');
 	const retrievedObject2 = JSON.parse(retrievedObjectString2);

 	const objCart2 = retrievedObjectString2?.length ? retrievedObject2 : {};

 	onchangeCount2()

 	function onchangeCount2() {
 		const numElement = document.querySelector('.num');
 		let value = 0;
 		for (let key in objCart2) {
 			value += Number(objCart2[key]);
 		}

 		if (value > 0) {
 			numElement.style.display = 'block';
 		}

 		numElement.textContent = value;
 	}
 </script>

 <style>
 	.head-menu-link.active {
 		color: var(--green) !important;
 	}

 	.head-menu-link.active:after {
 		opacity: 1 !important;
 	}

 	.breadcrumbs a {
 		width: fit-content;
 	}

 	@media(min-width: 767px) {
 		.sub-mob {
 			display: none !important;
 		}
 	}
 </style>