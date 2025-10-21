$(document).ready(function () {
		initBlogSlider();
});

function initBlogSlider() {

		$('.blog-slider').each(function () {

				var slider = $(this).find('.swiper')[0];
				var prev = $(this).find('.prev')[0];
				var next = $(this).find('.next')[0];

				var swiperBlog = new Swiper(slider, {
						slidesPerView: 'auto',
						//freeMode: true,
						speed: 400,
						navigation: {
								nextEl: next,
								prevEl: prev,
						},
				});
		});
}
