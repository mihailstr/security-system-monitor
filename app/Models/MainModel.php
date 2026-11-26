<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class MainModel extends Model
{

	public static function get()
	{
		return DB::table('schemes')
			->get();
	}


	public static function get_scheme($id)
	{
		return DB::table('schemes')
			->where('id', $id)
			->first();
	}


	public static function get_scheme_lines_points($id)
	{
		return [
			'lines' => DB::table('lines')
				->where('scheme', $id)
				->get(),
			'points' => DB::table('points')
				->leftJoin('color2status', 'color2status.status', '=', 'points.status')
				->leftJoin('colors', 'colors.id', '=', 'color2status.color')
				->selectRaw("points.*, colors.background")
				->where('scheme', $id)
				->get()
		];
	}


	public static function get_statuses($id = 0)
	{
		if ($id) return DB::table('statuses')
			->where('id', $id)
			->first();
		else return DB::table('statuses')
			->get();
	}


	public static function get_colors2statuses()
	{
		return DB::table('color2status')
			->pluck('color', 'status');
	}


	public static function get_colors($id = 0)
	{
		if ($id) return DB::table('colors')
			->where('id', $id)
			->first();
		else return DB::table('colors')
			->get()
			->keyBy('id')
			->toArray();
	}


	public static function set_color($data)
	{
		$cur = DB::table('color2status')
			->where('status', $data['status'])
			->first();

		if ($cur) return DB::table('color2status')
			->where('status', $data['status'])
			->update([
				'color' => $data['color']
			]);
		else return DB::table('color2status')
			->insertGetId([
				'status' => $data['status'],
				'color' => $data['color']
			]);
	}


	public static function scheme_create($data, $points, $lines)
	{
		$id = DB::table('schemes')->insertGetId([
			'name' => $data['name'],
			'topleft_x' => $data['topleft_x'],
			'topleft_y' => $data['topleft_y'],
			'bottomright_x' => $data['bottomright_x'],
			'bottomright_y' => $data['bottomright_y'],
			'background' => $data['background'],
			'user_made' => Auth::id()
		]);

		foreach ($points as $key => $value) {
			DB::table('points')
				->insert([
					'scheme' => $id,
					'coord_x' => $value['coord_x'],
					'coord_y' => $value['coord_y'],
					'name' => $value['name'],
					'user_made' => Auth::id()
				]);
		}
		foreach ($lines as $key => $value) {
			DB::table('lines')
				->insert([
					'scheme' => $id,
					'coord_y_start' => $value['coord_y_start'],
					'coord_x_start' => $value['coord_x_start'],
					'coord_x_finish' => $value['coord_x_finish'],
					'coord_y_finish' => $value['coord_y_finish'],
					'user_made' => Auth::id()
				]);
		}

		return $id;
	}


	public static function scheme_update($data, $points, $lines)
	{
		DB::table('schemes')
			->where('id', $data['id'])
			->update([
				'name' => $data['name'],
				'topleft_x' => $data['topleft_x'],
				'topleft_y' => $data['topleft_y'],
				'bottomright_x' => $data['bottomright_x'],
				'bottomright_y' => $data['bottomright_y'],
				'background' => $data['background'],
				'user_changed' => Auth::id(),
				'chsnged_at' => date('Y-m-d H:i:s')
			]);

		$lp = self::get_scheme_lines_points($data['id']);
		$cur = [
			'points' => [],
			'lines' => []
		];
		foreach ($lp['points'] as $value) {
			if (!isset($points[$value->id])) DB::table('points')
				->where('id', $value->id)
				->delete();
			else $cur['points'][] = $value->id;
		}
		foreach ($lp['lines'] as $value) {
			if (!isset($lines[$value->id])) DB::table('lines')
				->where('id', $value->id)
				->delete();
			else $cur['lines'][] = $value->id;
		}
		foreach ($points as $key => $value) {
			if (in_array($key, $cur['points'])) DB::table('points')
				->where('id', $key)
				->update([
					'coord_x' => $value['coord_x'],
					'coord_y' => $value['coord_y'],
					'name' => $value['name']
				]);
			else DB::table('points')
				->insert([
					'scheme' => $data['id'],
					'coord_x' => $value['coord_x'],
					'coord_y' => $value['coord_y'],
					'name' => $value['name'],
					'user_made' => Auth::id()
				]);
		}
		foreach ($lines as $key => $value) {
			if (in_array($key, $cur['lines'])) DB::table('lines')
				->where('id', $key)
				->update([
					'coord_y_start' => $value['coord_y_start'],
					'coord_x_start' => $value['coord_x_start'],
					'coord_x_finish' => $value['coord_x_finish'],
					'coord_y_finish' => $value['coord_y_finish']
				]);
			else DB::table('lines')
				->insert([
					'scheme' => $data['id'],
					'coord_y_start' => $value['coord_y_start'],
					'coord_x_start' => $value['coord_x_start'],
					'coord_x_finish' => $value['coord_x_finish'],
					'coord_y_finish' => $value['coord_y_finish'],
					'user_made' => Auth::id()
				]);
		}
	}

}