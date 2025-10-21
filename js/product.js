$(document).ready(function () {
		initProduct();
});

var initProduct = function () {
		$('.product-gallery').each(function () {
				var hold = $(this);
				var sliderMain = hold.find('.product-gallery-main').find('.swiper')[0];
				var sliderThumbs = hold.find('.product-gallery-thumbs').find('.swiper')[0];
				var prev = hold.find('.product-gallery-main').find('.prev')[0];
				var next = hold.find('.product-gallery-main').find('.next')[0];
				var pagination = hold.find('.product-gallery-main').find('.slider-pagination')[0];

				var _checkVideo = function () {
						if ($('.swiper-slide-active').find('video').length > 0) {
								hold.addClass('hasvideo');
						} else {
								hold.removeClass('hasvideo');
						}
				};

				var swiperProductThumbs = new Swiper(sliderThumbs, {
						slidesPerView: 'auto',
						speed: 400,
						watchSlidesProgress: true,
						init: false
				});
				var swiperProductMain = new Swiper(sliderMain, {
						slidesPerView: 1,
						speed: 400,
						pagination: {
								el: pagination,
						},
						navigation: {
								nextEl: next,
								prevEl: prev,
						},
						thumbs: {
								swiper: swiperProductThumbs,
						},
						init: false
				});

				swiperProductMain.on('init slideChangeTransitionStart', function () {
						_checkVideo();
				});
				swiperProductMain.on('slideChange', function () {
						hold.find('video').each(function () {
								$(this)[0].pause();
						});
				});

				swiperProductThumbs.init();
				swiperProductMain.init();
		});

		var swiperProductTags = new Swiper('.product-tags', {
				slidesPerView: 'auto',
				//freeMode: true,
				speed: 400,
		});

		$('.product-nav').each(function () {
				var slider = $(this).find('.swiper')[0];

				const swiperProductNav = new Swiper(slider, {
						slidesPerView: 'auto',
						//freeMode: true,
				});
		});

		$('.product-section').find('.colors').each(function () {
				var hold = $(this);

				var txt = $(this).find('.name-here');

				var checks = $(this).find('input');

				var _name = function () {
						txt.html(hold.find('input:checked').data('name'));
				};

				_name();

				checks.on('change', function () {
						_name();
				});
		});

};
