@include('head')

	</head>
	<body>
		@auth
			<header>
				@include('menu')
			</header>

			<div class="schemesmenu">
				<div class="schemesmenu-items">
					@foreach ($data as $value)
						<div class="schemesmenu-item">
							<a href="{{ url($value->id ? ('/monitoring/' . $value->id) : '/add') }}">{{ $value->name }}</a>
						</div>
					@endforeach
				</div>
			</div>
		@endauth
	</body>
</html>