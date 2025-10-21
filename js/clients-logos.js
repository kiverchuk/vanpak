$(document).ready(function () {
		initClientsLogos();
});

var initClientsLogos = function () {
		$('.clients-logos').each(function () {
				var slider = $(this).find('.swiper')[0];
				var prev = $(this).find('.prev')[0];
				var next = $(this).find('.next')[0];

				const swiperClientsLogos = new Swiper(slider, {
						slidesPerView: 'auto',
						//freeMode: true,
						speed: 4000,
						loop: true,
						autoplay: {
								delay: 0,
						}
				});
		});
};
