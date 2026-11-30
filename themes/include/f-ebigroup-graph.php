<?php
/**
 * EBI GROUP ページ（templete-ebi-group.php）の SALES / AFTER SALES グラフ
 * - 管理画面（固定ページ「ebi-group」の編集画面）で数値・文言を入力
 * - 入力値から SVG を組み立てて表示（以前は画像 feature_1 / feature_2）
 * - 未入力の項目は ebi_graph_defaults() の値で表示
 */

if (!defined('ABSPATH')) {
  exit;
}

/* ==========================================================================
 * 初期値（未入力時に使う値。2025年末時点）
 * ======================================================================= */
function ebi_graph_defaults()
{
  return array(
    'sales_sub'      => '直近11年のグループ累計販売台数の推移',
    'sales_rows'     => array(
      array('year' => '2015', 'units' => 13568),
      array('year' => '2016', 'units' => 15113),
      array('year' => '2017', 'units' => 17001),
      array('year' => '2018', 'units' => 19076),
      array('year' => '2019', 'units' => 21082),
      array('year' => '2020', 'units' => 23068),
      array('year' => '2021', 'units' => 24947),
      array('year' => '2022', 'units' => 26958),
      array('year' => '2023', 'units' => 29116),
      array('year' => '2024', 'units' => 31486),
      array('year' => '2025', 'units' => 34732),
    ),
    'sales_box_label' => 'EBI GROUP 累計販売台数',
    'sales_new'      => 25913,
    'sales_used'     => 8819,
    'sales_caption'  => '※2025年末時点のデータ',
    'sales_desc'     => "EBI GROUP がポルシェビジネスをスタートしてから約25年の間に、お客さまへお届けしてきたポルシェ車両のグループ累計販売台数は34,732台に上ります。（2025年末時点）その1台1台すべてにお客さまとの唯一無二のストーリーがあり、語り尽くせないほどたくさんのユニークなエピソードで彩られています。\n全拠点のハブストア「ポルシェスタジオ銀座」を起点として、グループ全体で次世代のプレミアムカーディーラーのニュースタンダードを確立し、これから先もさらに多くのお客さまへポルシェの魅力をひとつひとつ丁寧にお伝えしていきます。",
    'as_sub'         => "Porsche AGが定める資格認定プログラム\nZPT [ポルシェ認定テクニシャン]の比率",
    'as_title'       => '全国平均と比べ、熟練のゴールドテクニシャンが大きな割合を占める。',
    'as_national_label' => '全国 ZPT 資格取得率',
    'as_national'    => array('gold' => 16, 'silver' => 19, 'bronze' => 65),
    'as_ebi_label'   => 'EBI GROUP ZPT 資格取得率',
    'as_ebi'         => array('gold' => 29, 'silver' => 17, 'bronze' => 54),
    'as_caption'     => '※2025年時点のデータ',
    'as_desc'        => "EBI GROUP が運営する、東京ベイ辰巳 世田谷 目黒 高輪 小石川の5工場には、総勢約70名のテクニシャンが在籍しています。そのほとんどが、ポルシェテクニシャンとしての技術力を問う世界統一資格ZPTの資格を取得しており、さらにその内19名が最難関にして最高位のゴールド資格を保有しています。EV領域においては、ディーラー向けに開放されたHVE資格[ポルシェ独自の世界統一EV資格]の日本第一号取得者を輩出しました。\n2024年2月には、日本初の独立型サービスセンター「ポルシェサービスセンター東京ベイ辰巳」をOPENさせ、クラシックからレーシングマシン、最新EVに至るまで、あらゆるポルシェの整備を完璧にこなす精鋭テクニシャンが集結する最高峰の体制を整えました。\n我々は高度な技術と経験を持つテクニシャンの質と数において、全国のポルシェ正規ディーラーをリードし続けます。",
  );
}

/* ==========================================================================
 * 管理画面の入力欄（ACF）
 * ======================================================================= */
