$(document).ready(function () {
		initPicHelp();
});

var initPicHelp = function () {
		$('.pic-help').each(function () {
				var button = $(this)[0];

				var template = $(this).next('*')[0];

				tippy(button, {
						content: template.innerHTML,
						allowHTML: true,
						theme: 'onepack',
						trigger: 'click',
						interactive: true
				});
		});
};
