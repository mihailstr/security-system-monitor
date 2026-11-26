@include('head')

	</head>
	<body>
		@auth
			<header>
				@include('menu')
			</header>

			<div class="changepage">
				<div>
					<label for="topleft_y">Статус</label>
					<select id="settings__status" onchange="color2status(1);">
						<option value="0" data-color="{{ $default->id }}" data-text="{{ $default->text }}" data-background="{{ $default->background }}" @style([
								'color: #' . $default->text,
								'background-color: #' . $default->background
							])>выбрать</option>
						@foreach ($statuses as $value)
							<option value="{{ $value->id }}" data-color="{{ $value->color_id }}" data-text="{{ $value->text }}" data-background="{{ $value->background }}" @style([
								'color: #' . $value->text,
								'background-color: #' . $value->background
							])>{{ $value->name }}</option>
						@endforeach
					</select>
				</div>
				<div>
					<label for="topleft_x">Цвет</label>
					<select id="settings__color" onchange="color2status(2);" disabled>
						@foreach ($colors as $value)
							<option value="{{ $value->id }}" data-text="{{ $value->text }}" data-background="{{ $value->background }}" @style([
								'color: #' . $value->text,
								'background-color: #' . $value->background
							]) @selected($value->first == 1)>{{ $value->name }}</option>
						@endforeach
					</select>
				</div>
			</div>
		@endauth
	</body>
</html>