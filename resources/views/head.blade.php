<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

		<link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}" />
		<script src="{{ asset('js/jquery-1.12.4.js') }}"></script>
		<script>
			let ajax_url = '{{ url('/ajax') }}';
			let csrf_token = '{{ csrf_token() }}';
			let main_id = {{ $id ?? 0 }};
		</script>
		<script src="{{ asset('js/script.js') }}"></script>