function ebi_graph_register_fields()
{
  if (!function_exists('acf_add_local_field_group')) {
    return;
  }
  $d = ebi_graph_defaults();
  $pct = function ($key, $label, $default) {
    return array(
      'key' => 'field_ebig_' . $key,
      'label' => $label,
      'name' => $key,
      'type' => 'number',
      'instructions' => '',
      'required' => 0,
      'wrapper' => array('width' => '33'),
      'default_value' => $default,
      'min' => 0,
      'max' => 100,
      'step' => 1,
      'append' => '%',
    );
  };

  acf_add_local_field_group(array(
    'key' => 'group_ebig_graph',
    'title' => 'EBI GROUP グラフ（SALES / AFTER SALES）',
    'fields' => array(
      /* ---------- SALES ---------- */
      array(
        'key' => 'field_ebig_tab_sales',
        'label' => 'SALES（販売台数）',
        'name' => '',
        'type' => 'tab',
        'placement' => 'top',
      ),
      array(
        'key' => 'field_ebig_sales_sub',
        'label' => '小見出し',
        'name' => 'ebig_sales_sub',
        'type' => 'text',
        'instructions' => '「SALES」の下の一文。',
        'default_value' => $d['sales_sub'],
      ),
      array(
        'key' => 'field_ebig_sales_rows',
        'label' => 'グラフ（年ごとの累計販売台数）',
        'name' => 'ebig_sales_rows',
        'type' => 'repeater',
        'instructions' => '古い年から順に入力してください。1行＝棒1本です。台数は数字のみ（カンマなし）。軸の目盛りは自動で決まります。<br>例：新しい年を足すときは「行を追加」、いちばん古い年を消すときはその行の「－」。',
        'min' => 0,
        'max' => 20,
        'layout' => 'table',
        'button_label' => '行を追加',
        'sub_fields' => array(
          array(
            'key' => 'field_ebig_sales_year',
            'label' => '年',
            'name' => 'year',
            'type' => 'text',
            'placeholder' => '2026',
            'maxlength' => 8,
          ),
          array(
            'key' => 'field_ebig_sales_units',
            'label' => '累計台数',
            'name' => 'units',
            'type' => 'number',
            'placeholder' => '36000',
            'min' => 0,
            'max' => 9999999,
            'step' => 1,
            'append' => '台',
          ),
        ),
      ),
      array(
        'key' => 'field_ebig_sales_box_label',
        'label' => '緑の帯の見出し',
        'name' => 'ebig_sales_box_label',
        'type' => 'text',
        'default_value' => $d['sales_box_label'],
      ),
      array(
        'key' => 'field_ebig_sales_new',
        'label' => '新車（台）',
        'name' => 'ebig_sales_new',
        'type' => 'number',
        'instructions' => '累計は「新車＋中古車」で自動計算します。',
        'wrapper' => array('width' => '50'),
        'default_value' => $d['sales_new'],
        'min' => 0,
        'step' => 1,
        'append' => '台',
      ),
      array(
        'key' => 'field_ebig_sales_used',
        'label' => '中古車（台）',
        'name' => 'ebig_sales_used',
        'type' => 'number',
        'wrapper' => array('width' => '50'),
        'default_value' => $d['sales_used'],
        'min' => 0,
        'step' => 1,
        'append' => '台',
      ),
      array(
        'key' => 'field_ebig_sales_caption',
        'label' => '注記',
        'name' => 'ebig_sales_caption',
        'type' => 'text',
        'instructions' => 'グラフの右下に小さく出る一文。',
        'default_value' => $d['sales_caption'],
      ),
      array(
        'key' => 'field_ebig_sales_desc',
        'label' => '本文',
        'name' => 'ebig_sales_desc',
        'type' => 'textarea',
        'instructions' => '改行はそのまま改行として表示されます。',
        'rows' => 6,
        'new_lines' => '',
        'default_value' => $d['sales_desc'],
      ),

      /* ---------- AFTER SALES ---------- */
      array(
        'key' => 'field_ebig_tab_as',
        'label' => 'AFTER SALES（ZPT比率）',
        'name' => '',
        'type' => 'tab',
        'placement' => 'top',
      ),
      array(
        'key' => 'field_ebig_as_sub',
        'label' => '小見出し',
        'name' => 'ebig_as_sub',
        'type' => 'textarea',
        'instructions' => '「AFTER SALES」の下の一文。改行した位置は、スマホでだけ改行されます。',
        'rows' => 2,
        'new_lines' => '',
        'default_value' => $d['as_sub'],
      ),
      array(
        'key' => 'field_ebig_as_title',
        'label' => '図の見出し',
        'name' => 'ebig_as_title',
        'type' => 'text',
        'instructions' => '図の上に赤い下線付きで出る一文。長い場合は文字が自動で小さくなります。',
        'default_value' => $d['as_title'],
      ),
      array(
        'key' => 'field_ebig_as_national_msg',
        'label' => '全国（左の小さい円すい）',
        'name' => '',
        'type' => 'message',
        'message' => 'ゴールド・シルバー・ブロンズの割合（%）。3つの合計が100にならない場合は、合計に対する比率で層の高さを描きます（表示される数字は入力のまま）。',
      ),
      $pct('ebig_as_national_gold', 'Gold', $d['as_national']['gold']),
      $pct('ebig_as_national_silver', 'Silver', $d['as_national']['silver']),
      $pct('ebig_as_national_bronze', 'Bronze', $d['as_national']['bronze']),
      array(
        'key' => 'field_ebig_as_national_label',
        'label' => '全国の円すいの下の文字',
        'name' => 'ebig_as_national_label',
        'type' => 'text',
        'default_value' => $d['as_national_label'],
      ),
      array(
        'key' => 'field_ebig_as_ebi_msg',
        'label' => 'EBI GROUP（右の大きい円すい）',
        'name' => '',
        'type' => 'message',
        'message' => 'ゴールド・シルバー・ブロンズの割合（%）。',
      ),
      $pct('ebig_as_ebi_gold', 'Gold', $d['as_ebi']['gold']),
      $pct('ebig_as_ebi_silver', 'Silver', $d['as_ebi']['silver']),
      $pct('ebig_as_ebi_bronze', 'Bronze', $d['as_ebi']['bronze']),
      array(
        'key' => 'field_ebig_as_ebi_label',
        'label' => 'EBI GROUP の円すいの下の文字',
        'name' => 'ebig_as_ebi_label',
        'type' => 'text',
        'default_value' => $d['as_ebi_label'],
      ),
      array(
        'key' => 'field_ebig_as_caption',
        'label' => '注記',
        'name' => 'ebig_as_caption',
        'type' => 'text',
        'instructions' => '図の下に小さく出る一文。',
        'default_value' => $d['as_caption'],
      ),
      array(
        'key' => 'field_ebig_as_desc',
        'label' => '本文',
        'name' => 'ebig_as_desc',
        'type' => 'textarea',
        'instructions' => '改行はそのまま改行として表示されます。',
        'rows' => 8,
        'new_lines' => '',
        'default_value' => $d['as_desc'],
      ),
    ),
    'location' => array(
      array(
        array(
          'param' => 'page_template',
          'operator' => '==',
          'value' => 'templete/templete-ebi-group.php',
        ),
      ),
    ),
    'menu_order' => 0,
    'position' => 'normal',
    'style' => 'default',
    'label_placement' => 'top',
    'instruction_placement' => 'label',
    'active' => true,
  ));
}
add_action('acf/init', 'ebi_graph_register_fields');

