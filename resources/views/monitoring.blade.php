@include('head')

	</head>
	<body>
		@auth
			<header>
				@include('menu')
			</header>

			<div id="scheme" class="scheme" data-id="{{ $id ?? 0 }}">
			</div>
		@endauth
	</body>
</html>