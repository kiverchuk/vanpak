<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");


if (!empty($_GET['staff'])) {
   if (substr($_GET['staff'], -1) == "/") $_GET['staff'] = substr($_GET['staff'], 0, -1);

   if (!$staff = $db->getRow("SELECT * FROM prints WHERE staff_slug = ?s", $_GET['staff'])) {
      header("location: /404/");
      die();
   }
   $title = $staff['staff_meta_title'];
   $meta_keywords = $staff['staff_meta_keywords'];
   $meta_desription = $staff['staff_meta_description'];

   $staff_all = $db->getAll("SELECT * FROM prints");

   $adjacent_staff = $db->getAll("SELECT prints.*, IF(staff_id >= ?i, staff_id - ?i, ?i - staff_id) AS diff FROM prints WHERE staff_id <> ?i ORDER BY diff LIMIT 4", $staff['staff_id'], $staff['staff_id'], $staff['staff_id'], $staff['staff_id']);
} else {
   $staff_table = $db->getAll("SELECT * FROM prints");
   $title = "Принты";
   $staff_block[1] = $staff_table[0];
   $staff = $staff_block[1];
   $meta_keywords = "Ванпак";
   $meta_desription = "Ванпак";
}



$hashtag = $db->getAll("SELECT * FROM hashtag ORDER BY hashtag_id DESC");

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
   <link href="../../css/filter-types.css" rel="stylesheet" type="text/css">
   <link href="../../css/faq-section.css" rel="stylesheet" type="text/css">
   <link href="../../css/prints.css" rel="stylesheet" type="text/css">
   <?php include('../../templates/new/favicon.php'); ?>
</head>

