<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");

if (!isset($_GET['order_id'])) {
	echo "Не указан номер заказа";
	exit();
}

$order = $db->getRow("SELECT * FROM orders WHERE id=?i",$_GET['order_id']);

$orderProds = $db->getAll("SELECT * FROM order_prods WHERE order_id=?i",$_GET['order_id']);

$orderJson = json_encode($order);

$orderProdsJson = json_encode($orderProds);

if (!isset($order['id']) || count($orderProds) == 0) {
	echo "Заказ не найден";
	exit();
}


?>

<!DOCTYPE HTML>
<html>
<head>

	<script src="https://securepay.tinkoff.ru/html/payForm/js/tinkoff_v2.js"/></script>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0"/>
<title>Ванпак</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap');
</style>
<link href="/css/style.css" rel="stylesheet" type="text/css">
<link href="/css/center-info.css" rel="stylesheet" type="text/css">
</head>
<body>
	<div id="orderProdsData" style="display:none;">
		<?php echo htmlspecialchars($orderProdsJson);
		?>
	</div>
		<div id="orderData" style="display:none;">
		<?php echo htmlspecialchars($orderJson);
		?>
	</div>
<div class="mainwrap">
		<div class="top-content">
				<header class="header simple"> <a class="head-logo" href="/"><img src="/img/logo.svg" alt="Ванпак"/></a> <a class="head-toggle-menu" title="Открыть меню" href="#menu"><span></span></a>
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
																		<li class="back">
																				<span><svg class="arrow" width="20" height="20">
																						<use xlink:href="/img/sprite.svg#arrow-right"></use>
																				</svg>
																				Скотч бумажный</span></li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/3.png" alt=""/><img src="/img/temp/4.png" alt=""/></div>
																				Ручные диспенсеры </a> </li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/3.png" alt=""/><img src="/img/temp/4.png" alt=""/></div>
																				Ручные диспенсеры </a> </li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/3.png" alt=""/><img src="/img/temp/4.png" alt=""/></div>
																				Ручные диспенсеры </a> </li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/3.png" alt=""/><img src="/img/temp/4.png" alt=""/></div>
																				Ручные диспенсеры </a> </li>
																		<li class="other">
																				<div>Другое</div>
																				<ul>
																						<li><a>Скотч бумажный</a></li>
																						<li><a>Скотч бумажный</a></li>
																				</ul>
																				<a class="btn btn-stroke-green"><span>Смотреть все</span></a> </li>
																</ul>
														</li>
														<li><a href="catalog.html">Диспенсеры
																<svg class="arrow" width="20" height="20">
																		<use xlink:href="/img/sprite.svg#arrow-right"></use>
																</svg>
																</a>
																<ul class="sub-sub">
																		<li class="back">
																				<span><svg class="arrow" width="20" height="20">
																						<use xlink:href="/img/sprite.svg#arrow-right"></use>
																				</svg>
																				Диспенсеры</span></li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/1.jpg" alt=""/><img src="/img/temp/2.jpg" alt=""/></div>
																				Ручные диспенсеры </a> </li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/2.jpg" alt=""/><img src="/img/temp/0.jpg" alt=""/></div>
																				Электрические диспенсеры </a> </li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/0.jpg" alt=""/><img src="/img/temp/1.jpg" alt=""/></div>
																				Ручные диспенсеры </a> </li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/1.jpg" alt=""/><img src="/img/temp/2.jpg" alt=""/></div>
																				Электрические диспенсеры </a> </li>
																		<li class="other">
																				<div>Другое</div>
																				<ul>
																						<li><a>Диспенсеры</a></li>
																						<li><a>Диспенсеры</a></li>
																						<li><a>Диспенсеры</a></li>
																						<li><a>Диспенсеры</a></li>
																						<li><a>Диспенсеры</a></li>
																				</ul>
																				<a class="btn btn-stroke-green"><span>Смотреть все</span></a> </li>
																</ul>
														</li>
														<li><a href="catalog.html">Упаковочная бумага
																<svg class="arrow" width="20" height="20">
																		<use xlink:href="/img/sprite.svg#arrow-right"></use>
																</svg>
																</a>
																<ul class="sub-sub">
																		<li class="back">
																				<span><svg class="arrow" width="20" height="20">
																						<use xlink:href="/img/sprite.svg#arrow-right"></use>
																				</svg>
																				Упаковочная бумага</span></li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/4.png" alt=""/><img src="/img/temp/3.png" alt=""/></div>
																				Упаковочная бумага </a> </li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/5.png" alt=""/><img src="/img/temp/3.png" alt=""/></div>
																				Упаковочная бумага </a> </li>
																</ul>
														</li>
														<li><a href="catalog.html">Крафт бумага
																<svg class="arrow" width="20" height="20">
																		<use xlink:href="/img/sprite.svg#arrow-right"></use>
																</svg>
																</a>
																<ul class="sub-sub">
																		<li class="back">
																				<span><svg class="arrow" width="20" height="20">
																						<use xlink:href="/img/sprite.svg#arrow-right"></use>
																				</svg>
																				Крафт бумага</li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/5.png" alt=""/><img src="/img/temp/4.png" alt=""/></div>
																				Крафт бумага </a> </li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/5.png" alt=""/><img src="/img/temp/4.png" alt=""/></div>
																				Крафт бумага </a> </li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/5.png" alt=""/><img src="/img/temp/4.png" alt=""/></div>
																				Крафт бумага </a> </li>
																</ul>
														</li>
														<li><a href="catalog.html">Сотовая бумага
																<svg class="arrow" width="20" height="20">
																		<use xlink:href="/img/sprite.svg#arrow-right"></use>
																</svg>
																</a>
																<ul class="sub-sub">
																		<li class="back">
																				<span><svg class="arrow" width="20" height="20">
																						<use xlink:href="/img/sprite.svg#arrow-right"></use>
																				</svg>
																				Сотовая бумага</span></li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/5.png" alt=""/><img src="/img/temp/3.png" alt=""/></div>
																				Ручные диспенсеры </a> </li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/4.png" alt=""/><img src="/img/temp/3.png" alt=""/></div>
																				Электрические диспенсеры </a> </li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/5.png" alt=""/><img src="/img/temp/3.png" alt=""/></div>
																				Ручные диспенсеры </a> </li>
																		<li> <a class="head-production-sublink-big">
																				<div class="image"><img src="/img/temp/4.png" alt=""/><img src="/img/temp/3.png" alt=""/></div>
																				Электрические диспенсеры </a> </li>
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
																				<a class="btn btn-stroke-green"><span>Смотреть все</span></a> </li>
																</ul>
														</li>
												</ul>
										</li>
										<li class="head-status"><a class="js_modal" href="#modal-status">
												<svg class="icon" width="20" height="20">
														<use xlink:href="/img/sprite.svg#circle-question"></use>
												</svg>
												Статус заказа</a></li>
										<li><a class="head-menu-link" href="cases.html">Кейсы</a></li>
										<li><a class="head-menu-link" href="about.html">О бренде</a></li>
										<li><a class="head-menu-link" href="blog.html">Блог</a></li>
										<li><a class="head-menu-link" href="contacts.html">Контакты</a></li>
								</ul>
						</nav>
						<!-- end .head-menu-->
						<div class="head-menu-fader"></div>
						<a class="head-cart-link" title="Моя корзина" href="#cart">
						<svg class="icon" width="30" height="30">
								<use xlink:href="/img/sprite.svg#cart"></use>
						</svg>
						<span class="num">0</span></a> 
						<!-- end .head-cart-link-->
						<dialog class="head-cart-popup" inert id="cart">
								<div class="inner">
										<button class="link-close" title="Закрыть"></button>
										dsdsds </div>
								<div class="head-cart-fader"></div>
						</dialog>
						<!-- end .head-cart-popup--> 
				</header>
				<!-- end .header--> 
		</div>
		<!-- end .top-content-->
		<div class="main-content">
				<div class="content-section center-info-section">
					<div> <img src="/img/icons/order.svg" alt=""/>
						<h1 class="h1">Заказ оформлен</h1>
						<div>Сейчас вы будете отправлены на страницу платежного сервиса. Если этого не произошло, пожалуйста, нажмите кнопку оплатить.</div>
						<form name="payform-tinkoff" id="payform-tinkoff" onSubmit="goToPaymentPage(); return false;">
			                  <input class="payform-tinkoff-row" type="hidden" name="terminalkey" value="1745506215218" />
		
			                  <input class="payform-tinkoff-row" type="hidden" name="receipt" />
			                  <input class="payform-tinkoff-row" type="hidden" name="frame" value="false" />
			                  <input class="payform-tinkoff-row" type="hidden" name="language" value="ru" />
			                  <input class="payform-tinkoff-row" type="hidden" placeholder="Сумма заказа" name="amount" required />
			                  <input class="payform-tinkoff-row" type="hidden" placeholder="Номер заказа" name="order" />
			                  <input class="payform-tinkoff-row" type="hidden" placeholder="Описание заказа" name="description" />
			                  <input class="payform-tinkoff-row" type="hidden" placeholder="ФИО плательщика" name="name" />
			                  <input class="payform-tinkoff-row" type="hidden" placeholder="E-mail" name="email" />
			                  <input class="payform-tinkoff-row" type="hidden" placeholder="Контактный телефон" name="phone" />
 								
						</form>

								<a id="j-tinkoff-submit" class="btn btn-green" onClick="goToPaymentPage(); return false;" ><span>Оплатить</span> </a> 

					</div>
				</div>
				<!-- end .content-section--> 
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
						<a class="foot-logo"><img src="/img/logo-dark.svg" alt="Ванпак"/></a>
						<ul class="foot-soc" aria-label="Мы в соцсетях">
								<li><a><img src="/img/foot-soc/instagram.svg" alt="Instagram"/></a></li>
								<li><a><img src="/img/foot-soc/facebook.svg" alt="Facebook"/></a></li>
						</ul>
						<!-- end .foot-soc-->
						<div class="foot-text"> © Vanpak.ru. Все права защищены. <a>Политика конфиденциальности</a>.</div>
						<div class="foot-payments">
								<picture>
										<source srcset="/img/foot-payments-desktop.svg" media="(min-width: 640px) ">
										<img src="/img/foot-payments-mobile.svg" alt="Visa, Mastercard, МИР, СБП"> </picture>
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
						<img src="/img/icons/happy.svg" alt=""/>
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
</div>
<!-- end .mainwrap--> 
<script src="/js/jquery-3.7.1.min.js"></script> 
<script src="/js/jquery.inputmask.min.js"></script>
<script src="/js/main.js"></script>