// 一度も保存していないページでは、グラフの行に初期値（2015〜2025年）を入れておく
// （管理画面を開いたときに空の表ではなく、今の数字が入った状態から編集できるように）
function ebi_graph_default_rows($value, $post_id, $field)
{
  if (!empty($value) || !is_numeric($post_id) || metadata_exists('post', (int) $post_id, 'ebig_sales_rows')) {
    return $value;
  }
  $rows = array();
  foreach (ebi_graph_defaults()['sales_rows'] as $r) {
    $rows[] = array(
      'field_ebig_sales_year' => $r['year'],
      'field_ebig_sales_units' => $r['units'],
    );
  }
  return $rows;
}
add_filter('acf/load_value/key=field_ebig_sales_rows', 'ebi_graph_default_rows', 20, 3);

/* ==========================================================================
 * 入力値の取得（未入力は初期値）
 * ======================================================================= */
function ebi_graph_data($post_id = null)
{
  $d = ebi_graph_defaults();
  $has_acf = function_exists('get_field');
  $get = function ($name) use ($has_acf, $post_id) {
    return $has_acf ? get_field($name, $post_id) : null;
  };
  $text = function ($name, $default) use ($get) {
    $v = $get($name);
    if (!is_string($v)) {
      return $default;
    }
    $v = trim(str_replace(array("\r\n", "\r"), "\n", $v));
    return $v === '' ? $default : $v;
  };
  $int = function ($name, $default) use ($get) {
    $v = $get($name);
    if ($v === null || $v === '' || $v === false || !is_numeric($v)) {
      return $default;
    }
    return max(0, (int) round((float) $v));
  };

  // SALES の棒（入力が1行も無いときは初期値）
  $rows = array();
  $raw = $get('ebig_sales_rows');
  if (is_array($raw)) {
    foreach ($raw as $r) {
      $year = isset($r['year']) ? trim((string) $r['year']) : '';
      $units = isset($r['units']) && is_numeric($r['units']) ? max(0, (int) round((float) $r['units'])) : null;
      if ($year === '' && $units === null) {
        continue;
      }
      $rows[] = array('year' => $year, 'units' => $units === null ? 0 : $units);
    }
  }
  if (!$rows) {
    $rows = $d['sales_rows'];
  }

  $new = $int('ebig_sales_new', $d['sales_new']);
  $used = $int('ebig_sales_used', $d['sales_used']);

  $pcts = function ($prefix, $defaults) use ($int) {
    return array(
      'gold'   => min(100, $int($prefix . '_gold', $defaults['gold'])),
      'silver' => min(100, $int($prefix . '_silver', $defaults['silver'])),
      'bronze' => min(100, $int($prefix . '_bronze', $defaults['bronze'])),
    );
  };

  return array(
    'sales_sub'       => $text('ebig_sales_sub', $d['sales_sub']),
    'sales_rows'      => $rows,
    'sales_box_label' => $text('ebig_sales_box_label', $d['sales_box_label']),
    'sales_new'       => $new,
    'sales_used'      => $used,
    'sales_total'     => $new + $used,
    'sales_caption'   => $text('ebig_sales_caption', $d['sales_caption']),
    'sales_desc'      => $text('ebig_sales_desc', $d['sales_desc']),
    'as_sub'          => $text('ebig_as_sub', $d['as_sub']),
    'as_title'        => $text('ebig_as_title', $d['as_title']),
    'as_national_label' => $text('ebig_as_national_label', $d['as_national_label']),
    'as_national'     => $pcts('ebig_as_national', $d['as_national']),
    'as_ebi_label'    => $text('ebig_as_ebi_label', $d['as_ebi_label']),
    'as_ebi'          => $pcts('ebig_as_ebi', $d['as_ebi']),
    'as_caption'      => $text('ebig_as_caption', $d['as_caption']),
    'as_desc'         => $text('ebig_as_desc', $d['as_desc']),
  );
}

