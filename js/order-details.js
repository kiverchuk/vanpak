$(document).ready(function () {
		initOrderDetails();
});

var initOrderDetails = function () {
		$('.order-status-slider').each(function () {

				var slider = $(this).find('.swiper')[0];
				var ind = $(this).find('.active').index();

				swiperStatus = new Swiper(slider, {
						slidesPerView: 'auto',
						//freeMode: true,
						speed: 400,
						initialSlide: ind
				});
		});
};
