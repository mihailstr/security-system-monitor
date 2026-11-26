<?php

namespace App\Models;


class MapSchemeSvg
{
    private $data;

    private $width;
    private $height;
    private $fontSize;

    private $lonMin;
    private $lonMax;
    private $latMin;
    private $latMax;

    private $obstacles = [];
    private $segments = [];

    private $labelGap = 4.0;

    public function __construct(array $data)
    {
        $this->data     = $data;
        $this->width    = max(1, (int)($data['size']['x'] ?? 400));
        $this->height   = max(1, (int)($data['size']['y'] ?? 300));
        $this->fontSize = max(1.0, (float)($data['font'] ?? 14));

        $tl = $data['coords']['topleft']     ?? ['x' => 0, 'y' => 0];
        $br = $data['coords']['bottomright'] ?? ['x' => 1, 'y' => 1];

        $this->lonMin = (float)$tl['x'];
        $this->lonMax = (float)$br['x'];
        $this->latMin = (float)$br['y'];
        $this->latMax = (float)$tl['y'];
    }


	public function render(): string
    {
        $this->obstacles = [];
        $this->segments  = [];

        $out   = [];
        $out[] = sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="%d" height="%d" viewBox="0 0 %d %d">',
            $this->width, $this->height, $this->width, $this->height
        );
        $out[] = sprintf(
            '<rect x="0" y="0" width="%d" height="%d" fill="transparent"/>',
            $this->width, $this->height
        );

        $lines = $this->data['lines'] ?? [];
        if (isset($lines['start'])) {
            $lines = [$lines];
        }

        foreach ($lines as $line) {
            if (!isset($line['start']['x'], $line['start']['y'],
                       $line['finish']['x'], $line['finish']['y'])) {
                continue;
            }
            list($x1, $y1) = $this->project((float)$line['start']['x'],  (float)$line['start']['y']);
            list($x2, $y2) = $this->project((float)$line['finish']['x'], (float)$line['finish']['y']);

            $lw = (float)($line['w'] ?? 1);

            $out[] = sprintf(
                '<line x1="%s" y1="%s" x2="%s" y2="%s" stroke="%s" stroke-width="%s" stroke-linecap="round"/>',
                $this->fmt($x1), $this->fmt($y1),
                $this->fmt($x2), $this->fmt($y2),
                $this->esc($line['color'] ?? '#000000'),
                $this->fmt($lw)
            );

            $this->segments[] = [$x1, $y1, $x2, $y2];
        }

        $points = $this->data['points'] ?? [];
        if (isset($points['coords'])) {
            $points = [$points];
        }

        $circles = [];
        $labels  = [];

        foreach ($points as $p) {
            if (!isset($p['coords']['x'], $p['coords']['y'])) {
                continue;
            }

            $list = $p['circles'] ?? [];
            if (!is_array($list) || count($list) === 0) {
                continue;
            }

            list($cx, $cy) = $this->project((float)$p['coords']['x'], (float)$p['coords']['y']);

            $maxR = 0.0;
            foreach ($list as $c) {
                $r = (float)($c['radius'] ?? 0);
                if ($r <= 0) {
                    continue;
                }
                $circles[] = [
                    'cx'    => $cx,
                    'cy'    => $cy,
                    'r'     => $r,
                    'color' => $c['color'] ?? '#000000',
                ];

                $this->obstacles[] = ['type' => 'circle', 'cx' => $cx, 'cy' => $cy, 'r' => $r];

                if ($r > $maxR) {
                    $maxR = $r;
                }
            }
            if ($maxR <= 0) {
                continue;
            }

            $name = isset($p['name']) ? trim((string)$p['name']) : '';
            if ($name !== '') {
                $labels[] = ['cx' => $cx, 'cy' => $cy, 'r' => $maxR, 'name' => $name];
            }
        }

        usort($circles, function ($a, $b) {
            if ($a['r'] == $b['r']) {
                return 0;
            }
            return ($a['r'] < $b['r']) ? 1 : -1;
        });

        foreach ($circles as $c) {
            $out[] = sprintf(
                '<circle cx="%s" cy="%s" r="%s" fill="%s"/>',
                $this->fmt($c['cx']), $this->fmt($c['cy']), $this->fmt($c['r']),
                $this->esc($c['color'])
            );
        }