/* ==========================================================================
 * 文字の出力ヘルパー
 * ======================================================================= */
// 改行 → <br>（本文用）
function ebi_graph_nl2br($text)
{
  return nl2br(esc_html($text), false);
}

// 改行 → <br class="sp">（小見出し用：スマホだけ改行）
function ebi_graph_nl2br_sp($text)
{
  return str_replace("\n", '<br class="sp">', esc_html($text));
}

// 文字幅のおおよその見積もり（全角＝1em、半角＝0.6em）
function ebi_graph_text_em($text)
{
  $em = 0;
  $len = mb_strlen($text, 'UTF-8');
  for ($i = 0; $i < $len; $i++) {
    $ch = mb_substr($text, $i, 1, 'UTF-8');
    $em += (strlen($ch) > 1) ? 1 : ($ch === ' ' ? 0.3 : 0.6);
  }
  return $em;
}

function ebi_graph_num($n)
{
  return number_format((int) $n);
}

function ebi_graph_f($n)
{
  return rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');
}

/* ==========================================================================
 * SALES：棒グラフ（PC / SP の2種類を出し分け）
 * ======================================================================= */
function ebi_graph_sales_layouts()
{
  return array(
    // PC：旧 feature_1.png（2763×1554）と同じ座標系
    'pc' => array(
      'w' => 2763, 'h' => 1554,
      'plotL' => 300, 'plotR' => 2763, 'base' => 1178, 'top' => 105,
      'barRatio' => 0.447, 'barMax' => 110,
      'axisX' => 240, 'axisFs' => 60, 'axisDy' => 17,
      'valFs' => 46, 'valGap' => 55,
      'yearFs' => 55, 'yearY' => 1275,
      'gridW' => 2, 'gridDash' => '6 6', 'baseW' => 4,
      'box' => array('y' => 1338, 'h' => 216, 'r' => 44),
      'boxLabel' => array('x' => 124, 'y' => 1462, 'fs' => 48),
      'boxRow' => array('x' => 2636, 'y' => 1474, 'anchor' => 'end', 'fsJa' => 42, 'fsNum' => 76),
    ),
    // SP：旧 feature_1_sp.png（1005×657）と同じ座標系
    'sp' => array(
      'w' => 1005, 'h' => 657,
      'plotL' => 109, 'plotR' => 1002, 'base' => 429.5, 'top' => 38,
      'barRatio' => 0.44, 'barMax' => 40,
      'axisX' => 85, 'axisFs' => 23, 'axisDy' => 8,
      'valFs' => 19, 'valGap' => 19,
      'yearFs' => 19.5, 'yearY' => 465,
      'gridW' => 1.2, 'gridDash' => '3 3', 'baseW' => 2,
      'box' => array('y' => 503, 'h' => 154, 'r' => 28),
      'boxLabel' => array('x' => 38, 'y' => 565, 'fs' => 30),
      'boxRow' => array('x' => 39, 'y' => 621, 'anchor' => 'start', 'fsJa' => 24, 'fsNum' => 38.5),
    ),
  );
}