<body>
   <div class="mainwrap">
      <?php include "../../templates/new/header.php"; ?>
      <!-- end .top-content-->
      <div class="main-content">


         <!-- каталог -->

         <?php
         if (isset($staff_table)) {
            echo '<div class="content-section"> <nav class="breadcrumbs">
               <ul>
                  <li><a href="/">Главная</a></li>
                  <li><a href="/products/">Каталог</a></li>
               </ul>
            </nav>';
         }
         ?>
         <?php
         if (isset($staff_table)) {

            echo '  <h1 class="page-title">Принты</h1>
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
            </ul>';
         }
         ?>
         <?php
         if (isset($staff_table)) {

            echo '  <div class="prints-category">
               <ul class="prints-grid to-load">';

            if (isset($staff_table)) {
               $staff_table = $db->getAll("SELECT * FROM prints ORDER BY staff_sorted");

               foreach ($staff_table as $staff) {
                  echo ' <li data-series="' . $staff['staff_incline'] . '" class="el item-print"><a href="/products/prints/' . $staff['staff_slug'] . '" class="prints-card">
                     <div class="image"><img class="to-scale" loading="lazy" src="/img/print/' . $staff['staff_id'] . '-' . $staff['staff_preview'] . '" alt="" /></div>
                     <div class="name">' . $staff['staff_title'] . '</div>
                     <div class="btn btn-green"><span>Подробнее</span></div>
                  </a></li>';
               }
            }
         }
         ?>
         <?php
         if (isset($staff_table)) {
            echo '</ul>
               <div class="link-more">
                  <div class="btn btn-stroke-dark"><span>Показать еще</span></div>
               </div>
            </div>  </div>';
         }
         ?>


         <!-- каталог end -->

         <?php
         if (isset($staff_table)) {
            echo '';
         } else {
            echo '	<div class="content-section product-section">
				<div class="product-head">
					<nav class="breadcrumbs">
						<ul>
							<li><a href="/index2.php">Главная</a></li>
							<li><a href="/products/">Каталог</a></li>
							<li><a href="/products/prints/">Принты</a></li>
						</ul>
					</nav>
					<!-- end .breadcrumbs-->
					<h1 class="h1">' . $staff['staff_title'] . '</h1>
					<div class="art">Артикул: ' . $staff['staff_slug'] . '</div>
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
                     if ($size == $staff_item['staff_size'] && $staff['staff_series'] == $staff_item['staff_series'] && $staff['staff_incline'] == $staff_item['staff_incline']) {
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
                           <a href="/products/print/' . htmlspecialchars($link) . '">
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
								<a href="/products/print/' . htmlspecialchars($link) . '">
							<span class="btn btn-check"><span>' . htmlspecialchars(trim($size)) . '</span></span></a></label>
					</li>';
                  }
               }

               echo '</ul>
			</div>';
            }
         }


         ?>

         <?php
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
                           <a href="/products/print/' . htmlspecialchars($link) . '">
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
      <div class="avail ' . ($staff['staff_quantity'] > 0 ? 'green' : 'orange') . '">
      ' . ($staff['staff_quantity'] > 0 ? 'В наличии' : 'По запросу') . '
      </div>
      <div class="background">
      <div class="buy">
         <div class="input input-num" data-max="' . ($staff['staff_quantity'] == 0 ? 99999 : $staff['staff_quantity']) . '">
            <div class="minus">-</div>
            <input type="text" inputmode="numeric" value="1">
            <div class="plus">+</div>
         </div>
         <!-- end .input-num-->
         
         <a href="#modal-callback" href="/contacts/?quantity=' . urlencode($staff['staff_quantity']) . '&title=' . urlencode($staff['staff_title']) . '" class="btn btn-green btn-link js-modal ' . ($staff['staff_quantity'] > 0 ? 'cart-btn' : '') . '"><span>' . ($staff['staff_quantity'] > 0 ? 'В корзину' : 'Запросить') . '</span></a>
         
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
               echo '<div class="swiper-slide"><img loading="lazy" src="/img/print/' . $staff['staff_id'] . '-' . $staff['staff_preview'] . '" alt="" /></div>';
            }
            if (!empty($staff['staff_preview2'])) {
               echo '<div class="swiper-slide"><img loading="lazy" src="/img/print/' . $staff['staff_id'] . '-' . $staff['staff_preview2'] . '" alt="" /></div>';
            }
            if (!empty($staff['staff_preview3'])) {
               echo '<div class="swiper-slide"><img loading="lazy" src="/img/print/' . $staff['staff_id'] . '-' . $staff['staff_preview3'] . '" alt="" /></div>';
            }
            if (!empty($staff['staff_preview4'])) {
               echo '<div class="swiper-slide"><img loading="lazy" src="/img/print/' . $staff['staff_id'] . '-' . $staff['staff_preview4'] . '" alt="" /></div>';
            }
            if (!empty($staff['staff_preview5'])) {
               echo '<div class="swiper-slide"><img loading="lazy" src="/img/print/' . $staff['staff_id'] . '-' . $staff['staff_preview5'] . '" alt="" /></div>';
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
                  echo '<div class="swiper-slide"><img loading="lazy" src="/img/print/' . $staff['staff_id'] . '-' . $staff['staff_preview'] . '" alt="" /></div>';
               }
               if (!empty($staff['staff_preview2'])) {
                  echo '<div class="swiper-slide"><img loading="lazy" src="/img/print/' . $staff['staff_id'] . '-' . $staff['staff_preview2'] . '" alt="" /></div>';
               }
               if (!empty($staff['staff_preview3'])) {
                  echo '<div class="swiper-slide"><img loading="lazy" src="/img/print/' . $staff['staff_id'] . '-' . $staff['staff_preview3'] . '" alt="" /></div>';
               }
               if (!empty($staff['staff_preview4'])) {
                  echo '<div class="swiper-slide"><img loading="lazy" src="/img/print/' . $staff['staff_id'] . '-' . $staff['staff_preview4'] . '" alt="" /></div>';
               }
               if (!empty($staff['staff_preview5'])) {
                  echo '<div class="swiper-slide"><img loading="lazy" src="/img/print/' . $staff['staff_id'] . '-' . $staff['staff_preview5'] . '" alt="" /></div>';
               }
               if (!empty($staff['staff_preview7'])) {
                  echo '<div class="swiper-slide"><img loading="lazy" src="/img/print/' . $staff['staff_id'] . '-' . $staff['staff_preview7'] . '" alt="" /><span class="circle bg-play"></span></div>';
               }
               if (!empty($staff['staff_cat'])) {
                  echo '<div class="swiper-slide"><img loading="lazy" src="/img/print/' . $staff['staff_id'] . '-' . $staff['staff_preview6'] . '" alt="" /><span class="circle bg-360"></span></div>';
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

         ?>

         <!-- end .filter-types-->
         <!-- end .content-section-->
         <div class="content-section faq-section ">
            <?php
            if (isset($staff_table)) {
               echo '<div style="background: var(--bg-grey); border-radius: 24px; padding: 24px" class="bg">
						<h2 class="h2">Сотовая крафт-бумага: инновация в мире экологичной упаковки</h2>
				<p>В эпоху повышенного внимания к <strong>экологии</strong> и устойчивому развитию
						<strong>сотовая крафт-бумага</strong> выделяется как материал, сочетающий прочность,
						легкость и бережное отношение к природе. Этот инновационный продукт завоевывает
						популярность в <strong>упаковочной индустрии</strong>, предлагая альтернативу
						традиционным пластиковым и пенополистироловым решениям.
					</p>

					<dl class="faq-list">
						<h3 class="faq-title">Особенности и преимущества сотовой крафт-бумаги</h3>
						<dd class="faq-descr">
							<h4>Уникальная структура — залог прочности</h4>
					<p><strong>Сотовая крафт-бумага</strong> получила название благодаря ячеистому
						строению, напоминающему пчелиные соты. Многослойная основа с воздушными камерами
						обеспечивает высокую жесткость при минимальной плотности. Благодаря этому материал
						выдерживает значительные нагрузки, сохраняя целостность даже при транспортировке
						хрупких товаров.</p>

					<h4>Экологичность и переработка</h4>
					<p>Изготовленная из древесной целлюлозы, сотовая крафт-бумага относится к
						<strong>биоразлагаемым материалам</strong>. Она не содержит токсичных добавок,
						а ее производство требует меньше энергии по сравнению с пластиком. После
						использования упаковку можно полностью переработать, что снижает нагрузку на
						свалки и способствует <strong>круговой экономике</strong>.
					</p>

						</dd>
						<!-- end .faq-descr-->
						<h3 class="faq-title">Сферы применения: от логистики до дизайна</h3>
						<dd class="faq-descr">
							<h4>Упаковка для промышленности и ритейла</h4>
					<p>Бумага активно используется для создания защитных уголков, поддонов,
						прокладок между товарами. Ее применяют в электронной, мебельной и
						<strong>пищевой отраслях</strong>, где важны амортизация ударов и
						<strong>защита от влаги</strong>. Например, при перевозке стеклянной посуды
						или техники сотовая структура гасит вибрации, предотвращая повреждения.
					</p>

					<h4>Креативные решения в дизайне</h4>
					<p>Дизайнеры ценят материал за текстуру и возможность окрашивания. Из него
						создают выставочные стенды, POS-материалы, экологичную упаковку для подарков
						и сувениров. Сочетание эстетики и функциональности делает крафт-бумагу
						популярной в брендинге компаний, заботящихся о своем экологическом имидже.</p>
						</dd>
						<!-- end .faq-descr-->
						<h3 class="faq-title">Почему бизнес выбирает сотовую крафт-бумагу? </h3>
						<dd class="faq-descr">
							<h4>Экономия ресурсов без потери качества</h4>
					<p>Легкий вес материала снижает затраты на логистику, а устойчивость к
						деформациям уменьшает процент брака. Компании, внедряющие такую упаковку,
						не только сокращают расходы, но и повышают лояльность клиентов,
						демонстрируя приверженность экологическим ценностям.</p>

					<h4>Соответствие международным стандартам</h4>
					<p>Материал соответствует требованиям FSC и ISO, что подтверждает его
						безопасность для здоровья и окружающей среды. Это делает сотовую
						крафт-бумагу оптимальным выбором для экспорта товаров в страны с жесткими
						экологическими нормами.</p>
						</dd>
						<!-- end .faq-descr-->
						<h3 class="faq-title">Будущее сотовой крафт-бумаги: тренды и перспективы</h3>
						<dd class="faq-descr">
							<p>Спрос на экологичные материалы продолжает расти. Ученые работают над
						улучшением огнестойкости и влагостойкости бумаги, а производители внедряют
						цифровую печать для персонализации упаковки. В сочетании с растущей
						популярностью zero waste-философии сотовая крафт-бумага становится символом
						перехода к устойчивому будущему.</p>

					<p><strong>Сотовая крафт-бумага</strong> — это не просто упаковка,
						а ответ на вызовы современности. Ее внедрение помогает бизнесу быть
						экологичным, экономичным и клиентоориентированным, задавая новые стандарты
						в индустрии.</p>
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


         <!-- end .prints-category-->
         <!-- end .prints-category-->

         <!-- end .content-section-->
      </div>
      <!-- end .main-content-->
      <?php include "../../templates/new/footer.php"; ?>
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
   </div>
   <!-- end .mainwrap-->
   <script src="../../js/jquery-3.7.1.min.js"></script>
   <script src="../../js/jquery.inputmask.min.js"></script>
   <script src="../../js/main.js"></script>
   <script src="../../js/filter-types.js"></script>
   <script src="../../js/prints-grid.js"></script>
   <link href="../../css/swiper-bundle.min.css" rel="stylesheet" type="text/css">
   <script src="../../js/swiper-bundle.min.js"></script>
   <script src="../../js/product.js"></script>
   <script src="../../js/catalog-slider.js"></script>
   <script src="../../js/popper.min.js"></script>
   <script src="../../js/tippy-bundle.umd.js"></script>
   <script src="../../js/pic-help.js"></script>
   <script src="../../js/cart-added.js"></script>
   <script src="../../js/faq-section.js"></script>
   <script src="../../../js/input-num.js"></script>

   <script>
      const itemsPrint = document.querySelectorAll('.item-print');
      const filterTypes = document.querySelectorAll('.filter-type');

      filterTypes.forEach((item) => {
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
                        itemsPrint[i].classList.remove('folded')
                     }
                  }
               }
            })

            // if (currentFilter.toLocaleLowerCase() === 'все') {
            //    itemsPrintRemoveHidden()
            // } else {
            //    itemsPrintAddFolded()
            //    itemsPrint.forEach((item) => {
            //       const current = item.getAttribute('data-series')
            //       if (currentFilter.toLocaleLowerCase() === current.toLocaleLowerCase()) {
            //          item.classList.remove('folded')
            //       }
            //    })
            // }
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


   <style>
      .bg {
         background: var(--bg-grey);
         border-radius: 24px;
         padding: 24px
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

      .product-graduation__item {
         cursor: pointer;
      }

      @media only screen and (min-width: 1000px) {
         .product-head {

            height: auto;
            top: -160px;
            max-height: 1006px;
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


      @media only screen and (min-width: 1000px) {
         .product-head {

            height: auto;

            max-height: fit-content;
         }
      }
   </style>
</body>