$(document).ready(function () {
		initItemsSlider();
});

function initItemsSlider() {

		$('.items-slider').each(function () {

				var slider = $(this).find('.swiper')[0];

				swiperItems = new Swiper(slider, {
						slidesPerView: 'auto',
						//freeMode: true,
						speed: 4000,
						loop: true,
						autoplay: {
								delay: 0,
						}
				});
		});
}