// 目盛りの間隔を「1・2・2.5・5 × 10のn乗」から選ぶ
function ebi_graph_nice_step($raw)
{
  if ($raw <= 0) {
    return 1;
  }
  $p = pow(10, floor(log10($raw)));
  $best = $p;
  foreach (array(1, 2, 2.5, 5, 10) as $m) {
    if (abs($m * $p - $raw) < abs($best - $raw)) {
      $best = $m * $p;
    }
  }
  return $best;
}

function ebi_graph_sales_svg($data, $mode = 'pc')
{
  $L = ebi_graph_sales_layouts();
  $L = $L[$mode];
  $rows = $data['sales_rows'];
  $n = count($rows);
  $vals = array_map(function ($r) {
    return (int) $r['units'];
  }, $rows);
  $maxV = $n ? max($vals) : 0;
  $minV = $n ? min($vals) : 0;

  // 軸：最小値の少し下から始め、最大の棒が上端（top）に届く縮尺
  // （棒が1本・全部同じ値のときも目盛りが細かくなりすぎないよう、最大値の1/8以上にする）
  $step = ebi_graph_nice_step(max(1, ($maxV - $minV) / 4, $maxV / 8));
  $axisMin = max(0, floor(($minV - $step * 0.3) / $step) * $step);
  if ($axisMin >= $maxV) {
    $axisMin = max(0, $maxV - $step);
  }
  $range = max(1, $maxV - $axisMin);
  $scale = ($L['base'] - $L['top']) / $range;
  $y = function ($v) use ($L, $axisMin, $scale) {
    return $L['base'] - (max($axisMin, $v) - $axisMin) * $scale;
  };

  $pitch = $n ? ($L['plotR'] - $L['plotL']) / $n : 0;
  $barW = min($L['barMax'], $pitch * $L['barRatio']);
  // 棒が多くて間隔が狭いときは数字を小さく
  $fit = $mode === 'pc' ? 230 : 84;
  $shrink = $pitch > 0 ? min(1, $pitch / $fit) : 1;

  $o = array();
  $o[] = sprintf('<svg class="ebigroup__graph __sales __%s" viewBox="0 0 %d %d" role="img" aria-labelledby="ebigSalesTitle_%s" xmlns="http://www.w3.org/2000/svg">', $mode, $L['w'], $L['h'], $mode);
  $titleRows = array();
  foreach ($rows as $r) {
    $titleRows[] = $r['year'] . '年 ' . ebi_graph_num($r['units']) . '台';
  }
  $o[] = sprintf('<title id="ebigSalesTitle_%s">%s</title>', $mode, esc_html('EBI GROUP 累計販売台数の推移：' . implode('、', $titleRows)));

  // 目盛り線と軸の数字
  if ($n) {
    for ($g = $axisMin; $g <= $maxV + 0.001; $g += $step) {
      $gy = $y($g);
      if ($g > $axisMin) {
        $o[] = sprintf('<line class="ebigroup__graph__grid" x1="%s" y1="%s" x2="%s" y2="%s" stroke-width="%s" stroke-dasharray="%s"/>', $L['plotL'], ebi_graph_f($gy), $L['plotR'], ebi_graph_f($gy), $L['gridW'], $L['gridDash']);
      }
      $o[] = sprintf('<text class="ebigroup__graph__axis" x="%s" y="%s" font-size="%s" text-anchor="end">%s台</text>', $L['axisX'], ebi_graph_f($gy + $L['axisDy']), $L['axisFs'], ebi_graph_num($g));
    }
  }
  $o[] = sprintf('<line class="ebigroup__graph__baseline" x1="%s" y1="%s" x2="%s" y2="%s" stroke-width="%s"/>', $L['plotL'], $L['base'], $L['plotR'], $L['base'], $L['baseW']);

  // 棒・数字・年
  foreach ($rows as $i => $r) {
    $cx = $L['plotL'] + $pitch * ($i + 0.5);
    $top = $y($r['units']);
    $o[] = sprintf('<rect class="ebigroup__graph__bar" x="%s" y="%s" width="%s" height="%s"/>', ebi_graph_f($cx - $barW / 2), ebi_graph_f($top), ebi_graph_f($barW), ebi_graph_f(max(0, $L['base'] - $top - $L['baseW'] / 2)));
    $o[] = sprintf('<text class="ebigroup__graph__val" x="%s" y="%s" font-size="%s" text-anchor="middle">%s台</text>', ebi_graph_f($cx), ebi_graph_f($top - $L['valGap']), ebi_graph_f($L['valFs'] * $shrink), ebi_graph_num($r['units']));
    $o[] = sprintf('<text class="ebigroup__graph__year" x="%s" y="%s" font-size="%s" text-anchor="middle">%s</text>', ebi_graph_f($cx), $L['yearY'], ebi_graph_f($L['yearFs'] * $shrink), esc_html($r['year']));
  }

  // 緑の帯（新車・中古車・累計）
  $b = $L['box'];
  $o[] = sprintf('<rect class="ebigroup__graph__box" x="0" y="%s" width="%s" height="%s" rx="%s"/>', $b['y'], $L['w'], $b['h'], $b['r']);
  $bl = $L['boxLabel'];
  $o[] = sprintf('<text class="ebigroup__graph__boxLabel" x="%s" y="%s" font-size="%s">%s</text>', $bl['x'], $bl['y'], $bl['fs'], esc_html($data['sales_box_label']));
  $br = $L['boxRow'];
  $ja = function ($t, $dx = 0) use ($br) {
    return sprintf('<tspan class="ebigroup__graph__boxJa" font-size="%s"%s>%s</tspan>', $br['fsJa'], $dx ? ' dx="' . ebi_graph_f($dx) . '"' : '', $t);
  };
  $num = function ($v) use ($br) {
    return sprintf('<tspan class="ebigroup__graph__boxNum" font-size="%s" dx="%s">%s</tspan>', $br['fsNum'], ebi_graph_f($br['fsJa'] * 0.33), ebi_graph_num($v));
  };
  $sep = $br['fsJa'] * 0.35;
  $o[] = sprintf(
    '<text class="ebigroup__graph__boxRow" x="%s" y="%s" text-anchor="%s">%s%s%s%s%s%s%s%s%s%s%s</text>',
    $br['x'], $br['y'], $br['anchor'],
    $ja('新車'), $num($data['sales_new']), $ja('台', $sep * 0.5), $ja('/', $sep), $ja('中古車', $sep),
    $num($data['sales_used']), $ja('台', $sep * 0.5), $ja('/', $sep), $ja('累計', $sep),
    $num($data['sales_total']), $ja('台', $sep * 0.5)
  );

  $o[] = '</svg>';
  return implode("\n", $o);
}

