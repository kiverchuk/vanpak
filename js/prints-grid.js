$(document).ready(function () {
		initPrintsGrid();
});

var initPrintsGrid = function () {
		$('.prints-grid.to-load').each(function () {
				var hold = $(this);
				var row = 4;

				var _btn = function () {
						if (hold.find('.folded').length > 0) {
								hold.addClass('has-folded');
						} else {
								hold.removeClass('has-folded');
						}
				};

				var _show = function () {
						if ($(window).outerWidth() > 640) {
								hold.find('.folded:lt(' + row * 2 + ')').removeClass('folded');
						} else {
								hold.find('.folded:lt(' + row + ')').removeClass('folded');
						}
						_btn();
				};

				_show();

				hold.next('.link-more').find('.btn').on('click', function () {
						_show();
				});
		});
};
