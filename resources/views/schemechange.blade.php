@include('head')

	</head>
	<body>
		@auth
			<header>
				@include('menu')
			</header>

			<form method="post" action="{{ route('change_scheme') }}">
				<input type="text" name="id" value="{{ $id ?? 0 }}" style="display:none;">
				<div class="changepage">
					<div class="wide">
						<label for="name" class="labelstr">Название</label>
						<input type="text" name="name" value="{{ $name }}" required>
					</div>
				</div>
				<div class="changepage">
					<div class="labelstr">Верхний левый угол</div>
					<div>
						<label for="topleft_y">Широта</label>
						<input type="text" name="topleft_y" value="{{ $topleft_y }}" required>
					</div>
					<div>
						<label for="topleft_x">Долгота</label>
						<input type="text" name="topleft_x" value="{{ $topleft_x }}" required>
					</div>
				</div>
				<div class="changepage">
					<div class="labelstr">Нижний правый угол</div>
					<div>
						<label for="bottomright_y">Широта</label>
						<input type="text" name="bottomright_y" value="{{ $bottomright_y }}" required>
					</div>
					<div>
						<label for="bottomright_x">Долгота</label>
						<input type="text" name="bottomright_x" value="{{ $bottomright_x }}" required>
					</div>
				</div>
				<div class="changepage">
					<div class="labelstr">Фон</div>
					<div>
						<label for="bg">Сетка</label>
						<input type="radio" name="bg" value="1"{{ $bg_1 }}>
					</div>
					<div>
						<label for="bg">Цвет</label>
						<input type="radio" name="bg" value="2"{{ $bg_2 }}>
					</div>
					<div>
						<label for="bg">Изобраджение</label>
						<input type="radio" name="bg" value="3"{{ $bg_3 }}>
					</div>
				</div>
				<div id="bg_input" class="changepage">
				</div>
				@if ($errors->any())
					<div class="alert alert-danger">
						<ul>
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif
				<div class="changepage">
					<div class="labelstr">Точки</div>
				</div>
				@foreach ($points as $value)
					<div class="changepage">
						<input type="text" name="point_id[]" value="{{ $value->id }}" style="display:none;">
						<div>
							<label for="point_name">Название</label>
							<input type="text" name="point_name[]" value="{{ $value->name }}">
						</div>
						<div>
							<label for="point_coord_y">Широта</label>
							<input type="text" name="point_coord_y[]" value="{{ $value->coord_y }}">
						</div>
						<div>
							<label for="point_coord_x">Долгота</label>
							<input type="text" name="point_coord_x[]" value="{{ $value->coord_x }}">
						</div>
					</div>
				@endforeach
				<div class="changepage">
					<input type="button" value="Добавить точку" onclick="add_line('point', this);">
				</div>
				<div class="changepage">
					<div class="labelstr">Линии</div>
				</div>
				@foreach ($lines as $value)
					<div class="changepage">
						<input type="text" name="line_id[]" value="{{ $value->id }}" style="display:none;">
						<div>
							<label for="line_coord_y_start">Начало - Широта</label>
							<input type="text" name="line_coord_y_start[]" value="{{ $value->coord_y_start }}">
						</div>
						<div>
							<label for="line_coord_x_start">Начало - Долгота</label>
							<input type="text" name="line_coord_x_start[]" value="{{ $value->coord_x_start }}">
						</div>
						<div>
							<label for="line_coord_y_finish">Конец - Широта</label>
							<input type="text" name="line_coord_y_finish[]" value="{{ $value->coord_y_finish }}">
						</div>
						<div>
							<label for="line_coord_x_finish">Конец - Долгота</label>
							<input type="text" name="line_coord_x_finish[]" value="{{ $value->coord_x_finish }}">
						</div>
					</div>
				@endforeach
				</div>
				<div class="changepage">
					<input type="button" value="Добавить линию" onclick="add_line('line', this);">
				</div>
				<div class="changepage">
					<input type="submit" value="Сохранить">
				</div>
			</form>
		@endauth
	</body>
</html>