/* ==========================================================================
 * AFTER SALES：円すい（旧 feature_2.png 1866×1176 と同じ座標系。PC/SP共通）
 * ======================================================================= */
function ebi_graph_cone_paths($id, $cx, $apexY, $H, $R, $pcts)
{
  $k = 0.28;   // 楕円のつぶれ具合（縦÷横）
  $gap = $H * 0.03; // 層と層のすき間
  $sum = $pcts['gold'] + $pcts['silver'] + $pcts['bronze'];
  if ($sum <= 0) {
    return array('svg' => '', 'mid' => array());
  }
  $r = function ($y) use ($apexY, $H, $R) {
    return max(0, ($y - $apexY) / $H * $R);
  };
  $bounds = array();
  $y = $apexY;
  foreach (array('gold', 'silver', 'bronze') as $key) {
    $h = $H * $pcts[$key] / $sum;
    $bounds[$key] = array($y, $y + $h);
    $y += $h;
  }

  $out = array();
  $mid = array();
  // 下の層から描く
  foreach (array('bronze', 'silver', 'gold') as $key) {
    list($ya, $yb) = $bounds[$key];
    if ($yb - $ya <= 0.01) {
      $mid[$key] = null;
      continue;
    }
    $isTop = ($key === 'gold') || ($key === 'silver' && $pcts['gold'] <= 0) || ($key === 'bronze' && $pcts['gold'] <= 0 && $pcts['silver'] <= 0);
    $isBottom = ($key === 'bronze') || ($key === 'silver' && $pcts['bronze'] <= 0) || ($key === 'gold' && $pcts['silver'] <= 0 && $pcts['bronze'] <= 0);
    $yb2 = $isBottom ? $yb : $yb - $gap; // 下に層があるときは少し浮かせる
    $ra = $r($ya);
    $rb = $r($yb2);
    $rxb = $rb;
    $ryb = $rb * $k;
    $d = sprintf(
      'M%s,%s L%s,%s A%s,%s 0 0 0 %s,%s L%s,%s Z',
      ebi_graph_f($cx - $ra), ebi_graph_f($ya),
      ebi_graph_f($cx - $rb), ebi_graph_f($yb2),
      ebi_graph_f($rxb), ebi_graph_f($ryb),
      ebi_graph_f($cx + $rb), ebi_graph_f($yb2),
      ebi_graph_f($cx + $ra), ebi_graph_f($ya)
    );
    $out[] = sprintf('<path d="%s" fill="url(#%s_%s)"/>', $d, $id, $key);
    if (!$isTop && $ra > 0) {
      // 上面（楕円）
      $out[] = sprintf('<ellipse class="ebigroup__graph__face __%s" cx="%s" cy="%s" rx="%s" ry="%s"/>', $key, ebi_graph_f($cx), ebi_graph_f($ya), ebi_graph_f($ra), ebi_graph_f($ra * $k));
    }
    $mid[$key] = ($ya + $yb2 + $ryb) / 2;
  }
  return array('svg' => implode("\n", $out), 'mid' => $mid);
}