        foreach ($labels as $lb) {
            $tw = $this->textWidth($lb['name']);
            $th = $this->fontSize;

            $best      = null;
            $bestScore = INF;

            foreach ($this->labelCandidates($lb['cx'], $lb['cy'], $lb['r'], $tw, $th) as $cand) {
                $score = $this->scoreRect($cand, $lb['cx'], $lb['cy']);
                if ($score < $bestScore) {
                    $bestScore = $score;
                    $best      = $cand;
                }
            }
            if ($best === null) {
                continue;
            }

            $this->obstacles[] = [
                'type' => 'rect',
                'x' => $best['x'], 'y' => $best['y'],
                'w' => $best['w'], 'h' => $best['h'],
            ];

            $baseline = $best['y'] + $this->fontSize * 0.8;

            $out[] = sprintf(
                '<text x="%s" y="%s" font-family="Arial, Helvetica, sans-serif" font-size="%s" fill="#000000">%s</text>',
                $this->fmt($best['x']), $this->fmt($baseline),
                $this->fmt($this->fontSize),
                $this->esc($lb['name'])
            );
        }

        $out[] = '</svg>';

        return implode("\n", $out);
    }


    private function project($lon, $lat)
    {
        $lonRange = $this->lonMax - $this->lonMin;
        $latRange = $this->latMax - $this->latMin;

        $x = $lonRange != 0.0
            ? ($lon - $this->lonMin) / $lonRange * $this->width
            : $this->width / 2;

        $y = $latRange != 0.0
            ? ($this->latMax - $lat) / $latRange * $this->height
            : $this->height / 2;

        return [$x, $y];
    }


    private function labelCandidates($cx, $cy, $r, $tw, $th)
    {
        $g   = $this->labelGap;
        $d   = $r * 0.7071 + $g;
        $far = $r + $g + $th * 1.2;

        return [
            ['x' => $cx + $r + $g,       'y' => $cy - $th / 2,       'w' => $tw, 'h' => $th, 'pref' => 0],
            ['x' => $cx - $r - $g - $tw, 'y' => $cy - $th / 2,       'w' => $tw, 'h' => $th, 'pref' => 1],
            ['x' => $cx - $tw / 2,       'y' => $cy - $r - $g - $th, 'w' => $tw, 'h' => $th, 'pref' => 2],
            ['x' => $cx - $tw / 2,       'y' => $cy + $r + $g,       'w' => $tw, 'h' => $th, 'pref' => 3],
            ['x' => $cx + $d,            'y' => $cy - $d - $th,      'w' => $tw, 'h' => $th, 'pref' => 4],
            ['x' => $cx - $d - $tw,      'y' => $cy - $d - $th,      'w' => $tw, 'h' => $th, 'pref' => 5],
            ['x' => $cx + $d,            'y' => $cy + $d,            'w' => $tw, 'h' => $th, 'pref' => 6],
            ['x' => $cx - $d - $tw,      'y' => $cy + $d,            'w' => $tw, 'h' => $th, 'pref' => 7],
            ['x' => $cx + $far,          'y' => $cy - $th / 2,       'w' => $tw, 'h' => $th, 'pref' => 8],
            ['x' => $cx - $far - $tw,    'y' => $cy - $th / 2,       'w' => $tw, 'h' => $th, 'pref' => 9],
            ['x' => $cx - $tw / 2,       'y' => $cy - $far - $th,    'w' => $tw, 'h' => $th, 'pref' => 10],
            ['x' => $cx - $tw / 2,       'y' => $cy + $far,          'w' => $tw, 'h' => $th, 'pref' => 11],
        ];
    }


    private function scoreRect(array $rect, $cx, $cy)
    {
        $score = 0.0;

        $over = 0.0;
        if ($rect['x'] < 0)                          $over += -$rect['x'];
        if ($rect['y'] < 0)                          $over += -$rect['y'];
        if ($rect['x'] + $rect['w'] > $this->width)  $over += $rect['x'] + $rect['w'] - $this->width;
        if ($rect['y'] + $rect['h'] > $this->height) $over += $rect['y'] + $rect['h'] - $this->height;
        if ($over > 0) {
            $score += 1e9 + $over * 1e3;
        }

        foreach ($this->obstacles as $obs) {
            $score += $this->obstaclePenalty($rect, $obs);
        }

        $probe = [
            'x' => $rect['x'] - 1,
            'y' => $rect['y'] - 1,
            'w' => $rect['w'] + 2,
            'h' => $rect['h'] + 2,
        ];
        foreach ($this->segments as $s) {
            if ($this->segmentIntersectsRect($s[0], $s[1], $s[2], $s[3], $probe)) {
                $score += 1e7;
                break;
            }
        }

        $score += ($rect['pref'] ?? 0) * 5.0;

        $mx = $rect['x'] + $rect['w'] / 2;
        $my = $rect['y'] + $rect['h'] / 2;
        $score += sqrt(($mx - $cx) * ($mx - $cx) + ($my - $cy) * ($my - $cy)) * 0.05;

        return $score;
    }


    private function obstaclePenalty(array $rect, array $obs)
    {
        if ($obs['type'] === 'circle') {
            $closestX = max($rect['x'], min($obs['cx'], $rect['x'] + $rect['w']));
            $closestY = max($rect['y'], min($obs['cy'], $rect['y'] + $rect['h']));
            $dx = $obs['cx'] - $closestX;
            $dy = $obs['cy'] - $closestY;
            $dist = sqrt($dx * $dx + $dy * $dy);

            if ($dist >= $obs['r']) {
                return 0.0;
            }
            $pen = $obs['r'] - $dist;
            return $pen * $obs['r'] * 2.0;
        }

        return $this->rectOverlap($rect, $obs);
    }


    private function rectOverlap(array $a, array $b)
    {
        $w = min($a['x'] + $a['w'], $b['x'] + $b['w']) - max($a['x'], $b['x']);
        $h = min($a['y'] + $a['h'], $b['y'] + $b['h']) - max($a['y'], $b['y']);

        return ($w > 0 && $h > 0) ? $w * $h : 0.0;
    }


    private function segmentIntersectsRect($x1, $y1, $x2, $y2, array $rect)
    {
        $xmin = $rect['x'];
        $xmax = $rect['x'] + $rect['w'];
        $ymin = $rect['y'];
        $ymax = $rect['y'] + $rect['h'];

        $dx = $x2 - $x1;
        $dy = $y2 - $y1;

        $p = [-$dx, $dx, -$dy, $dy];
        $q = [$x1 - $xmin, $xmax - $x1, $y1 - $ymin, $ymax - $y1];

        $u1 = 0.0;
        $u2 = 1.0;

        for ($i = 0; $i < 4; $i++) {
            if (abs($p[$i]) < 1e-12) {
                if ($q[$i] < 0) {
                    return false;
                }
            } else {
                $r = $q[$i] / $p[$i];
                if ($p[$i] < 0) {
                    if ($r > $u2) return false;
                    if ($r > $u1) $u1 = $r;
                } else {
                    if ($r < $u1) return false;
                    if ($r < $u2) $u2 = $r;
                }
            }
        }

        return $u1 <= $u2;
    }


    private function textWidth($text)
    {
        static $widths = null;

        if ($widths === null) {
            $widths = [];
            $narrow = [' ', '.', ',', ':', ';', "'", '`', '!', '|', 'i', 'l', 'j', '(', ')', '[', ']', '{', '}', 'I', '1'];
            $wide   = ['M', 'W', 'm', 'w', 'Ш', 'Щ', 'Ж', 'Ю', 'Ф', 'ш', 'щ', 'ж', 'ю', 'ф', '@', '%', '&'];

            foreach ($narrow as $ch) $widths[$ch] = 0.32;
            foreach ($wide   as $ch) $widths[$ch] = 0.90;
        }

        $chars = preg_split('//u', (string)$text, -1, PREG_SPLIT_NO_EMPTY);
        $w     = 0.0;

        foreach ($chars as $ch) {
            $w += $widths[$ch] ?? 0.62;
        }

        return $w * $this->fontSize;
    }


    private function fmt($n)
    {
        $s = number_format((float)$n, 2, '.', '');
        $s = rtrim(rtrim($s, '0'), '.');

        return ($s === '' || $s === '-') ? '0' : $s;
    }


    private function esc($s)
    {
        return htmlspecialchars((string)$s, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}