<script>
      let products = [];


  const goToPaymentPage = () => {
    // e.preventDefault();
    const TPF = document.getElementById('payform-tinkoff');
    if (TPF !== null) {
      const { email, phone, receipt } = TPF;
      if (receipt) {
        if (!email.value && !phone.value)
          return alert('Поле E-mail или Phone не должно быть пустым');

        let tinkoffOrder = {
          EmailCompany: 'info@eicom.ru',
          Taxation: 'osn',
          Items: products,
        };

        TPF.receipt.value = JSON.stringify(tinkoffOrder);
      }
      window.pay(TPF);
    }
  };


	
	document.addEventListener('DOMContentLoaded', function() {

		const orderProdsDataDiv = document.getElementById('orderProdsData');
		const orderProdsJson = orderProdsData.innerHTML;



		const orderDataDiv = document.getElementById('orderData');
		const orderJson = orderData.innerHTML;

		const orderProds = JSON.parse(orderProdsJson);
		const order = JSON.parse(orderJson);



		const discountAmount = order.sumProducts - (order.sumTotal - order.sumDelivery);
		const discountPercentage = (discountAmount / order.sumProducts) * 100;
		console.log("discountPercentage",discountPercentage);

    // Получаем форму по ID
    const payForm = document.getElementById('payform-tinkoff');
    
    // Проверяем, существует ли форма на странице
    if (payForm && order && orderProds) {

		orderProds.map(product => {
			let item = {};

			item.Name = product.title;
			item.Quantity = `${product.qty}.00`;
			item.Price = product.price * 100;
			item.Amount = product.sum * 100;
			if (discountPercentage > 0) {
				item.Price = (product.price * (1 - discountPercentage / 100)) * 100;
				item.Amount = (product.sum * (1 - discountPercentage / 100)) * 100;


			}
			item.PaymentMethod = 'full_prepayment';
			item.PaymentObject = 'commodity';
			item.Tax = 'vat20';
			products.push(item);
		});
		if (order.sumDelivery > 0) {
			products.push({
				Name: 'Организация услуг по доставке',
				Price: `${order.sumDelivery}00`,
				Amount: `${order.sumDelivery}00`,
				Quantity: '1.00',
				PaymentMethod: 'full_prepayment',
				PaymentObject: 'commodity',
				Tax: 'vat20',
			});
		}

        console.log("products",products);
        // Заполняем поля формы данными из localStorage
        if (payForm.elements.amount) {
            payForm.elements.amount.value = order.sumTotal.toString() || '';
        }
        
        if (payForm.elements.order) {
            payForm.elements.order.value = `VP${order.id}` || '';
        }
        

        
        if (payForm.elements.name) {
            payForm.elements.name.value = order.name || '';
        }
        
        if (payForm.elements.email) {
            payForm.elements.email.value = order.email || '';
        }
        
        if (payForm.elements.phone) {
	        let phone = order.phone;
	        
	        // Очищаем номер от всех символов, кроме цифр
	        phone = phone.replace(/\D/g, '');
	        
	        // Форматируем номер по требованиям Tinkoff
	        if (phone.length === 10) {
	            // Если 10 цифр - добавляем 7 в начало
	            phone = '7' + phone;
	        } else if (phone.length === 11 && phone[0] === '8') {
	            // Если 11 цифр и начинается с 8 - заменяем на 7
	            phone = '7' + phone.substring(1);
	        }
	        
	        // Проверяем, что номер соответствует требованиям (11 цифр, начинается с 7)
	        if (phone.length === 11 && phone[0] === '7') {
	            payForm.elements.phone.value = phone;
	        } else {
	            console.warn('Номер телефона не соответствует формату Tinkoff:', phone);
	            payForm.elements.phone.value = ''; // Очищаем поле, если номер невалидный
	        }
		        
        }

     setTimeout(() => {
        document.getElementById('j-tinkoff-submit').click();
      }, 2000);
        

    } else {
        console.warn('Форма с ID "payform-tinkoff" не найдена на странице');
    }
});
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
</html>