function ebi_graph_zpt_svg($data)
{
  $W = 1866;
  $Hh = 1176;
  $id = 'ebigZpt';
  $o = array();
  $desc = sprintf(
    '%s：Gold %d%%、Silver %d%%、Bronze %d%%／%s：Gold %d%%、Silver %d%%、Bronze %d%%',
    $data['as_national_label'], $data['as_national']['gold'], $data['as_national']['silver'], $data['as_national']['bronze'],
    $data['as_ebi_label'], $data['as_ebi']['gold'], $data['as_ebi']['silver'], $data['as_ebi']['bronze']
  );
  $o[] = sprintf('<svg class="ebigroup__graph __zpt" viewBox="0 0 %d %d" role="img" aria-labelledby="%s_title" xmlns="http://www.w3.org/2000/svg">', $W, $Hh, $id);
  $o[] = sprintf('<title id="%s_title">%s</title>', $id, esc_html($data['as_title'] . ' ' . $desc));

  // グラデーション（左が明るく右が暗い）
  $grads = array(
    'gold' => array(array(0, '#efe3b5'), array(0.12, '#faf5d3'), array(0.25, '#faf5d3'), array(0.42, '#efe3b5'), array(0.58, '#e6d6a1'), array(0.72, '#dec98b'), array(0.86, '#d6bc75'), array(1, '#c9a854')),
    'silver' => array(array(0, '#c5c9cc'), array(0.1, '#d8d8d8'), array(0.2, '#c5c9cc'), array(0.32, '#bbbfc2'), array(0.42, '#aeb5ba'), array(0.52, '#a3adb3'), array(0.62, '#99a4ab'), array(1, '#99a4ab')),
    'bronze' => array(array(0, '#cea088'), array(0.1, '#c8977d'), array(0.2, '#bb866a'), array(0.3, '#ab7150'), array(0.4, '#a56947'), array(1, '#a56947')),
  );
  $o[] = '<defs>';
  foreach ($grads as $key => $stops) {
    $o[] = sprintf('<linearGradient id="%s_%s" x1="0" y1="0" x2="1" y2="0.18">', $id, $key);
    foreach ($stops as $s) {
      $o[] = sprintf('<stop offset="%s" stop-color="%s"/>', $s[0], $s[1]);
    }
    $o[] = '</linearGradient>';
  }
  $o[] = '</defs>';

  // 見出し（赤い下線つき）。長い場合は文字を小さく
  $title = $data['as_title'];
  $em = max(1, ebi_graph_text_em($title));
  $fs = min(52, 1760 / $em);
  $tw = $em * $fs;
  $tx = $W / 2;
  $o[] = sprintf('<text class="ebigroup__graph__title" x="%s" y="%s" font-size="%s" text-anchor="middle" textLength="%s" lengthAdjust="spacing">%s</text>', $tx, 138, ebi_graph_f($fs), ebi_graph_f($tw), esc_html($title));
  $o[] = sprintf('<rect class="ebigroup__graph__line" x="%s" y="153" width="%s" height="3"/>', ebi_graph_f($tx - $tw / 2), ebi_graph_f($tw));

  // 円すい
  $cones = array(
    'national' => array('cx' => 490, 'apex' => 362, 'H' => 440, 'R' => 205, 'side' => 'left'),
    'ebi'      => array('cx' => 1190, 'apex' => 250, 'H' => 660, 'R' => 333, 'side' => 'right'),
  );
  $labels = array(
    // 左（全国）：単語の上端y、数字の下端y、線の開始x
    'left' => array(
      'gold'   => array('wy' => 411, 'ny' => 468, 'lx' => 178, 'ly' => 401),
      'silver' => array('wy' => 558, 'ny' => 617, 'lx' => 205, 'ly' => 553),
      'bronze' => array('wy' => 715, 'ny' => 773, 'lx' => 238, 'ly' => 708),
    ),
    // 右（EBI GROUP）
    'right' => array(
      'gold'   => array('wy' => 301, 'ny' => 390, 'lx' => 1530, 'ly' => 291),
      'silver' => array('wy' => 524, 'ny' => 611, 'lx' => 1530, 'ly' => 513),
      'bronze' => array('wy' => 724, 'ny' => 807, 'lx' => 1530, 'ly' => 712),
    ),
  );
  $names = array('gold' => 'Gold', 'silver' => 'Silver', 'bronze' => 'Bronze');
  foreach ($cones as $ck => $c) {
    $p = $ck === 'national' ? $data['as_national'] : $data['as_ebi'];
    $res = ebi_graph_cone_paths($id . '_' . $ck, $c['cx'], $c['apex'], $c['H'], $c['R'], $p);
    // グラデーションIDを共通のものに
    $o[] = str_replace('url(#' . $id . '_' . $ck . '_', 'url(#' . $id . '_', $res['svg']);
    $big = $c['side'] === 'right';
    foreach ($labels[$c['side']] as $key => $lb) {
      $x = $big ? 1551 : 68;
      $o[] = sprintf('<text class="ebigroup__graph__zptName" x="%s" y="%s" font-size="%s">%s</text>', $x, $lb['wy'], $big ? 42 : 29, $names[$key]);
      $o[] = sprintf('<text class="ebigroup__graph__zptNum" x="%s" y="%s"><tspan font-size="%s">%d</tspan><tspan font-size="%s" dx="%s">%%</tspan></text>', $x, $lb['ny'], $big ? 84 : 53, $p[$key], $big ? 52 : 33, $big ? 8 : 5);
      if (!empty($res['mid'][$key])) {
        $ex = $c['cx'] + ($big ? 4 : 2);
        $ey = $res['mid'][$key];
        $hx = $big ? $lb['lx'] - 80 : $lb['lx'] + 80;
        $o[] = sprintf('<polyline class="ebigroup__graph__leader" points="%s,%s %s,%s %s,%s"/>', $lb['lx'], $lb['ly'], $hx, $lb['ly'], ebi_graph_f($ex), ebi_graph_f($ey));
      }
    }
  }

  // 円すいの下の文字
  $o[] = sprintf('<text class="ebigroup__graph__zptLabel" x="402" y="928" font-size="31" text-anchor="middle">%s</text>', esc_html($data['as_national_label']));
  $lbl = $data['as_ebi_label'];
  $em = max(1, ebi_graph_text_em($lbl));
  $fs = min(50, 860 / $em);
  $tw = $em * $fs;
  $o[] = sprintf('<text class="ebigroup__graph__zptLabel __ebi" x="1317" y="1101" font-size="%s" text-anchor="middle" textLength="%s" lengthAdjust="spacing">%s</text>', ebi_graph_f($fs), ebi_graph_f($tw), esc_html($lbl));
  $o[] = sprintf('<rect class="ebigroup__graph__line" x="%s" y="1113" width="%s" height="3"/>', ebi_graph_f(1317 - $tw / 2), ebi_graph_f($tw));

  $o[] = '</svg>';
  return implode("\n", $o);
}
