$(document).ready(function () {
		initCategoriesSlider();
});

function initCategoriesSlider() {

		$('.categories-slider').each(function () {

				var slider = $(this).find('.swiper')[0];
				var prev = $(this).find('.prev')[0];
				var next = $(this).find('.next')[0];

				var breakpoint = window.matchMedia('(min-width:640px)');
				var swiperCategories;

				var enableSwiper = function () {
						swiperCategories = new Swiper(slider, {
								slidesPerView: 'auto',
								//freeMode: true,
								speed: 400,
								navigation: {
										nextEl: next,
										prevEl: prev,
								},
						});
				};

				var breakpointChecker = function () {
						if (breakpoint.matches === true) {
								enableSwiper();
						} else if (breakpoint.matches === false) {
								if (swiperCategories !== undefined) {
										swiperCategories.destroy(true, true);
								}
						}
				};

				breakpoint.addListener(breakpointChecker);
				breakpointChecker();
		});
}
