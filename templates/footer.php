		<footer class="footer">

<?php
 /*

				<form class="foot-subscr">
						<div class="container">
								<div class="text">
										<div class="h2">Подпишитесь на наши новости</div>
										Получайте специальные предложения и другую полезную информацию </div>
								<!-- end .text-->
								<div class="inputs">
										<div class="input">
												<input type="email" placeholder="Ваш Email адрес">
										</div>
										<!-- end .input-->
										<button class="btn btn-border-white" type="submit"><span class="btn-pic">
										<svg width="24" height="24">
												<use xlink:href="img/sprite-old.svg#24-arrow"></use>
										</svg>
										</span><span>Подписаться</span></button>
								</div>
								<!-- end .inputs--> 
						</div>
						<!-- end .container-->
				</form> 
				<!-- end .foot-subscr-->

*/
?>

				<div class="foot-menu">
						<div class="container">
								<div class="grid">
										<div class="col">
												<div class="h2">Продукция</div>
												<ul>
																<li><a href="/catalog/">Крафт лента армированная</a></li>
																<li><a href="/catalog/#manual">Ручные диспенсеры</a></li>
																<li><a href="/catalog/#electric">Электрические диспенсеры</a></li>
														</ul>
										</div>
										<!-- end .col-->
										<div class="col">
												<div class="h2">Услуги</div>
												<ul>
														<li><a href="/brendirujte-vashu-upakovku/">Нанесение логотипа</a></li>
												</ul>
										</div>
										<!-- end .col-->
										<div class="col">
												<div class="h2">Компания</div>
												<ul>
														<li><a href="/cases">Наши кейсы</a></li>
														<li><a href="/about/">О компании</a></li>
														<li><a href="/contacts/">Контакты</a></li>
												</ul>
										</div>
										<!-- end .col-->
										<div class="col">
												<div class="h2">Контакты</div>
												<ul>
														<li><a href="tel:+78003331182">8 800 333-11-82</a></li>
														<li><a href="mailto:info@vanpak.ru">info@vanpak.ru</a></li>
												</ul>
										</div>
										<!-- end .col--> 
								</div>
								<!-- end .grid--> 
						</div>
						<!-- end .container--> 
				</div>
				<!-- end .foot-menu-->
				<div class="foot-bottom">
						<div class="container">
								<div class="l">
										<div class="logo"><a href="/"><img src="/img/logo-dark-old.svg" alt="Ванпак"/></a></div>
										<!-- end .logo--> 
										© 2006&mdash;<?php echo date ( 'Y' ) ; ?>, Ванпак</div>
								<!-- end .l-->
								<div class="r">Вся информация представленная на данном сайте, не является рекламой и публичной офертой и носит исключительно ознакомительный характер. Сайт защищен reCAPTCHA от Google политика конфиденциальности и условия использования.
		
					 
										<ul class="foot-links">
												<li><a href="#">Политика конфиденциальности</a></li>
										</ul>
										<!-- end .foot-links--> 
								</div>
								<!-- end .r--> 
						</div>
						<!-- end .container--> 
				</div>
				<!-- end .foot-bottom--> 
		</footer>
		<!-- end .footer-->
		<div class="page-fader"></div>
</div>
<!-- end .mainwrap-->
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
</style>
<script type="text/javascript" src="/js/jquery-3.6.0.min.js"></script>
<link href="/css/swiper.min.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="/js/swiper.min.js"></script>
<link href="/css/magnific-popup.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="/js/jquery.magnific-popup.min.js"></script> 
<script type="text/javascript" src="/js/main.js"></script>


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










<script>
$(document).ready(function () {
    $("form").submit(function () {
        // Получение ID формы
        var formID = $(this).attr('id');
        // Добавление решётки к имени ID
        var formNm = $('#' + formID);
        $.ajax({
            type: "POST",
            url: '/send.php',
            data: formNm.serialize(),
            beforeSend: function () {
                // Вывод текста в процессе отправки
                $(formNm).html('<p style="text-align:center">Отправка...</p>');
            },
            success: function (data) {
                // Вывод текста результата отправки
                $(formNm).html('<p style="text-align:center">'+data+'</p>');
            },
            error: function (jqXHR, text, error) {
                // Вывод текста ошибки отправки
                $(formNm).html(error);
            }
        });
        return false;
    });
});
</script>
</body>
</html>