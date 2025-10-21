<head>
	<!-- META -->
	<meta http-equiv="Content-Type" content="text/html; charset=utf8">
	<title>Панель администратора</title>
	<link rel="shortcut icon" href="favicon.ico">
	<!-- MAIN CSS -->
	<link rel="stylesheet" href="bootstrap.min.css">
	<link rel="stylesheet" href="main.css">
	<link href="style.css" rel="stylesheet" type="text/css" />
	<script src="nprogress.js"></script>
	<link rel="stylesheet" type="text/css" href="nprogress.css" />
	<link href="/admin/style.css" rel="stylesheet" type="text/css">
	<script type="text/javascript" src="/js/jquery-3.6.0.min.js"></script>
	<script type="text/javascript" src="/js/datatables.min.js"></script>
	<link rel="stylesheet" type="text/css" href="/css/jquery.datetimepicker.css" />
	<link rel="stylesheet" type="text/css" href="/css/datatables.min.css" />
	<script src="/js/jquery.datetimepicker.full.min.js"></script>
	<script type="text/javascript" src="/admin/tinymce_4/tinymce.min.js"></script>


	<script>
		$(document).ready(function() {
			$("#grid-basic").DataTable({
				"searching": true,
				"order": [
					[0, "desc"]
				]

			});

			tinymce.init({
				selector: 'textarea.tiny',
				height: 300,
				width: 800,
				menubar: false,
				statusbar: false,
				plugins: [
					'lists link charmap anchor',
					'searchreplace code '
				],
				toolbar: 'code link | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent '
			});

			jQuery.datetimepicker.setLocale('ru');
			$('#datetimepicker').datetimepicker({
				format: 'Y-m-d',
				timepicker: false,
			});
			$('#datetimepicker2').datetimepicker({
				format: 'Y-m-d',
				timepicker: false,
			});
		});
	</script>
</head>