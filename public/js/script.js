$(document).ready(function() {
	$(document).on('change', 'input[type="radio"]', function() {
		change_img_radio('input[name="bg"]:checked');
	});
	change_img_radio('input[name="bg"]:checked');

	if ($('div').is('#scheme')) if ($('#scheme').attr('data-id') > 0) load_scheme($('#scheme').attr('data-id'));
});

function change_img_radio(n) {
	let mode = $(n).val();
	if (mode == 1) $('#bg_input').html('');
	else $.ajax({
		url: ajax_url,
		type: "POST",
		dataType: "html",
		data: {_token: csrf_token, action: 'load_input_radio_' + mode, data: {id: main_id}},
		success: function(response) {
			result = jQuery.parseJSON(response);
			$('#bg_input').html(result.html);
		}
	});
}

function select_bg_color(n) {
	$(n).css('background-color', '#' + $(n).children('option[value="' + $(n).val() + '"]').attr('data-color'));
}

function img__file_load(n) {
	if (window.FormData === undefined) alert('В вашем браузере FormData не поддерживается')
	else {
		let formData = new FormData();
		$.each($("#img___file_load")[0].files, function(key, input) {
			formData.append('file[]', input);
		});
		formData.append('action', 'img__file_load');
		formData.append('id', main_id);
		formData.append('_token', csrf_token);
		$('#img___file_load_m').html('отправлено');
		if ($('img').is('#view_image')) $('#view_image').remove();
		$.ajax({
			url: ajax_url,
			dataType: 'text',
			cache: false,
			contentType: false,
			processData: false,
			data: formData,
			type: 'post',
			success: function(response) {
				result = jQuery.parseJSON(response);
				if (result.html == '') {
					$('#img___file_load').closest('div').after('<img id="view_image" src="' + result.file_name + '" style="max-width:300px;max-height:200px;">');
					$('#img___file_load_path').val(result.path);
				}
				else {
					$('#img___file_load_m').html(result.html);
				}
			}
		});
	}
}

function add_line(m, n) {
	if (m == 'point') {
		$(n).parent().before('<div class="changepage"><input type="text" name="point_id[]" value="0" style="display:none;"><div><label for="point_name">Название</label><input type="text" name="point_name[]" value=""></div><div><label for="point_coord_y">Широта</label><input type="text" name="point_coord_y[]" value=""></div><div><label for="point_coord_x">Долгота</label><input type="text" name="point_coord_x[]" value=""></div></div>');
	}
	if (m == 'line') {
		$(n).parent().before('<div class="changepage"><input type="text" name="line_id[]" value="0" style="display:none;"><div><label for="line_coord_y_start">Начало - Широта</label><input type="text" name="line_coord_y_start[]" value=""></div><div><label for="line_coord_x_start">Начало - Долгота</label><input type="text" name="line_coord_x_start[]" value=""></div><div><label for="line_coord_y_finish">Конец - Широта</label><input type="text" name="line_coord_y_finish[]" value=""></div><div><label for="line_coord_x_finish">Конец - Долгота</label><input type="text" name="line_coord_x_finish[]" value=""></div></div>');
	}
}

function load_scheme(id) {
	let data = {
		w: $('#scheme').width(),
		h: $('#scheme').height(),
		id: id
	};
	if (id > 0) $.ajax({
		url: ajax_url,
		type: "POST",
		dataType: "html",
		data: {_token: csrf_token, action: 'load_scheme', data: data},
		success: function(response) {
			result = jQuery.parseJSON(response);
			$('#scheme').html(result.html);
			if (result.bg == 'grid') {
				$('#scheme').addClass('no_bg');
				$('#scheme').css({
					'background-color': '#ffffff'
				});
			}
			else if (result.bg.substring(0, 10) == 'data:image') {
				$('#scheme').removeClass('no_bg');
				$('#scheme svg').css({
					'background-image': 'url(' + result.bg + ')'
				});
			}
			else {
				$('#scheme').removeClass('no_bg');
				$('#scheme').css({
					'background-color': result.bg
				});
			}
			setTimeout(function() {
				load_scheme(id);
			}, 10000);
		}
	});
}

function color2status(p) {
	if (p == 1) {
		$('#settings__status').css({
			'color': '#' + $('#settings__status option:selected').attr('data-text'),
			'background-color': '#' + $('#settings__status option:selected').attr('data-background')
		});
		if ($('#settings__status').val() > 0) {
			$('#settings__color').prop('disabled', false);
			$('#settings__color').val($('#settings__status option:selected').attr('data-color'));
			$('#settings__color').css({
				'color': '#' + $('#settings__color option:selected').attr('data-text'),
				'background-color': '#' + $('#settings__color option:selected').attr('data-background')
			});
		}
		else $('#settings__color').prop('disabled', true);
	}
	if (p == 2) {
		let data = {
			status: $('#settings__status').val(),
			color: $('#settings__color').val(),
			text: $('#settings__color option:selected').attr('data-text'),
			background: $('#settings__color option:selected').attr('data-background')
		};
		$('#settings__color').css({
			'color': '#' + $('#settings__color option:selected').attr('data-text'),
			'background-color': '#' + $('#settings__color option:selected').attr('data-background')
		});

		$.ajax({
			url: ajax_url,
			type: "POST",
			dataType: "html",
			data: {_token: csrf_token, action: 'set_color', data: data},
			success: function(response) {
				result = jQuery.parseJSON(response);
				if (result.html == '') {
					$('#settings__status option:selected').css({
						'color': '#' + data.text,
						'background-color': '#' + data.background
					});
					$('#settings__status option:selected').attr('data-color', data.color);
					$('#settings__status').css({
						'color': '#' + data.text,
						'background-color': '#' + data.background
					});
				}
				else alert(result.html);
			}
		});
	}
}