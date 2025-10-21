$(document).ready(function () {
		initIndustriesSlider();
});

function initIndustriesSlider() {

		$('.industries-slider').each(function () {

				var slider = $(this).find('.swiper')[0];
				var prev = $(this).find('.prev')[0];
				var next = $(this).find('.next')[0];

				var breakpoint = window.matchMedia('(min-width:640px)');
				var swiperIndustries;

				var _destroy = function () {
						if (swiperIndustries !== undefined) {
								swiperIndustries.destroy(true, true);
						}
				};

				var enableSwiperDesktop = function () {
						swiperIndustries = new Swiper(slider, {
								slidesPerView: 2,
								slidesPerGroup: 2,
								//freeMode: true,
								speed: 400,
								loop: true,
								autoplay: {
										delay: 5000
								},
								navigation: {
										nextEl: next,
										prevEl: prev,
								},
						});
				};

				var enableSwiperMobile = function () {
						swiperIndustries = new Swiper(slider, {
								slidesPerView: 1,
								speed: 400,
								loop: true,
								autoplay: {
										delay: 5000
								},
								grid: {
										rows: 2,
								},
								navigation: {
										nextEl: next,
										prevEl: prev,
								},
						});
				};

				var breakpointChecker = function () {
						if (breakpoint.matches === true) {
								_destroy();
								enableSwiperDesktop();
						} else if (breakpoint.matches === false) {
								_destroy();
								enableSwiperMobile();
						}
				};

				breakpoint.addListener(breakpointChecker);
				breakpointChecker();
		});
}
