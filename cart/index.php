<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");




$staff_all = $db->getAll("SELECT staff_title,
 staff_preview,
  staff_quantity,
   staff_slug,
   staff_price1,
   staff_price2,
   staff_price3,
   staff_price4,
	staff_grad1,
	staff_grad2,
	staff_grad3,
	staff_grad4,
	staff_weight,
	 staff_id FROM staff");

$product_all = $db->getAll("SELECT staff_title,
 staff_preview,
  staff_quantity,
   staff_slug,
   staff_price1,
   staff_price2,
   staff_price3,
   staff_price4,
	staff_grad1,
	staff_grad2,
	staff_grad3,
	staff_grad4,
	staff_weight,
	 staff_id FROM product");
$product2_all = $db->getAll("SELECT staff_title,
 staff_preview,
  staff_quantity,
   staff_slug,
   staff_price1,
   staff_price2,
   staff_price3,
   staff_price4,
	staff_grad1,
	staff_grad2,
	staff_grad3,
	staff_grad4,
	staff_weight,
	 staff_id FROM product2");
$product3_all = $db->getAll("SELECT staff_title,
 staff_preview,
  staff_quantity,
   staff_slug,
   staff_price1,
   staff_price2,
   staff_price3,
   staff_price4,
	staff_grad1,
	staff_grad2,
	staff_grad3,
	staff_grad4,
	staff_weight,
	 staff_id FROM product3");
$product4_all = $db->getAll("SELECT staff_title,
 staff_preview,
  staff_quantity,
   staff_slug,
   staff_price1,
   staff_price2,
   staff_price3,
   staff_price4,
	staff_grad1,
	staff_grad2,
	staff_grad3,
	staff_grad4,
	staff_weight,
	 staff_id FROM product4");
$product5_all = $db->getAll("SELECT staff_title,
 staff_preview,
  staff_quantity,
   staff_slug,
   staff_price1,
   staff_price2,
   staff_price3,
   staff_price4,
	staff_grad1,
	staff_grad2,
	staff_grad3,
	staff_grad4,
	staff_weight,
	 staff_id FROM product5");
$product6_all = $db->getAll("SELECT staff_title,
 staff_preview,
  staff_quantity,
   staff_slug,
   staff_price1,
   staff_price2,
   staff_price3,
   staff_price4,
	staff_grad1,
	staff_grad2,
	staff_grad3,
	staff_grad4,
	staff_weight,
	 staff_id FROM prints");

foreach ($staff_all as &$staff) {
	$staff['staff_preview'] = 'staff/' . $staff['staff_id']  . '-' . $staff['staff_preview'];
	$staff['staff_href'] = 'products/manual_tape_dispensers/' . $staff['staff_slug'];
}
foreach ($product_all as &$staff) {
	$staff['staff_preview'] = 'product/water-activated/' . $staff['staff_id']  . '-' . $staff['staff_preview'];
	$staff['staff_href'] = 'products/water-activated_adhesive_tape/' . $staff['staff_slug'];
}
foreach ($product2_all as &$staff) {
	$staff['staff_preview'] = 'product/electric_tape_dispensers/' . $staff['staff_id']  . '-' . $staff['staff_preview'];
	$staff['staff_href'] = 'products/electric_tape_dispensers/' . $staff['staff_slug'];
}
foreach ($product3_all as &$staff) {
	$staff['staff_preview'] = 'product/honeycomb_paper/' . $staff['staff_id']  . '-' . $staff['staff_preview'];
	$staff['staff_href'] = 'products/honeycomb_paper/' . $staff['staff_slug'];
}
foreach ($product4_all as &$staff) {
	$staff['staff_preview'] = 'product/packing_kraft_paper/' . $staff['staff_id']  . '-' . $staff['staff_preview'];
	$staff['staff_href'] = 'products/packing_kraft_paper/' . $staff['staff_slug'];
}
foreach ($product5_all as &$staff) {
	$staff['staff_preview'] = 'product/cellular_paper_dispensers/' . $staff['staff_id']  . '-' . $staff['staff_preview'];
	$staff['staff_href'] = 'products/cellular_paper_dispensers/' . $staff['staff_slug'];
}
foreach ($product6_all as &$staff) {
	$staff['staff_preview'] = '/print/' . $staff['staff_id']  . '-' . $staff['staff_preview'];
	$staff['staff_href'] = 'products/prints/' . $staff['staff_slug'];
}


$cart_items = array_merge($staff_all, $product_all,  $product2_all, $product3_all, $product4_all, $product5_all, $product6_all);



$json_data = json_encode($cart_items);




function getClientIP()
{
	$ip = '';

	if (!empty($_SERVER['HTTP_CLIENT_IP'])) {

		$ip = $_SERVER['HTTP_CLIENT_IP'];
	} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {

		$ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
	} else {

		$ip = $_SERVER['REMOTE_ADDR'];
	}

	return $ip;
}


$clientIP = getClientIP();
?>

<!DOCTYPE HTML>
<html>

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
	<title>Оформление заказа</title>
	<style>
		@import url('https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap');
	</style>
	<link href="../css/style.css" rel="stylesheet" type="text/css">
	<link href="../css/cart.css" rel="stylesheet" type="text/css">
	<?php include('../templates/new/favicon.php'); ?>
</head>

<body>

	<div id="staffData" style="display:none;">
		<?php echo htmlspecialchars($json_data);
		?>
	</div>

	<div class="mainwrap">
		<div class="top-content">
			<header class="header simple"> <a class="head-logo" href="/"><img src="/img/logo.svg" alt="Ванпак" /></a> <a class="head-toggle-menu" title="Открыть меню" href="#menu"><span></span></a>
				<nav class="head-menu">
					<button class="link-close head-menu-close" title="Закрыть"></button>
					<ul class="main" id="menu">
						<li class="head-contact"> <a href="tel:88003331182">8 800 333-11-82</a> <a class="btn btn-stroke-green js_modal" href="#modal-callback"><span>Заказать звонок</span></a> </li>
						<li class="head-production"><a class="head-menu-link" href="catalog.html">Продукция</a>
							<ul class="sub">
								<!--<li class="all"><a>Вся продукция</a></li>-->
								<li><a href="catalog.html">Скотч бумажный
										<svg class="arrow" width="20" height="20">
											<use xlink:href="/img/sprite.svg#arrow-right"></use>
										</svg>
									</a>
									<ul class="sub-sub">
										<li class="back"> <span>
												<svg class="arrow" width="20" height="20">
													<use xlink:href="/img/sprite.svg#arrow-right"></use>
												</svg>
												Скотч бумажный</span></li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/3.png" alt="" /><img src="/img/temp/4.png" alt="" /></div>
												Ручные диспенсеры
											</a> </li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/3.png" alt="" /><img src="/img/temp/4.png" alt="" /></div>
												Ручные диспенсеры
											</a> </li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/3.png" alt="" /><img src="/img/temp/4.png" alt="" /></div>
												Ручные диспенсеры
											</a> </li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/3.png" alt="" /><img src="/img/temp/4.png" alt="" /></div>
												Ручные диспенсеры
											</a> </li>
										<li class="other">
											<div>Другое</div>
											<ul>
												<li><a>Скотч бумажный</a></li>
												<li><a>Скотч бумажный</a></li>
											</ul>
											<a class="btn btn-stroke-green"><span>Смотреть все</span></a>
										</li>
									</ul>
								</li>
								<li><a href="catalog.html">Диспенсеры
										<svg class="arrow" width="20" height="20">
											<use xlink:href="/img/sprite.svg#arrow-right"></use>
										</svg>
									</a>
									<ul class="sub-sub">
										<li class="back"> <span>
												<svg class="arrow" width="20" height="20">
													<use xlink:href="img/sprite.svg#arrow-right"></use>
												</svg>
												Диспенсеры</span></li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/1.jpg" alt="" /><img src="/img/temp/2.jpg" alt="" /></div>
												Ручные диспенсеры
											</a> </li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/2.jpg" alt="" /><img src="/img/temp/0.jpg" alt="" /></div>
												Электрические диспенсеры
											</a> </li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/0.jpg" alt="" /><img src="/img/temp/1.jpg" alt="" /></div>
												Ручные диспенсеры
											</a> </li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/1.jpg" alt="" /><img src="/img/temp/2.jpg" alt="" /></div>
												Электрические диспенсеры
											</a> </li>
										<li class="other">
											<div>Другое</div>
											<ul>
												<li><a>Диспенсеры</a></li>
												<li><a>Диспенсеры</a></li>
												<li><a>Диспенсеры</a></li>
												<li><a>Диспенсеры</a></li>
												<li><a>Диспенсеры</a></li>
											</ul>
											<a class="btn btn-stroke-green"><span>Смотреть все</span></a>
										</li>
									</ul>
								</li>
								<li><a href="catalog.html">Упаковочная бумага
										<svg class="arrow" width="20" height="20">
											<use xlink:href="/img/sprite.svg#arrow-right"></use>
										</svg>
									</a>
									<ul class="sub-sub">
										<li class="back"> <span>
												<svg class="arrow" width="20" height="20">
													<use xlink:href="/img/sprite.svg#arrow-right"></use>
												</svg>
												Упаковочная бумага</span></li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/4.png" alt="" /><img src="/img/temp/3.png" alt="" /></div>
												Упаковочная бумага
											</a> </li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/5.png" alt="" /><img src="/img/temp/3.png" alt="" /></div>
												Упаковочная бумага
											</a> </li>
									</ul>
								</li>
								<li><a href="catalog.html">Крафт бумага
										<svg class="arrow" width="20" height="20">
											<use xlink:href="/img/sprite.svg#arrow-right"></use>
										</svg>
									</a>
									<ul class="sub-sub">
										<li class="back"> <span>
												<svg class="arrow" width="20" height="20">
													<use xlink:href="/img/sprite.svg#arrow-right"></use>
												</svg>
												Крафт бумага</li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/5.png" alt="" /><img src="/img/temp/4.png" alt="" /></div>
												Крафт бумага
											</a> </li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/5.png" alt="" /><img src="/img/temp/4.png" alt="" /></div>
												Крафт бумага
											</a> </li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/5.png" alt="" /><img src="/img/temp/4.png" alt="" /></div>
												Крафт бумага
											</a> </li>
									</ul>
								</li>
								<li><a href="catalog.html">Сотовая бумага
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
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/5.png" alt="" /><img src="/img/temp/3.png" alt="" /></div>
												Ручные диспенсеры
											</a> </li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/4.png" alt="" /><img src="/img/temp/3.png" alt="" /></div>
												Электрические диспенсеры
											</a> </li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/5.png" alt="" /><img src="/img/temp/3.png" alt="" /></div>
												Ручные диспенсеры
											</a> </li>
										<li> <a class="head-production-sublink-big">
												<div class="image"><img src="/img/temp/4.png" alt="" /><img src="/img/temp/3.png" alt="" /></div>
												Электрические диспенсеры
											</a> </li>
										<li class="other">
											<div>Другое</div>
											<ul>
												<li><a>Сотовая бумага</a></li>
												<li><a>Сотовая бумага</a></li>
												<li><a>Сотовая бумага</a></li>
												<li><a>Сотовая бумага</a></li>
												<li><a>Сотовая бумага</a></li>
												<li><a>Сотовая бумага</a></li>
												<li><a>Сотовая бумага</a></li>
											</ul>
											<a class="btn btn-stroke-green"><span>Смотреть все</span></a>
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
						<li><a class="head-menu-link" href="/cases/">Кейсы</a></li>
						<li><a class="head-menu-link" href="/about/">О бренде</a></li>
						<li><a class="head-menu-link" href="/blog/">Блог</a></li>
						<li><a class="head-menu-link" href="/contact/">Контакты</a></li>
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
		</div>
		<!-- end .top-content-->
		<div class="main-content">
			<div style="display: none;" class="content-section bg-grey cart-section main-cart ">
				<div class="max">
					<h1 class="h1">Оформление заказа</h1>
					<div class="cart-grid">
						<div class="cart-main">
							<div class="cart-block">
								<h2 class="h2">Корзина</h2>
								<div class="cart-basket">
									<div class="actions">
										<label>
											<input type="checkbox" class="check-all">
											<span class="checkbox"></span>Все</label>
										<a class="action delete disabled js_modal" href="#modal-delete">
											<div class="icon-delete"></div>
											Удалить выбранные
										</a>
									</div>


								</div>
								<!-- end .cart-basket-->
							</div>
							<!-- end .cart-block-->
							<div class="cart-block">
								<h2 class="h2">Данные получателя</h2>
								<div class="form-grid">
									<div class="form-el">
										<div class="input-checkboxes-small">
											<div>
												<label>
													<input class="cart-person1" checked type="radio" name="person" value='1'>
													<span class="radio"></span> Физическое лицо</label>
											</div>
											<div>
												<label>
													<input class="cart-person2" type="radio" name="person" value='2'>
													<span class="radio"></span> Юридическое лицо</label>
											</div>
										</div>
									</div>
									<!-- end .form-el-->
									<div class="form-el cart-person2">
										<div class="input">
											<input class="input-4" name="inn" id="input-inn" type="text" placeholder="Название компании или ИНН">
											<label class="input-label">Название компании или ИНН</label>
											<div class="input-popup input-popup-inn">


											</div>
										</div>
										<!-- end .input-->
									</div>
									<!-- end .form-el-->
									<div class="form-el wid50">
										<div class="input">
											<input class="input-1" type="text" name="name" placeholder="Имя и фамилия">
											<label class="input-label">Имя и фамилия</label>
										</div>
										<div class="input-info red" style="display:none;"></div>
									</div>

									<!-- end .form-el-->
									<div class="form-el wid50">
										<div class="input">
											<input class="input-2" type="email" name="email" placeholder="Электронная почта">
											<label class="input-label">Электронная почта</label>
										</div>
										<!-- end .input-->

									</div>
									<!-- end .form-el-->
									<div class="form-el wid50">
										<div class="input">
											<input class="input-3" type="tel" name="phone" placeholder="Телефон">
											<label class="input-label">Телефон</label>
										</div>
										<!-- end .input-->
									</div>
									<!-- end .form-el-->

									<div class="form-el">
										<div class="input-checkboxes-small">
											<div>
												<label>
													<input class="cart-other-person" type="checkbox">
													<span class="check-trigger"></span> Заберет другой человек</label>
											</div>
										</div>
									</div>
									<!-- end .form-el-->
									<div class="form-el wid50 cart-other-person">
										<div class="input">
											<input name="name2" type="text" placeholder="Имя и фамилия">
											<label class="input-label">Имя и фамилия</label>
										</div>
										<!-- end .input-->
									</div>
									<!-- end .form-el-->
									<div class="form-el wid50 cart-other-person">
										<div class="input">
											<input type="tel" name="phone2" placeholder="Телефон">
											<label class="input-label">Телефон</label>
										</div>
										<!-- end .input-->
									</div>
									<!-- end .form-el-->
								</div>
							</div>
							<!-- end .cart-block-->
							<div class="cart-block">
								<h2 class="h2">Где и как вы хотите получить заказ?</h2>
								<div class="form-grid">
									<div class="form-el">
										<div class="input">
											<input name="cdek-city-code" id="cdek-city-code" type="hidden" >
											<input name="city-postal-code" id="city-postal-code" type="hidden" >


											<input name="adres" id="input-adres" type="text" placeholder="Город получателя">
											<label class="input-label">Город получателя</label>
											<div class="input-popup input-popup-adres">


											</div>
										</div>
										<!-- end .input-->
									</div>
									<!-- end .form-el-->
									<div class="form-el">
										<div class="input-checkboxes-big">
											<div class="pvz-radio">
												<label>
													<input class="cart-delivery-self" checked type="radio" name="delivery" value="1">
													<span class="radio"></span> <span class="el"> <span><span>Самовывоз </span><span class="q-pvz-price">Бесплатно</span> <span class="txt q-pvz"></span></span> </span> </label>
											</div>
											<div>
												<label>
													<input class="cart-delivery-courier" type="radio" name="delivery" value="2">
													<span class="radio"></span> <span class="el courier"> <span><span>Курьером</span><span class="price-delivery2"></span> <span class="txt">Доставка до двери</span></span> </span> </label>
											</div>
										</div>
										<!-- end .input-checkboxes-big-->
									</div>
									<!-- end .form-el-->
									<div class="form-el cart-delivery-self">
										<div class="for-delivery-pickup">
											<h3 class="h3">Выберите пункт выдачи</h3>
											<div class="map-size1"></div>
											<!-- end .map-size1-->
											<div class="map-point map-point1" style="display: none">
												<div style="display: none;" class="point-name"></div>
												<div class="addr"></div>
												<div class="msg"></div>
												<div class="workhours"></div>
												<div class="btns"> <a class="btn btn-green grabHere" href="#"><span>Забрать отсюда</span></a> </div>
											</div>
											<!-- end .map-point1-->
										</div>
										<!-- end .for-delivery-pickup-->
										<div style="display: none;" class="for-delivery-selected map-point-hor2">
											<!-- <h3 class="h3">Выбранный пункт выдачи</h3> -->
											<div class="map-point">
												<div class="map-point-hor ">
													<div class="text">
														<div class="point-name">Выбранный пункт выдачи</div>
														<div class="addr"></div>
														<div class="msg"></div>
														<div class="workhours"></div>
													</div>
													<!-- end .text-->
													<div class="btns"> <a class="btn btn-green btn-border" href="#"><span>Выбрать другой</span></a> </div>
												</div>
												<!-- end .map-point-hor-->
												<div class="map-size3"></div>
												<!-- end .map-size3-->
											</div>
											<input class="outtaHere" type="text" hidden name="marker_id">
										</div>
										<!-- end .for-delivery-selected-->

									</div>
									<!-- end .form-el-->
									<div class="form-el cart-delivery-courier cart-delivery-street">
										<div class="input">
											<input name="street" class="comment-input input-5" type="text" placeholder="Улица">
											<label class="input-label">Улица</label>
										</div>
										<!-- end .input-->
									</div>
									<!-- end .form-el-->
									<div class="form-el cart-delivery-courier cart-delivery-house">
										<div class="input">
											<input name="house" class="input-6" type="text" placeholder="Дом">
											<label class="input-label">Дом</label>
										</div>
										<!-- end .input-->
									</div>
									<!-- end .form-el-->
									<div class="form-el cart-delivery-courier cart-delivery-office">
										<div class="input">
											<input class="input-7" type="text" placeholder="Офис/кв">
											<label class="input-label">Офис/кв</label>
										</div>
										<!-- end .input-->
									</div>
									<!-- end .form-el-->
									<div class="form-el comment">
										<div class="input">
											<textarea class="js_autosize" placeholder="Комментарий"></textarea>
											<label class="input-label">Комментарий</label>
										</div>
										<!-- end .input-->
									</div>
									<!-- end .form-el-->
								</div>
								<!-- end .form-grid-->

							</div>
							<!-- end .cart-block-->
						</div>
						<!-- end .cart-main-->
						<div class="cart-aside">
							<div class="cart-block">
								<h2 class="h2">Ваш заказ</h2>
								<div class="cart-total">
									<table>
										<tr>
											<td class="sum-product">Товары (1)</td>
											<td class="sum-price"></td>
										</tr>
											<tr>
											<td class="weight-product">Вес</td>
											<td class="weight-price"></td>
										</tr>
										<tr style="display: none;" class="price-promo-wrapper">
											<td>Скидка по промокоду</td>
											<td class="price-promo">0 ₽</td>
										</tr>
										<tr>
											<td class="type-delivery-text">Доставка</td>
											<td class="price-delivery"></td>
										</tr>

										<tr>
											<td>Срок поставки</td>
											<td>Отгрузка со склада</td>
										</tr>
										<tr>
											<td colspan="2">
												<div class="cart-code"> <span class="toggle">Использовать промокод</span>
													<div class="input">
														<input class="input-coupons" type="text" placeholder="Промокод на скидку">
														<div class="action submit click-coupons">Применить</div>
														<div class="action delete delete-button">Удалить</div>
														<div class="action reset reset-button">Отменить</div>
														<!-- <div class="input-info red">Промокод не найден</div> -->
														<div class="input-info input-info-promo">Промокод применен</div>
													</div>
													<!-- <div class="input">
														<input class="invalid" type="text" placeholder="Промокод на скидку" value="SALE">
														<div class="action submit">Применить</div>
														<div class="action delete">Удалить</div>
														<div class="action reset">Отменить</div>
														<div class="input-info red">Промокод не найден</div>
														<div class="input-info green">Промокод применен</div>
													</div>
													<div class="input">
														<input class="done" type="text" placeholder="Промокод на скидку" value="SALE">
														<div class="action submit">Применить</div>
														<div class="action delete">Удалить</div>
														<div class="action reset">Отменить</div>
														<div class="input-info red">Промокод не найден</div>
														<div class="input-info green">Промокод применен</div>
													</div> -->
												</div>

												<!-- end .cart-code-->
											</td>
										</tr>
										<tr class="big">
											<td>Итого</td>
											<td class="sum-price-final"></td>
										</tr>
									</table>
									<div id="fisikal" style="display: none;" class="btn btn-green btn-fis make-order"><span>Перейти к оплате</span></div>
									<div id="juridical" style="display: none;" class="btn btn-green btn-you make-order"><span>Выставить счет</span></div>
								</div>
								<!-- end .cart-total-->
							</div>
							<!-- end .cart-block-->
						</div>
						<!-- end .cart-aside-->
					</div>
					<!-- end .cart-grid-->
				</div>
				<!-- end .max-->
			</div>
			<!-- end .content-section-->
			<div style="display: none;" class="main-content none-cart">
				<div class="content-section center-info-section">
					<div> <img src="/img/icons/cart.svg" alt="">
						<h1 class="h1">Корзина пустая</h1>
						<div>Вы еще не добавили ни одного товара в корзину.</div>
						<a href="/" class="btn btn-green" style="--top: -41.44px; --left: -102.56px;"><span>На главную</span></a>
					</div>
				</div>
				<!-- end .content-section-->
			</div>
		</div>


		<div style="display: none;" id="ip-address">
			<?php echo htmlspecialchars($clientIP); ?>
		</div>
		<!-- end .main-content-->
		<div class="bottom-content">
			<footer class="footer simple">
				<nav class="foot-menu">
					<ul>
						<li>
							<div class="title">КОНТАКТЫ</div>
							<ul>
								<li><a href="tel:88003331182">8 800 333-11-82</a></li>
								<li><a href="mailto:info@vanpak.ru">info@vanpak.ru</a></li>
							</ul>
						</li>
					</ul>
				</nav>
				<!-- end .foot-menu-->
				<a class="foot-logo"><img src="/img/logo-dark.svg" alt="Ванпак" /></a>
				<ul class="foot-soc" aria-label="Мы в соцсетях">
					<!-- <li><a><img src="/img/foot-soc/instagram.svg" alt="Instagram" /></a></li>
					<li><a><img src="/img/foot-soc/facebook.svg" alt="Facebook" /></a></li> -->
					<li><a href="https://rutube.ru/channel/66561165/" target="_blank"><img src="/img/foot-soc/rutube.svg" alt="Rutube" /></a></li>
				</ul>
				<!-- end .foot-soc-->
				<div class="foot-text">© 2006—<?php echo date ( 'Y' ) ; ?>, Vanpak &mdash; эффективные экологичные упаковочные решения. <br/> <noindex><a href="/privacy/">Пользовательские соглашения</a></noindex></div>
				<div class="foot-payments">
					<picture>
						<source srcset="/img/foot-payments-desktop.svg" media="(min-width: 640px) ">
						<img src="/img/foot-payments-mobile.svg" alt="Visa, Mastercard, МИР, СБП">
					</picture>
				</div>
			</footer>
			<!-- end .footer-->
		</div>
		<!-- end .bottom-content-->
		<dialog class="modal-wrap" inert id="modal-callback">
			<form class="modal">
				<h4 class="title">Хотите, мы позвоним?</h4>
				<div>Сообщите ваше имя и номер телефона</div>
				<div class="form-grid">
					<div class="form-el">
						<div class="input input-small">
							<input type="text" placeholder="Имя">
							<label class="input-label">Имя</label>
						</div>
					</div>
					<!-- end .form-el-->
					<div class="form-el">
						<div class="input input-small">
							<input type="tel" placeholder="Телефон">
							<label class="input-label">Телефон</label>
						</div>
					</div>
					<!-- end .form-el-->
					<div class="form-el form-submit">
						<div class="btn btn-small btn-green js_sendExample"><span>Перезвоните мне</span></div>
					</div>
					<!-- end .form-el-->
					<div class="form-el"> Вы соглашаетесь на обработку <a>персональных данных</a> </div>
					<!-- end .form-el-->
				</div>
				<!-- end .form-grid-->
				<button class="link-close modal-close" title="Закрыть"></button>
			</form>
			<!-- end .modal-->
			<div class="modal-fader"></div>
		</dialog>
		<!-- end .modal-wrap-->
		<dialog class="modal-wrap" inert id="modal-status">
			<form class="modal">
				<h4 class="title">Узнайте статус заказа</h4>
				<div class="form-grid">
					<div class="form-el">
						<div class="input input-small">
							<input type="text" placeholder="Номер заказа">
							<label class="input-label">Номер заказа</label>
						</div>
					</div>
					<!-- end .form-el-->
					<div class="form-el">
						<div class="input input-small">
							<input type="tel" placeholder="Номер телефона, который вы указывали при заказе">
							<label class="input-label">Номер телефона, который вы указывали при заказе</label>
						</div>
					</div>
					<!-- end .form-el-->
					<div class="form-el form-submit">
						<div class="btn btn-small btn-green"><span>Узнать статус</span></div>
					</div>
					<!-- end .form-el-->
				</div>
				<!-- end .form-grid-->
				<button class="link-close modal-close" title="Закрыть"></button>
			</form>
			<!-- end .modal-->
			<div class="modal-fader"></div>
		</dialog>
		<!-- end .modal-wrap-->
		<dialog class="modal-wrap" inert id="thankyou">
			<form class="modal modal-done">
				<img src="img/icons/happy.svg" alt="" />
				<h4 class="title">Спасибо за ваше обращение</h4>
				<div>Наш менеджер свяжется с вами как можно скорее.</div>
				<div class="modal-btns">
					<div class="btn btn-stroke-grey modal-close"><span>Закрыть</span></div>
				</div>
				<button class="link-close modal-close" title="Закрыть"></button>
			</form>
			<!-- end .modal-->
			<div class="modal-fader"></div>
		</dialog>
		<!-- end .modal-wrap-->
		<dialog class="modal-wrap" inert id="modal-delete">
			<div class="modal">
				<h4 class="title">Удалить выбранное</h4>
				<div>Действительно удалить выбранные товары из корзины?</div>
				<div class="modal-btns">
					<div class="btn btn-stroke-grey modal-close"><span>Отмена</span></div>
					<div class="btn btn-green js_delete-submit"><span>Удалить</span></div>
				</div>
				<!-- end .modal-btns-->
				<button class="link-close modal-close" title="Закрыть"></button>
			</div>
			<!-- end .modal-->
			<div class="modal-fader"></div>
		</dialog>
		<!-- end .modal-wrap-->
		<dialog class="modal-wrap" inert id="modal-delete-single">
			<div class="modal">
				<h4 class="title">Удалить товар</h4>
				<div>Действительно удалить этот товар из корзины?</div>
				<div class="modal-btns">
					<div class="btn btn-stroke-grey modal-close"><span>Отмена</span></div>
					<div class="btn btn-green js_delete-submit-single"><span>Удалить</span></div>
				</div>
				<!-- end .modal-btns-->
				<button class="link-close modal-close" title="Закрыть"></button>
			</div>
			<!-- end .modal-->
			<div class="modal-fader"></div>
		</dialog>
		<!-- end .modal-wrap-->
	</div>
	<!-- end .mainwrap-->
	<script src="../js/jquery-3.7.1.min.js"></script>
	<script src="../js/jquery.inputmask.min.js"></script>
	<script src="../js/main.js?v=?<?=time()?>"></script>
	<script src="../js/input-num.js?v=?<?=time()?>"></script>
	<script src="../js/cart.js?v=<?=time()?>"></script>
	<!-- <script src="../js/input-select.js"></script> -->
	<script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU&amp;" type="text/javascript"></script>
	<script>
		let markers = []
	</script>
	<script src="../js/send_callback.js?v=<?=time()?>"></script>
	<!-- <script src="coupons.js"></script> -->

	<script>
		let freeDelivery = false;
		let isSale = 0;
		let allSumCart = 0;
		let percent = 0;
		let minSumCart = 0;
		let isCheckPromo = false;

		let currentPriceDelivery = 0;
		let currentPriceToPVZ = null;


		let cityCode = null;
	</script>

	<script>
		const localeDeliveryType = localStorage.getItem('delivery') + '' || null;
	</script>

	<script>
		// перенести в cart-added
		const retrievedObjectString = localStorage.getItem('cartObj');
		const retrievedObject = JSON.parse(retrievedObjectString);

		const objCart = retrievedObjectString?.length ? retrievedObject : {};
		const cartArticuls = Object.keys(objCart);




		const staffDataDiv = document.getElementById('staffData');
		const jsonData = staffDataDiv.innerHTML;


		const staffArray = JSON.parse(jsonData);

		const cartBasket = document.querySelector('.cart-basket');

		let isLoading = false


		staffArray.forEach(staff => {
			let currentValue = 0;
			for (let key in objCart) {
				if (key === staff.staff_slug) {
					currentValue = Number(objCart[key])
				}
			}



			if (currentValue) {
				let currentPriceForOne = staff.staff_price1;

				isLoading = true;

				let check

				for (let i = 1; i <= 4; i++) {

					if (currentValue >= Number(staff[`staff_grad${i}`]) && Number(staff[`staff_grad${i}`])) {
						currentPriceForOne = staff[`staff_price${i}`]
					}
				}



				const currentPrice = Number(currentPriceForOne) * currentValue;

				const cartElement = document.createElement('div');
				cartElement.className = 'cart-basket-el j-prod';
				cartElement.innerHTML = `
            <label class="check">
                <input type="checkbox">
                <span class="checkbox"></span>
            </label>
            <a target="_blank" href="/${staff.staff_href}" class="image"><img class="to-scale" src="/img/${staff.staff_preview}" alt="" /></a>
            <div class="text"><a target="_blank" href="/${staff.staff_href}">${staff.staff_title}</a></div>
            
				<div class="cart-count__wrapper">

				<div data-grad1="${staff.staff_grad1}"
				data-grad2="${staff.staff_grad2}"
				data-grad3="${staff.staff_grad3}"
				data-grad4="${staff.staff_grad4}"
				data-price1="${staff.staff_price1}"
				data-price2="${staff.staff_price2}"
				data-price3="${staff.staff_price3}"
				data-price4="${staff.staff_price4}"
				data-linkImg="${staff.staff_preview}"
				data-link="${staff.staff_href}"

				data-title="${staff.staff_title}"
				data-articul="${staff.staff_slug}"
				data-weight="${staff.staff_weight}"

					
				class="input input-num j-prod-data" data-max="${staff.staff_quantity}">
                <div class="minus">-</div>
                <input type="text" inputmode="numeric" value="${currentValue}">

                <div class="plus">+</div>
            </div>

				<div style="font-size: 14px; text-aligh: center;padding-left:0px; margin-top: 4px; ${currentValue > 1 ? 'ok' : 'opacity: 0'}" class="price"><strong>${formattingNumber(currentPriceForOne)} ₽</strong>/шт</div>

				</div>
                <input class="currentPriceForOne" type="hidden"  value="${currentPriceForOne}">
            
            <div class="sum">${formattingNumber(currentPrice)} ₽</div>
            <a class="delete js_modal js-prod-delete" title="Удалить товар" href="#modal-delete-single">
                <svg width="24" height="24">
                    <use xlink:href="/img/sprite.svg#trash"></use>
                </svg>
            </a>
            <dialog class="cart-basket-deleted" inert>
                <div class="inner">
                    <div>
                        <div class="big">Товар удален из корзины</div>
                        ${staff.staff_title}
                    </div>
                    <div class="btn btn-stroke-green">
                        <svg width="20" height="20">
                            <use xlink:href="/img/sprite.svg#restore"></use>
                        </svg>
                        <span>Восстановить</span>
                    </div>
                </div>
            </dialog>
        `;
				cartBasket.appendChild(cartElement);
			}

		});

		const content = document.querySelector('.main-cart')
		const contentNone = document.querySelector('.none-cart')
		if (!isLoading) {
			content.style.display = 'none';
			contentNone.style.display = 'block';
		} else {
			content.style.display = 'block';
			contentNone.style.display = 'none';
		}


		//логика каунтера
		const pluses = document.querySelectorAll('.plus');
		const minuses = document.querySelectorAll('.minus');

		const numericInput = document.querySelectorAll('input[inputmode="numeric"]');



		numericInput.forEach(plus => {
			plus.addEventListener('input', e => {
				const parrentElement = plus.closest('.cart-basket-el');
				const input = parrentElement.querySelector('.input.input-num');
				const sum = parrentElement.querySelector('.sum');
				const currentPriceForOneElement = parrentElement.querySelector('.currentPriceForOne');

				const valueInput = Number(input.querySelector('input').value);
				const priceElement = parrentElement.querySelector('.price strong');
				const priceElementText = parrentElement.querySelector('.price');
				const articul = input.getAttribute('data-articul');
				const grad1 = input.getAttribute('data-grad1');
				const grad2 = input.getAttribute('data-grad2');
				const grad3 = input.getAttribute('data-grad3');
				const grad4 = input.getAttribute('data-grad4');
				const price1 = input.getAttribute('data-price1');
				const price2 = input.getAttribute('data-price2');
				const price3 = input.getAttribute('data-price3');
				const price4 = input.getAttribute('data-price4');
				const max = input.getAttribute('data-max');

				if (valueInput > max) {
					return;
				}

				let currentPriceForOne = price1;


				if (valueInput > 1) {
					priceElementText.style.opacity = '1'
				} else {
					priceElementText.style.opacity = '0'
				}



				if (valueInput >= Number(grad1) && Number(grad1)) {
					currentPriceForOne = price1
				}
				if (valueInput >= Number(grad2) && Number(grad2)) {
					currentPriceForOne = price2
				}
				if (valueInput >= Number(grad3) && Number(grad3)) {
					currentPriceForOne = price3
				}
				if (valueInput >= Number(grad4) && Number(grad4)) {
					currentPriceForOne = price4
				}


				const currentPrice = currentPriceForOne * valueInput;
				currentPriceForOneElement.value = currentPriceForOne;
				sum.textContent = `${formattingNumber(currentPrice)} ₽`;
				priceElement.textContent = `${formattingNumber(currentPriceForOne)} ₽`;
				const cdekCityCode = document.getElementById('cdek-city-code').value;
				getDeliveryPrices(cdekCityCode);
				setTimeout(() => {
					calculation()
				}, 1000);
			})
		})

		pluses.forEach(plus => {
			plus.addEventListener('click', e => {
				setTimeout(() => {

				const parrentElement = plus.closest('.cart-basket-el');
				const input = parrentElement.querySelector('.input.input-num');
				const currentPriceForOneElement = parrentElement.querySelector('.currentPriceForOne');

				const sum = parrentElement.querySelector('.sum');
				const valueInput = Number(input.querySelector('input').value) + 1;
				const priceElement = parrentElement.querySelector('.price strong');
				const priceElementText = parrentElement.querySelector('.price');
				const articul = input.getAttribute('data-articul');
				const grad1 = input.getAttribute('data-grad1');
				const grad2 = input.getAttribute('data-grad2');
				const grad3 = input.getAttribute('data-grad3');
				const grad4 = input.getAttribute('data-grad4');
				const price1 = input.getAttribute('data-price1');
				const price2 = input.getAttribute('data-price2');
				const price3 = input.getAttribute('data-price3');
				const price4 = input.getAttribute('data-price4');
				const max = input.getAttribute('data-max');
				console.log(valueInput);
				
				if (valueInput > max) {
					return;
				}

				let currentPriceForOne = price1;

				if (valueInput > 1) {
					priceElementText.style.opacity = '1'
				} else {
					priceElementText.style.opacity = '0'
				}



				if (valueInput >= Number(grad1) && Number(grad1)) {
					currentPriceForOne = price1
				}
				if (valueInput >= Number(grad2) && Number(grad2)) {
					currentPriceForOne = price2
				}
				if (valueInput >= Number(grad3) && Number(grad3)) {
					currentPriceForOne = price3
				}
				if (valueInput >= Number(grad4) && Number(grad4)) {
					currentPriceForOne = price4
				}


				const currentPrice = currentPriceForOne * valueInput;
				currentPriceForOneElement.value = currentPriceForOne;

				sum.textContent = `${formattingNumber(currentPrice)} ₽`;
				priceElement.textContent = `${formattingNumber(currentPriceForOne)} ₽`;

				console.log(input,input.querySelector('input').value);
				const cdekCityCode = document.getElementById('cdek-city-code').value;

				getDeliveryPrices(cdekCityCode);
				setTimeout(() => {
					calculation()
				}, 1000);

				}, 500);

			})
		})

		minuses.forEach(plus => {
			plus.addEventListener('click', e => {
				setTimeout(() => {
				
				const parrentElement = plus.closest('.cart-basket-el');
				const input = parrentElement.querySelector('.input.input-num');
				const currentPriceForOneElement = parrentElement.querySelector('.currentPriceForOne');

				const sum = parrentElement.querySelector('.sum');
				const priceElement = parrentElement.querySelector('.price strong');
				const priceElementText = parrentElement.querySelector('.price');
				const valueInput = Number(input.querySelector('input').value) - 1;
				const articul = input.getAttribute('data-articul');
				const grad1 = input.getAttribute('data-grad1');
				const grad2 = input.getAttribute('data-grad2');
				const grad3 = input.getAttribute('data-grad3');
				const grad4 = input.getAttribute('data-grad4');
				const price1 = input.getAttribute('data-price1');
				const price2 = input.getAttribute('data-price2');
				const price3 = input.getAttribute('data-price3');
				const price4 = input.getAttribute('data-price4');
				console.log(valueInput);

				if (valueInput == 0) {
					return;
				}

				let currentPriceForOne = price1;

				if (valueInput > 1) {
					priceElementText.style.opacity = '1'
				} else {
					priceElementText.style.opacity = '0'
				}



				if (valueInput >= Number(grad1) && Number(grad1)) {
					currentPriceForOne = price1
				}
				if (valueInput >= Number(grad2) && Number(grad2)) {
					currentPriceForOne = price2
				}
				if (valueInput >= Number(grad3) && Number(grad3)) {
					currentPriceForOne = price3
				}
				if (valueInput >= Number(grad4) && Number(grad4)) {
					currentPriceForOne = price4
				}


				const currentPrice = currentPriceForOne * valueInput;
				currentPriceForOneElement.value = currentPriceForOne;
				sum.textContent = `${formattingNumber(currentPrice)} ₽`;
				priceElement.textContent = `${formattingNumber(currentPriceForOne)} ₽`;
				const cdekCityCode = document.getElementById('cdek-city-code').value;
				getDeliveryPrices(cdekCityCode);
				setTimeout(() => {
					calculation()
				}, 1000);
				}, 500);

			})
		})

		const selectedDeliveryRadio = document.querySelectorAll('input[name="delivery"]');

		selectedDeliveryRadio.forEach((radio) => {
			radio.addEventListener('change', e => {
				calculation()
			})
		})

		function calculation() {

			console.log("Перерасчет суммы");
			const numericInput = document.querySelectorAll('input[inputmode="numeric"]');
			const sumProduct = document.querySelector('.sum-product');
			const sumPrice = document.querySelector('.sum-price');
			const weight = document.querySelector('.weight-price');

			const sumPriceFinal = document.querySelector('.sum-price-final');
			const sums = document.querySelectorAll('.sum')
			const deliveryElement = document.querySelector('.price-delivery')
			const deliveryElement2 = document.querySelector('.price-delivery2')
			const selectedDeliveryMethod = document.querySelector('input[name="delivery"]:checked');
			const promoPriceElement = document.querySelector('.price-promo')
			const pvzPrice = document.querySelector('.q-pvz-price')
			const typeDeliveryText = document.querySelector('.type-delivery-text')

			let priceDelivery = freeDelivery ? 0 : currentPriceDelivery



			if (selectedDeliveryMethod.classList.contains('cart-delivery-self')) {
				priceDelivery = currentPriceToPVZ;
				localStorage.setItem('delivery', 'self')
				typeDeliveryText.textContent = 'Доставка в пункт выдачи'
			} else {
				priceDelivery = currentPriceDelivery
				localStorage.setItem('delivery', 'courier')
				typeDeliveryText.textContent = 'Доставка курьером до двери'
				priceDelivery = freeDelivery ? 0 : priceDelivery
				deliveryElement.textContent = `${priceDelivery} ₽`;
			}

			priceDelivery = freeDelivery ? 0 : priceDelivery

			let finalSum = 0

			const cartObj = {}

			let valueSum = 0
			let priceSum = 0

			let itemsCount = 0;

			let totalWeight = 0;

			numericInput.forEach((item) => {
				if (item.value) {

					const parrentElement = item.closest('.j-prod-data');

	    			let isDeleted = parrentElement.getAttribute('is-deleted')?parrentElement.getAttribute('is-deleted'):"0";
					if (isDeleted==="0") {
			    		let weight = parrentElement.getAttribute('data-weight');
						weight = weight.replace(",",".");
					    weight = parseFloat(weight) || 1;
					    
		

					    totalWeight += weight * item.value ;
						valueSum += Number(item.value)
						const articul = item.parentElement.getAttribute('data-articul');
						cartObj[articul] = item.value;
					}
				}
			})

			sums.forEach((item) => {
				const parrentGrandElement = item.closest('.j-prod');
				const parrentElement = parrentGrandElement.querySelector('.j-prod-data');
				let isDeleted = parrentElement.getAttribute('is-deleted')?parrentElement.getAttribute('is-deleted'):"0";
				if (isDeleted==="0") {


					itemsCount++;
					priceSum += Number(item.textContent.replace(/\D/g, ''))
				}
			})


			if (minSumCart > priceSum) {
				const couopnsButton = document.querySelector('.click-coupons');
				setTimeout(() => {
					couopnsButton.click()
				}, 50)
			} else {
				const inputInfo = document.querySelector('.input-info-promo')
				if (inputInfo.classList.contains('red')) {
					const couopnsButton = document.querySelector('.click-coupons');
					setTimeout(() => {
						couopnsButton.click()
					}, 50)

				}
			}

			allSumCart = priceSum;
			finalSum = priceSum


			if (selectedDeliveryMethod.classList.contains('cart-delivery-self')) {
				if (freeDelivery) {
					deliveryElement.textContent = `Бесплатно`
				} else {
					deliveryElement.textContent = `${currentPriceToPVZ} ₽`
				}

				pvzPrice.textContent = `${currentPriceToPVZ} ₽`


			} else {


			}



			if (percent) {
				const sale = Math.ceil((priceSum * percent) / 100)
				promoPriceElement.textContent = `${formattingNumber(sale)} ₽`
				finalSum = priceSum - sale
			}

			if (isSale) {
				promoPriceElement.textContent = `${formattingNumber(isSale)} ₽`
				finalSum = priceSum - isSale;
			}

			localStorage.setItem('cartObj', JSON.stringify(cartObj))


			sumProduct.textContent = `Товары (${valueSum})`
			weight.textContent = `${parseFloat(`${totalWeight}`).toFixed(2)} кг`;
			sumPrice.textContent = `${formattingNumber(priceSum)} ₽`
			sumPriceFinal.textContent = `${formattingNumber(finalSum + priceDelivery)} ₽`


			const content = document.querySelector('.main-cart')
			const contentNone = document.querySelector('.none-cart')
				setTimeout(() => {

					if (itemsCount === 0) {
						content.style.display = 'none';
						contentNone.style.display = 'block';
					} else {
						content.style.display = 'block';
						contentNone.style.display = 'none';
					}
				}, 4000);

		}


		const deleteButtons = document.querySelectorAll('.js_delete-submit-single')
		const deleteButtons2 = document.querySelectorAll('.js_delete-submit')
		const deleteButtonsFromProdsTable = document.querySelectorAll('.js-prod-delete');


		deleteButtonsFromProdsTable.forEach((deleteButton) => {
			deleteButton.addEventListener('click', e => {

				const parrentElement = deleteButton.closest('.cart-basket-el');
				const input = parrentElement.querySelector('.j-prod-data');

				input.setAttribute('is-deleted',"1");

	
			})
		})


		deleteButtons.forEach((deleteButton) => {
			deleteButton.addEventListener('click', e => {


				const cdekCityCode = document.getElementById('cdek-city-code').value;
				getDeliveryPrices(cdekCityCode);

				setTimeout(() => {

					calculation()
				}, 1000)
			})
		})

		deleteButtons2.forEach((deleteButton) => {
			deleteButton.addEventListener('click', e => {


				const cdekCityCode = document.getElementById('cdek-city-code').value;
				getDeliveryPrices(cdekCityCode);

				setTimeout(() => {
					calculation()
				}, 5100)
			})
		})




		function formattingNumber(num) {
			return Number(num).toLocaleString('ru-RU');
		}

		function formattingString(str) {
			return Number(str.replace(/\s+/g, ''));
		}
	</script>

	<script>

		const inputInn = document.querySelector('#input-inn')
		const inputAdres = document.querySelector('#input-adres')

		inputInn.addEventListener('input', e => {

			const popupInn = document.querySelector('.input-popup-inn')
			var url = "https://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/party";
			var token = "610c3ee48e4d741546a3d1beeb3ec0d3b037913a";
			var query = e.currentTarget.value;
			var secret = 'ec6ad0adc5c172f65269325ef21a169523fd3d47'

			var options = {
				method: "POST",
				mode: "cors",
				headers: {
					"Content-Type": "application/json",
					"Accept": "application/json",
					"Authorization": "Token " + token,
					"X-Secret": secret
				},
				body: JSON.stringify({
					query: query
				})
			}

			const inputDelete = document.querySelectorAll('.input-popup-link-inn')
			inputDelete.forEach((item) => {
				item.remove()
			})

			fetch(url, options)
				.then(response => response.json())
				.then(result =>{
				console.log(result);

					result.suggestions.forEach((item) => {


					const city = item.data.address.data.city ? item.data.address.data.city : item.data.address.data.region;

					let str = `${item.data.name.short_with_opf} ${item.data.inn} ${city ? `(${city})` : ''}`;
					let newDiv = document.createElement("div");
					newDiv.classList.add("input-popup-link");
					newDiv.classList.add("input-popup-link-inn");
					newDiv.textContent = str;
					popupInn.appendChild(newDiv);
											
							
					});
					if (result.suggestions.length > 0) {
						popupInn.classList.add('open');

					}
				})
				.catch(error => console.log("error", error))
				.finally(
					() => {
					const inputDelete = document.querySelectorAll('.input-popup-link-inn')
					inputDelete.forEach((item) => {
						item.addEventListener('click', e => {
							inputInn.value = item.textContent
							popupInn.classList.remove('open')
						})
					})

				});
		})



		inputAdres.addEventListener('input', e => {
			if (3 > e.target.value.length) {
				return;
			}
			const popupAddr = document.querySelector('.input-popup-adres')
			var url = "https://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/address";
			var token = "610c3ee48e4d741546a3d1beeb3ec0d3b037913a";
			var query = e.target.value;
			var secret = 'ec6ad0adc5c172f65269325ef21a169523fd3d47'

			var options = {
				method: "POST",
				mode: "cors",
				headers: {
					"Content-Type": "application/json",
					"Accept": "application/json",
					"Authorization": "Token " + token,
					"X-Secret": secret
				},
				body: JSON.stringify({
					query: query
				})
			}

			const inputDelete = document.querySelectorAll('.input-popup-link-adres')
			inputDelete.forEach((item) => {
				item.remove()
			})

			fetch(url, options)
				.then(response => response.json())
				.then(result => {
					console.log("inputAdres dadata suggestions",result);
						const uniqueCities = result.suggestions.reduce((acc, item) => {
							const city = item.data.city;

							if (city && !acc.includes(city)) {
								acc.push(city);
							}
							return acc;
						}, []);

						uniqueCities.forEach((city) => {
							const regions = result.suggestions.filter(item => item.data.city === city);
							const region = regions.length > 0 ? regions[0].data.region_with_type : '';
							const postalCodes = result.suggestions.filter(item => item.data.city === city);
							const postalCode = postalCodes.length > 0 ? postalCodes[0].data.postal_code : '';



							let str = `${city} (${region})`;
							let newDiv = document.createElement("div");

							newDiv.classList.add("input-popup-link");
							newDiv.classList.add("input-popup-link-adres");
							newDiv.setAttribute('data-city', city);
							newDiv.setAttribute('data-postal-code', postalCode);

							newDiv.textContent = str;

							popupAddr.appendChild(newDiv);
						});
						if (uniqueCities.length > 0) {
							popupAddr.classList.add('open');

						}
					}

				)

				.catch(error => console.log("error", error))
				.finally(() => {
					const inputDelete = document.querySelectorAll('.input-popup-link-adres')
					inputDelete.forEach((item) => {
						item.addEventListener('click', e => {
							const city = item.getAttribute('data-city');
							inputAdres.value = item.textContent;

							localStorage.setItem('city', item.textContent);
		        			localStorage.removeItem('mapContent');
		        			localStorage.removeItem('map');



							const cityPostalCode = item.getAttribute('data-postal-code');

							document.querySelector('input[name="city-postal-code"]').value = cityPostalCode;


							popupAddr.classList.remove('open');
							getCode(city);

						})
					})


				})
		})

		function getCode(value) {
			console.log("getCode",value);
			let city = value;
			if (value.includes(',')) {
				const valueParts = value.split(', ');
				city = valueParts.length > 1? valueParts[1]:valueParts[0];
			}

			fetch('cityCode.php', {
					method: 'POST',
					headers: {
						'Content-Type': 'application/x-www-form-urlencoded',
					},
					body: `city=${encodeURIComponent(city)}`
				})
				.then(response => {
					if (!response.ok) {
						throw new Error('Network response was not ok');
					}
					return response.json();
				})
				.then(result => {

					if (result && result.data && Array.isArray(result.data) && result.data.length > 0) {
						document.getElementById('cdek-city-code').value = result.data[0].cityCode;
					  	getPickupPoints(result.data[0].cityCode, city);
					  	getDeliveryPrices(result.data[0].cityCode, city);

						setTimeout(() => {
							calculation()
						}, 1000);

					}else{
						console.error('cityCode.php город не найден',result,value);
					}
				
				})
				.catch(error => {
					console.error('Произошла ошибка:', error);
				});
		}



		function getLocation() {
			let cityName =  localStorage.getItem('city');
			if (cityName) {
				console.log("getLocation cityName from localStorage",cityName);

				inputAdres.value = cityName;

				if (cityName.includes("(")) {
					cityName = cityName.replace(/\(.*?\)\s*/g, '').trim();

				}else if(cityName.includes(", ")){
					cityName = cityName.replace(/^(?:.*,\s*)?(?:[а-яА-Я]{1,4}\.?\s*)/i, '').trim();

				}
				

				getCode(cityName);

			} else {


				var url = "https://suggestions.dadata.ru/suggestions/api/4_1/rs/iplocate/address?ip=";
				var token = "610c3ee48e4d741546a3d1beeb3ec0d3b037913a";
				var secret = 'ec6ad0adc5c172f65269325ef21a169523fd3d47'
				var query = document.querySelector('#ip-address').textContent;

				var options = {
					method: "GET",
					mode: "cors",
					headers: {
						"Content-Type": "application/json",
						"Accept": "application/json",
						"Authorization": "Token " + token,
						"X-Secret": secret
					}
				}

				fetch(url + query, options)
					.then(response => response.json())
					.then(result => {
						console.log("getLocation",result);
						cityName = result.location.value.replace(/^(?:.*,\s*)?(?:[а-яА-Я]{1,4}\.?\s*)/i, '').trim();
						let cityPostalCode = result.location.data.postal_code;
						document.querySelector('input[name="city-postal-code"]').value = cityPostalCode;
						inputAdres.value = result.location.value;
						localStorage.setItem('city', result.location.value);

						getCode(cityName)
					})
					.catch(error => console.log("error", error));
			}	
		}


		async function getDeliveryPrices(code, value) {
			const products = document.querySelectorAll('.j-prod-data');

			let totalWeight = 0;

			// Перебираем все элементы
			products.forEach(product => {
			    // Получаем значение data-weight атрибута и преобразуем в число
			    // console.log();
			    let weight = product.getAttribute('data-weight');
			    let isDeleted = product.getAttribute('is-deleted')?product.getAttribute('is-deleted'):"0";
			    console.log('is-deleted', isDeleted);
				if (isDeleted==="0") {

					weight = weight.replace(",",".");
				    weight = parseFloat(weight) || 1;
				    
				    // Находим дочерний input и берем его значение
				    const input = product.querySelector('input');
				    const inputValue = input ? parseInt(input.value)  : 1;
				    console.log('Общий вес:', weight,inputValue,input,isDeleted);
				    // Умножаем и добавляем к общей сумме
				    totalWeight += weight * inputValue * 1000;
				}

			});

			// Выводим общий вес в консоль
			console.log('Общий вес:', totalWeight);

			let res = await fetch('deliveryprices.php', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded',
				},
				body: `city=${encodeURIComponent(code)}&totalWeight=${parseInt(totalWeight)}`
			});

			const text2 = await res.text();
			const jsonObject2 = JSON.parse(text2);
			console.log("getAdresses-jsonObject2",jsonObject2);


			let toPVZ = jsonObject2.tariff_codes.find((item) => item.tariff_code == 136) || null;

			if (!toPVZ) {
				toPVZ = jsonObject2.tariff_codes.find((item) => item.tariff_code == 483) || null;
			}

			let toDoor = jsonObject2.tariff_codes.find((item) => item.tariff_code == 137) || null;

			if (!toDoor) {
				toDoor = jsonObject2.tariff_codes.find((item) => item.tariff_code == 482) || null;
			}

			const priceDelivery = document.querySelector('.price-delivery2')
			priceDelivery.textContent = `${toDoor.delivery_sum} ₽`;
			currentPriceDelivery = 0;
			currentPriceToPVZ = 0;
			if (toPVZ && typeof toPVZ !== 'undefined') {
				currentPriceToPVZ = toPVZ.delivery_sum;
			}
			if (toDoor && typeof toDoor !== 'undefined') {
				currentPriceDelivery = toDoor.delivery_sum;
			}
		}

		async function getPickupPoints(code, value) {







			try {

				let response = await fetch('cd.php', {
					method: 'POST',
					headers: {
						'Content-Type': 'application/x-www-form-urlencoded',
					},
					body: `city=${encodeURIComponent(code)}`
				});





				const text = await response.text();
				const jsonObject = JSON.parse(text);
				console.log('cd.php',jsonObject);
				const pvz = document.querySelector('.q-pvz')
				const pvzPrice = document.querySelector('.q-pvz-price')
				const pvzElement = document.querySelector('.pvz-radio')







				const result = [];



				if (jsonObject?.data?.Pvz) {
					pvzElement.classList.remove('disabled')
				} else {
					const courierElement = document.querySelector('.courier')

					courierElement.click()
					pvz.textContent = 'Нет пунктов выдачи'
					pvzPrice.textContent = ''
					pvzElement.classList.add('disabled')
					return;
				}

				jsonObject.data.Pvz.forEach((item, id) => {
					if (item['@attributes']['Type'] != "POSTAMAT") {
						const obj = {}
						obj.id = id;
						obj.x = item['@attributes'].coordY
						obj.y = item['@attributes'].coordX
						obj.name = item['@attributes'].Name
						obj.address = item['@attributes'].Address
						obj.code = item['@attributes'].Code



						obj.msg = item['@attributes'].AddressComment || ''
						obj.price = 0
						// obj.hrs = formatWorkHours(item['WorkTimeY'])
						obj.hrs = item['WorkTime']

						obj.modalContent = '<div class="big">Как добраться</div>'


						result.push(obj)
					}

				})



				if (result.length) {
					pvz.textContent = `${result.length} пунктов самовывоза`

				}



				markers = result





				maps()




			} catch (error) {
				console.error('Ошибка:', error);
			}
		}

		function getWeekdayName(day) {
			const weekdays = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
			return weekdays[day - 1];
		}


		function formatWorkHours(hours) {
			let weekdays = {};

			hours.forEach((item) => {
				const day = parseInt(item['@attributes'].day);
				const periods = item['@attributes'].periods.split('/');
				const start = periods[0];
				const end = periods[1];

				if (day >= 1 && day <= 5) {

					weekdays['Пн-Пт'] = `${start}-${end}`;
				} else {

					weekdays['Сб-Вс'] = `${start}-${end}`;
				}
			});


			return Object.entries(weekdays)
				.map(([days, period]) => `${days} ${period}`)
				.join(', ');
		}


		getLocation()
	</script>


	<script>
		const couopnsButton = document.querySelector('.click-coupons');
		const resetButton = document.querySelector('.reset-button');
		const deleteButton = document.querySelector('.delete-button');
		const myInput = document.querySelector('.input-coupons');
		const PromoPriceWrapper = document.querySelector('.price-promo-wrapper')

		const inputInfoElement = document.querySelector('.input-info-promo')

		couopnsButton.addEventListener('click', handleFormSubmit);

		resetButton.addEventListener('click', resetPromo);
		deleteButton.addEventListener('click', resetPromo);

		myInput.addEventListener('input', function() {

			this.value = this.value.toUpperCase();
		});

		const textForCoupons = [
			'Промокод успешно применен',
			'Промокод действует при заказе от',
			'Промокод уже был использован ранее',
			'Промокод не существует, проверьте правильность ввода',
			'Срок действия промокода истек'
		]

		function resetPromo(e) {

			inputInfoElement.style.display = 'none';
			PromoPriceWrapper.style.display = 'none';
			freeDelivery = false;
			isSale = 0;
			percent = 0;
			minSumCart = 0;
			myInput.classList.remove('invalid')
			myInput.classList.remove('done')
			myInput.value = ''
			inputInfoElement.classList.remove('red');
			inputInfoElement.classList.remove('green');
			inputInfoElement.classList.remove('green');
			localStorage.setItem('promo', '');
			calculation()
		}

		async function handleFormSubmit(e) {
			e.preventDefault();

			freeDelivery = false;
			isSale = 0;
			percent = 0;
			minSumCart = 0;

			isCheckPromo = true;


			const couponCode = myInput.value;

			try {

				let response = await fetch('coupons.php', {
					method: 'POST',
					headers: {
						'Content-Type': 'application/x-www-form-urlencoded',
					},
					body: `code=${encodeURIComponent(couponCode)}&sum=${encodeURIComponent(allSumCart)}`,
				});

				const text = await response.text();
				const jsonObject = JSON.parse(text);



				myInput.classList.remove('invalid')
				myInput.classList.remove('done')
				inputInfoElement.classList.remove('red');
				inputInfoElement.classList.remove('green');
				inputInfoElement.classList.remove('green');

				if (Number(jsonObject.text) == 1) {
					inputInfoElement.style.display = 'block';
					inputInfoElement.textContent = textForCoupons[0];
					myInput.classList.add('done')
					inputInfoElement.classList.add('green');

					localStorage.setItem('promo', couponCode);

					myInput.setAttribute('data-coupon_amount_type', jsonObject.type);
					myInput.setAttribute('data-coupon_amount', jsonObject.discount);


					if (jsonObject.type == "delivery") {

						freeDelivery = true;
						minSumCart = Number(jsonObject.min)
						calculation()
					}
					if (jsonObject.type == "percent") {
						percent = Number(jsonObject.discount)
						PromoPriceWrapper.style.display = 'contents';
						minSumCart = Number(jsonObject.min)
						calculation()
					}
					if (jsonObject.type == "rub") {
						isSale = Number(jsonObject.discount)
						PromoPriceWrapper.style.display = 'contents';
						minSumCart = Number(jsonObject.min)
						calculation()
					}
				}
				if (Number(jsonObject.text) == 4) {
					inputInfoElement.style.display = 'block';
					inputInfoElement.classList.add('red');
					inputInfoElement.textContent = `${textForCoupons[1]} ${jsonObject.min} ₽`
					myInput.classList.add('invalid')
					minSumCart = Number(jsonObject.min)
					localStorage.setItem('promo', '');
				}
				if (Number(jsonObject.text) == 3) {
					inputInfoElement.style.display = 'block';
					inputInfoElement.classList.add('red');
					inputInfoElement.textContent = textForCoupons[2]
					myInput.classList.add('invalid')
					localStorage.setItem('promo', '');
				}
				if (Number(jsonObject.text) == 2) {
					inputInfoElement.style.display = 'block';
					inputInfoElement.classList.add('red');
					inputInfoElement.textContent = textForCoupons[3]
					myInput.classList.add('invalid')
					localStorage.setItem('promo', '');
				}
				if (Number(jsonObject.text) == 5) {
					inputInfoElement.style.display = 'block';
					inputInfoElement.classList.add('red');
					inputInfoElement.textContent = textForCoupons[4]
					myInput.classList.add('invalid')
					localStorage.setItem('promo', '');
				}




			} catch (error) {
				console.error('Ошибка:', error);
			}
		}
	    function cleanPhoneNumber(phone) {
	        return phone.replace(/\D/g, '');
	    }
		const promoLocal = localStorage.getItem('promo');
		const cartCode = document.querySelector('.cart-code')

		if (promoLocal) {

			setTimeout(() => {
				cartCode.classList.add('open')
				myInput.value = promoLocal
				couopnsButton.click()
			}, 100)
		}

		const inputCheckboxesGig = document.querySelectorAll('.input-checkboxes-big')
		const commentCheckboxes = document.querySelector('.comment')


		const deliveryPickupContainer = document.querySelector('.for-delivery-pickup')

		setInterval(() => {
			if (deliveryPickupContainer.style.display === 'none') {
				commentCheckboxes.style.display = 'block'
			}
		}, 500)

		const commentInput = document.querySelector('.comment-input')

		commentInput.addEventListener('input', e => {
			commentCheckboxes.style.display = 'block'
		})






		const input1Element = document.querySelector('.input-1')
		input1Element.addEventListener('input', e => {
			localStorage.setItem('input1', JSON.stringify(e.currentTarget.value));
		})
		const input1ElementValue = JSON.parse(localStorage.getItem('input1')) || null;
		if (input1ElementValue) input1Element.value = input1ElementValue;

		const input2Element = document.querySelector('.input-2')
		input2Element.addEventListener('input', e => {
			localStorage.setItem('input2', JSON.stringify(e.currentTarget.value));
		})
		const input2ElementValue = JSON.parse(localStorage.getItem('input2')) || null;
		if (input2ElementValue) input2Element.value = input2ElementValue;

		const input4Element = document.querySelector('.input-4')
		input4Element.addEventListener('input', e => {
			localStorage.setItem('input4', JSON.stringify(e.currentTarget.value));
		})
		const input4ElementValue = JSON.parse(localStorage.getItem('input4')) || null;
		if (input4ElementValue) input4Element.value = input4ElementValue;

		const input5Element = document.querySelector('.input-5')
		input5Element.addEventListener('input', e => {
			localStorage.setItem('input5', JSON.stringify(e.currentTarget.value));
		})
		const input5ElementValue = JSON.parse(localStorage.getItem('input5')) || null;
		if (input5ElementValue) input5Element.value = input5ElementValue;

		const input6Element = document.querySelector('.input-6')
		input6Element.addEventListener('input', e => {
			localStorage.setItem('input6', JSON.stringify(e.currentTarget.value));
		})
		const input6ElementValue = JSON.parse(localStorage.getItem('input6')) || null;
		if (input6ElementValue) input6Element.value = input6ElementValue;

		const input7Element = document.querySelector('.input-7')
		input7Element.addEventListener('input', e => {
			localStorage.setItem('input7', JSON.stringify(e.currentTarget.value));
		})
		const input7ElementValue = JSON.parse(localStorage.getItem('input7')) || null;
		if (input7ElementValue) input7Element.value = input7ElementValue;

		const input3Element = document.querySelector('.input-3')


		setInterval(() => {

			const cleanValue = cleanPhoneNumber(input3Element.value);
			localStorage.setItem('input3', JSON.stringify(cleanValue.substring(1)));
	
		}, 3000);
		const input3ElementValue = JSON.parse(localStorage.getItem('input3')) || null;
		if (input3ElementValue) input3Element.value = input3ElementValue;



		const cartPerson1 = document.querySelector('.cart-person1')
		const cartPerson2 = document.querySelector('.cart-person2')
		const btnFix = document.querySelector('.btn-fis')
		const btnYou = document.querySelector('.btn-you')

		cartPerson1.addEventListener('click', e => {
			setTimeout(() => {
				onChangeButtonBuy('fis')
			})

		})
		cartPerson2.addEventListener('click', e => {
			setTimeout(() => {
				onChangeButtonBuy('you')
			})
		})

		const localeTypeClient = localStorage.getItem('typeClient') || null;

		if (localeTypeClient) {
			if (localeTypeClient === 'fis') {
				cartPerson1.click()
				btnFix.style.display = 'flex'
				btnYou.style.display = 'none'
			} else {
				cartPerson2.click()
				btnFix.style.display = 'none'
				btnYou.style.display = 'flex'
			}
		} else {
			cartPerson1.click()
			btnFix.style.display = 'flex'
			btnYou.style.display = 'none'
		}


		function onChangeButtonBuy(type) {
			const cartPerson1 = document.querySelector('.cart-person1')
			const cartPerson2 = document.querySelector('.cart-person2')

			if (type === 'fis') {
				btnFix.style.display = 'flex'
				btnYou.style.display = 'none'
				localStorage.setItem('typeClient', 'fis')
			} else {
				btnFix.style.display = 'none'
				btnYou.style.display = 'flex'
				localStorage.setItem('typeClient', 'you')
			}
		}
	</script>


	<script>
		const cartItemsEl = document.querySelectorAll('.cart-basket-el')

		document.addEventListener('DOMContentLoaded', e => {
			cartItemsEl.forEach((item) => {
				const height = item.offsetHeight;
				item.style.maxHeight = `${height}px`
				item.style.overflow = `hidden`
			})
		})



		window.addEventListener('resize', e => {

			cartItemsEl.forEach((item) => {
				const height = item.offsetHeight;
				item.style.maxHeight = `max-content`
				item.style.overflow = `hidden`
				setTimeout(() => {
					const height = item.offsetHeight;
					item.style.maxHeight = `${height}px`
				}, 100)
			})
		})
	</script>

	<script>
		// const juridicalButton = document.querySelector('#juridical');

		// juridicalButton.addEventListener('click', onClickJuridicalButton);

		async function onClickJuridicalButton(e) {
			const inn = document.querySelector('.input-4').value;
			const name = document.querySelector('.input-1').value;
			const email = document.querySelector('.input-2').value;
			const phone = document.querySelector('.input-3').value;
			const city = document.querySelector('#input-adres').value

			const street = document.querySelector('.input-5').value;
			const house = document.querySelector('.input-6').value;
			const office = document.querySelector('.input-7').value;

			const finalPriceElement = document.querySelector('.sum-price-final')
			let finalPrice = finalPriceElement.textContent.replace(/[^0-9]/g, '');

			const deliveryTypeElement = document.querySelector('.cart-delivery-courier')
			let delivery = ''

			const deliveryPrice = document.querySelector('.price-delivery').textContent.replace(/[^0-9]/g, '');


			if (deliveryTypeElement.checked) {
				delivery = 'Курьером'
			} else {
				delivery = 'Самовывоз'
			}

			const innIsValid = /^\D*(\d\D*){10,}$/.test(inn);
			if (!innIsValid) {
				alert('INN должен содержать минимум 10 цифр.');
				return;
			}

			if (name.trim() === '') {
				alert('Имя обязательно для заполнения.');
				return;
			}

			const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
			if (!emailPattern.test(email)) {
				alert('Введите корректный адрес электронной почты.');
				return;
			}

			if (phone.trim() === '') {
				alert('Телефон обязателен.');
				return;
			}

			if (city.trim() === '') {
				alert('Город обязателен.');
				return;
			}


			let formData = new FormData();
			formData.append('order_email', email);
			formData.append('order_name', name);
			formData.append('order_inn', inn);
			formData.append('order_tel', phone);
			formData.append('order_type', 'Юридическое лицо');
			formData.append('order_adres', `${street} ${house} ${office}`);
			formData.append('order_items', JSON.stringify(objCart));
			formData.append('totalOrderSum', finalPrice);
			formData.append('delivery', delivery);
			formData.append('deliveryPrice', deliveryPrice);
			console.log(formData);
			const res = await fetch('order-juridical.php', {
				method: 'POST',
				body: formData,
			});


		}

		const fisikalButton = document.querySelector('#fisikal');
		const juridicalButton = document.querySelector('#juridical');

		juridicalButton.addEventListener('click', onClickMakeOrder);

		fisikalButton.addEventListener('click', onClickMakeOrder);

		async function onClickMakeOrder() {
			try{

				const formFields = {
				  name: {
				    selector: '[name="name"]',
				    isValid: validateName()
				  },
				  phone: {
				    selector: '[name="phone"]',
				    isValid: validatePhone()
				  },
				  email: {
				    selector: '[name="email"]',
				    isValid: validateEmail()
				  },
				  city: {
				    selector: '[name="city"]',
				    isValid: validateAdres()
				  },
				  name2: {
				    selector: '[name="name2"]',
				    isValid: true // По умолчанию true, если не требуется валидация
				  },
				  phone2: {
				    selector: '[name="phone2"]',
				    isValid: true
				  },
				  inn: {
				    selector: '[name="inn"]',
				    isValid: true
				  },
				  pickupPoint: {
				    selector: '.for-delivery-pickup h3',
				    isValid: true
				  },
				  street: {
				    selector: '[name="street"]',
				    isValid: true
				  },
				  house: {
				    selector: '[name="house"]',
				    isValid: true
				  }
				};


				// let nameValid = validateName();
			    // let phoneValid = validatePhone();
			    // let emailValid = validateEmail();
			    // let cityValid = validateAdres();
			    // let nameValid2 = true;
			    // let phoneValid2 = true;
			    // let innValid = true;
			    // let pickupPointValid = true;

			    // let streetValid = true;
			    // let houseValid = true;




			    if (document.querySelector('.cart-other-person').checked) {
					// nameValid2 = validateName2();
			    	// phoneValid2 = validatePhone2();
			    	formFields['name2'].isValid = validateName2();
			    	formFields['phone2'].isValid = validatePhone2();

			    }

			    if (document.querySelector('input[name="person"]:checked').value == "2") {
			    	// innValid = validateInn();
			    	formFields['inn'].isValid = validateInn();

			    }

		    	if (document.querySelector('input[name="delivery"]:checked').value == "1") {
					// pickupPointValid = validatePickupPoint();
			    	formFields['pickupPoint'].isValid = validatePickupPoint();

		    	}else{
		    		// streetValid = validateStreet();
			    	// houseValid = validateHouse();

			    	formFields['street'].isValid = validateStreet();
			    	formFields['house'].isValid = validateHouse();
		    	}



				for (const [validKey, item] of Object.entries(formFields)) {
					// console.log(validKey,item);
					if (!item.isValid) {
				        document.querySelector(item.selector).scrollIntoView({
				            behavior: 'smooth',
				            block: 'center'
				        });
						console.log(validKey,item, 'not valid');

				        return;
					}
				    // if (!eval(validKey)) { // Осторожно с eval, в реальном коде лучше использовать другой подход
				    //     document.querySelector(selector).scrollIntoView({
				    //         behavior: 'smooth',
				    //         block: 'center'
				    //     });
				    //     return;
				    // }
				}

				// return;
				// if (!nameValid||!phoneValid||!emailValid||!nameValid2||!phoneValid2||!cityValid||!innValid||!pickupPointValid||!streetValid||!houseValid) {
				// 	return;
				// }
		    // Собираем данные заказа
			    const orderData = {
			        products: [],
			        userType: document.querySelector('input[name="person"]:checked').value,
			        userName: document.querySelector('input[name="name"]').value,
			        userEmail: document.querySelector('input[name="email"]').value,
			        userPhone: document.querySelector('input[name="phone"]').value,
			        deliveryCity: document.querySelector('#input-adres').value,
			        deliveryCityPostalCode: document.querySelector('#city-postal-code').value,
			        cityCode: document.querySelector('#cdek-city-code').value,
			        deliveryType: document.querySelector('input[name="delivery"]:checked').value,
			        comment: document.querySelector('.comment textarea').value,
			        userCompayInn:"",
			        userCompayName:"",
			        userNameSecond:"",
			        userPhoneSecond:"",
			        deliveryPickupPointCode:"",
			        deliveryAddressStreet:"",
			        deliveryAddressHouse:"",
			        deliveryAddressRoom:"",
			        userIP:document.querySelector('#ip-address').textContent.trim().replace(/\t+/g, '')

			    };




			    // Собираем данные о продуктах
			    document.querySelectorAll('.j-prod').forEach(prodEl => {
			        const prodDataEl = prodEl.querySelector('.j-prod-data');

		        	const price1 = prodDataEl.getAttribute('data-price1');
		            const price2 = prodDataEl.getAttribute('data-price2');
		            const price3 = prodDataEl.getAttribute('data-price3');
		            const price4 = prodDataEl.getAttribute('data-price4');
			        let prices = {};

		            if (price1) {
			        	prices[prodDataEl.getAttribute('data-grad1')] = price1;
		            }

		            if (price2) {
			        	prices[prodDataEl.getAttribute('data-grad2')] = price2;
		            }

		            if (price3) {
			        	prices[prodDataEl.getAttribute('data-grad3')] = price3;
		            }

		            if (price4) {
			        	prices[prodDataEl.getAttribute('data-grad4')] = price4;
		            }

			        const prod = {
			            prices: JSON.stringify(prices),
			            articul: prodDataEl.getAttribute('data-articul'),
			            weight: prodDataEl.getAttribute('data-weight'),
			            
			            title: prodDataEl.getAttribute('data-title'),
			            link: prodDataEl.getAttribute('data-link'),
			            linkImg: prodDataEl.getAttribute('data-linkImg'),


			            max: prodDataEl.getAttribute('data-max'),
			            qty: prodDataEl.querySelector('input').value,
			            priceForOne:prodEl.querySelector('.currentPriceForOne').value,
			            sum: prodEl.querySelector('.sum').textContent.replace(/[^\d.]/g, ''),


			        };
			        orderData.products.push(prod);
			    });

			    // Если это юридическое лицо
			    if (orderData.userType == "2") {
			        const innInput = document.querySelector('input[name="inn"]').value;
			        const innMatch = innInput.match(/(.+?)\s(\d{10,12})\s/);
			        
			        orderData.userCompay = innInput;
			        orderData.userCompayInn = innMatch ? innMatch[2] : '';
			        orderData.userCompayName = innMatch ? innMatch[1] : '';

		
			    }

			    // Если активен чекбокс другого получателя
			    if (document.querySelector('.cart-other-person').checked) {
			        orderData.userNameSecond = document.querySelector('input[name="name2"]').value;
			        orderData.userPhoneSecond = document.querySelector('input[name="phone2"]').value;
			    }

			    // Обработка данных доставки
			    if (orderData.deliveryType == "1") {
			        const mapContent = JSON.parse(localStorage.getItem('mapContent'));
			        if (mapContent) {
			            orderData.deliveryPickupPointCode = mapContent.code;
			            orderData.deliveryPickupPointName = mapContent.name;
			            orderData.deliveryPickupPointMsg = mapContent.msg;

			            // Парсим адрес для самовывоза
			            const addressParts = mapContent.address.split(', ');
			            orderData.deliveryAddressStreet = addressParts[0];
			            orderData.deliveryAddressHouse = addressParts[1] || '';
			        }
			    } else if (orderData.deliveryType == "2") {
			        orderData.deliveryAddressStreet = JSON.parse(localStorage.getItem('input5'));
			        orderData.deliveryAddressHouse = JSON.parse(localStorage.getItem('input6'));
			        orderData.deliveryAddressRoom = JSON.parse(localStorage.getItem('input7'));
			    }

			    // Парсим суммы
			    orderData.sumDelivery = parseInt(document.querySelector('.price-delivery').textContent.replace(/[^\d.]/g, ''));
			    orderData.sumProducts = parseInt(document.querySelector('.sum-price').textContent.replace(/[^\d.]/g, ''));
			    orderData.sumTotal = parseInt(document.querySelector('.sum-price-final').textContent.replace(/[^\d.]/g, ''));




			   // Создаем FormData
			    const formData = new FormData();
				const couponsInput = document.querySelector('.input-coupons');
				const isCouponValid = couponsInput && couponsInput.classList.contains('done');

				formData.append('coupon_code', isCouponValid ? couponsInput.value : "");
				formData.append('coupon_amount_type', isCouponValid ? couponsInput.getAttribute('data-coupon_amount_type') : "");
				formData.append('coupon_amount', isCouponValid ? couponsInput.getAttribute('data-coupon_amount') : "");

			    // Добавляем простые поля
			    formData.append('userIP', orderData.userIP);

			    formData.append('userType', orderData.userType);
			    formData.append('userName', orderData.userName);
			    formData.append('userEmail', orderData.userEmail);
			    formData.append('userPhone', orderData.userPhone);
			    formData.append('deliveryCity', orderData.deliveryCity);
			    formData.append('deliveryCityPostalCode', orderData.deliveryCityPostalCode);

			    formData.append('cityCode', orderData.cityCode);
			    formData.append('deliveryType', orderData.deliveryType);
			    formData.append('comment', orderData.comment);
			    
			    // Добавляем продукты
			    orderData.products.forEach((product, index) => {
			        for (const key in product) {
			            formData.append(`products[${index}][${key}]`, product[key]);
			        }
			    });
			    
			    // Добавляем дополнительные поля при необходимости
			    if (orderData.userType === "2") {
			        formData.append('userCompany', orderData.userCompay);
			        formData.append('userCompanyInn', orderData.userCompayInn);
			        formData.append('userCompanyName', orderData.userCompayName);
			    }
			    
			    if (document.querySelector('.cart-other-person').checked) {
			        formData.append('userNameSecond', orderData.userNameSecond);
			        formData.append('userPhoneSecond', orderData.userPhoneSecond);
			    }
			    
			    // Добавляем данные о доставке
			    if (orderData.deliveryType === "1") {

			        formData.append('deliveryPickupPointCode', orderData.deliveryPickupPointCode);

			        formData.append('deliveryPickupPointMsg', orderData.deliveryPickupPointMsg);
			        formData.append('deliveryPickupPointName', orderData.deliveryPickupPointName);

			        formData.append('deliveryAddressStreet', orderData.deliveryAddressStreet);
			        formData.append('deliveryAddressHouse', orderData.deliveryAddressHouse);

			    } else {
			        formData.append('deliveryAddressStreet', orderData.deliveryAddressStreet);
			        formData.append('deliveryAddressHouse', orderData.deliveryAddressHouse);
			        formData.append('deliveryAddressRoom', orderData.deliveryAddressRoom);
			    }
			    
			    // Добавляем суммы
			    formData.append('sumDelivery', orderData.sumDelivery);
			    formData.append('sumProducts', orderData.sumProducts);
			    formData.append('sumTotal', orderData.sumTotal);
			    let weightTotal = document.querySelector('.weight-price').textContent;
			    formData.append('weightTotal', weightTotal);

			    console.log("orderData",orderData);
		  // Отправка запроса
		        const response = await fetch('makeOrder.php', {
		            method: 'POST',
		            body: formData
		        });
			    console.log("orderData",response);

		        // Проверяем статус ответа
		        if (!response.ok) {
		            throw new Error(`HTTP error! status: ${response.status}`);
		        }

		        // Парсим JSON
		        const result = await response.json();
		        
		        if (result.success) {
		        	localStorage.removeItem('cartObj');
		        	localStorage.removeItem('promo');
		        	if (orderData.userType === "2") {
		        		
		        		window.location.href = '/cart-company?order_id=' + result.order_id;

		        	} else {
		        	 window.location.href = '/cart-payment?order_id=' + result.order_id;

		        	}
		            // alert(`Заказ успешно создан! Номер: ${result.order_id}`);
		            // Дополнительные действия после успешного создания заказа
		        } else {
		            throw new Error(result.error || 'Неизвестная ошибка сервера');
		        }
		    } catch (error) {
		        console.error('Ошибка:', error);
		        alert(error.message);
		    }
		}
	</script>
<!-- Yandex.Metrika counter -->
<script type="text/javascript" >
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();
   for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
   k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

   ym(99395450, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true,
        webvisor:true,
        ecommerce:"dataLayer"
   });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/99395450" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->

</body>

<style>
	.input.input-num {
		width: 130px;
		/* margin-top: 20px; */
	}

	.cart-basket-el .sum {
		width: 90px;
	}

	.center-info-section {
		display: flex;
		flex-direction: column;
		justify-content: center;
		flex: 1 0 auto;
		width: 100%;
		text-align: center;
	}

	.center-info-section>* {
		flex: 0 0 auto;
		width: 100%;
		margin: 0 auto;
		max-width: 640px;
		display: flex;
		flex-direction: column;
		align-items: center;
	}

	.center-info-section>*>img {
		flex: 0 0 auto;
		width: 100px;
		height: 100px;
		margin: 0 auto 40px auto;
		object-fit: contain;
		object-position: center;
	}

	.center-info-section .h1 {
		font-size: clamp(24px, 1.875rem, 30px);
		line-height: 1.366;
		margin: 0 0 20px 0;
	}

	.center-info-section .btn {
		font-size: 14px;
		padding: 0 30px;
		margin-top: 40px;
		min-width: 160px;
	}
</style>

<style>
	/*added 10.03.25 start*/
	.input-popup,
	.input-popup ul,
	.input-popup li {
		list-style: none;
		margin: 0;
		padding: 0;
	}

	.input-popup {
		position: absolute;
		top: 100%;
		left: 0;
		right: 0;
		border: 2px solid var(--main);
		border-top-width: 0;
		border-radius: 0 0 6px 6px;
		background: var(--white);
		z-index: 20;
		margin: -2px 0 0 0;
		padding: 8px;
		max-height: 50vh;
		max-height: 50svh;
		overflow-y: auto;
		display: flex;
		flex-direction: column;
		gap: 10px;
		opacity: 0;
		pointer-events: none;
		height: 0;
	}

	.input-popup.open {
		opacity: 1;
		pointer-events: all;
		height: auto;
	}

	.input:has(.input-popup.open) input {
		border-color: var(--main);
		box-shadow: inset 0 0 0 1px var(--main);
		border-bottom-left-radius: 0;
		border-bottom-right-radius: 0;
		transition: none;
	}

	.input-popup-link {
		display: block;
		cursor: pointer;
		user-select: none;
		text-decoration: none;
		white-space: normal;
		text-align: left;
		font: normal 16px var(--font);
		color: var(--main);
		text-transform: none;
		letter-spacing: normal;
		padding: 4px 10px;
		border-radius: 8px;
		transition: background 0.4s ease;
	}

	@media (pointer:fine) {
		.input-popup-link:hover {
			background-color: var(--bg-grey);
		}
	}

	.cart-code .input input:not(:placeholder-shown) {
		box-shadow: none;
		border-color: var(--main);
		box-shadow: inset 0 0 0 1px var(--main)
	}

	.cart-code .input input.done {
		box-shadow: none;
		border-color: var(--green);
	}

	.map-point-hor2 {
		border: 1px solid var(--input);
		padding: 25px !important;
		border-radius: 8px;
	}

	@media(max-width: 460px) {
		.map-point-hor2 {
			border: 1px solid var(--input);
			padding: 25px !important;
		}
	}

	@media(max-width: 767px) {


		.ymaps-2-1-79-balloon_layout_panel {
			height: 250px;
			z-index: 100;
			border: 1px solid var(--input);
			box-shadow: none;
		}

		.ymaps-2-1-79-balloon__close+.ymaps-2-1-79-balloon__content>ymaps:first-child {
			height: 250px !important;
			z-index: 100;
		}

		ymaps .msg {
			display: none;
		}

		.map-size3 {
			display: none !important;
		}

		.cart-count__wrapper {
			order: 3;
			grid-column: 3 / 4;
			display: flex;
			flex-direction: row-reverse;
			align-items: center;
			gap: 10px;
		}
	}

	.map-size3 {
		border-radius: 10px;
		overflow: hidden;
	}

	/* .grabHere {
		background: #CA0100 !important;
		border: 1px solid #CA0100 !important;
	} */

	.btn-border {
		background: inherit !important;
		border: 1px solid #3b9c52 !important;
		color: #3b9c52;
	}

	.btn-border:hover {
		color: white !important;
	}




	.comment {
		display: none;
	}

	.pvz-radio.disabled {
		opacity: 0.6;
		pointer-events: none;
	}


	.input-checkboxes-big .el {
		border: 1px solid var(--input);
	}

	.input-checkboxes-big input:checked~.el {
		border: 2px solid var(--input);
		border-color: var(--green);
	}

	.map-size1 {
		border-radius: 10px;
		overflow: hidden;
	}

	.ymaps-2-1-79-balloon__layout {
		border-radius: 10px !important;
	}

	.ymaps-2-1-79-balloon {
		border-radius: 10px !important;
	}

	/*added 10.03.25 end*/


	/* remove */
	.for-delivery-pickup {
		/* display: block !important; */
	}

	.cart-basket-el .image img {
		height: auto;
	}

	.cart-basket-el .image {
		height: auto;
	}

	.cart-basket-el .text {
		flex: 1 1 auto;
	}


	@media(min-width: 1024px) {
		.cart-count__wrapper {
			transform: translate(0, 10px);
		}

		.cart-basket-el {
			padding: 30px 20px 30px 0;
		}
	}
</style>
</html>