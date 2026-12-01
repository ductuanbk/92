<?php
/**
 * Plugin Name:       VHGP Landing – Vinhomes Green Paradise
 * Description:       Trang Vinhomes Green Paradise dựng sẵn HTML phía máy chủ (đọc được không cần JavaScript cho Google và các bot tìm kiếm AI), kèm số liệu bảng hàng trực tiếp. Cài đặt › VHGP Landing.
 * Version:           1.0.0
 * Author:            Á Đông Land
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * License:           Proprietary
 * Text Domain:       vhgp-landing
 *
 * Cách hoạt động: trên trang chọn (mặc định trang chủ), plugin trả thẳng file page.html (bản sao docs/vhgp/index.html)
 * thay cho giao diện theme. Các vùng <!--S:khoa-->...<!--/S:khoa--> được điền số liệu bảng hàng lấy từ dự án
 * Apps Script công khai (?api=public), lưu tạm 10 phút. Chuỗi HTML khớp từng chữ với hàm liveHtml trong page.html.
 * Tạo gói cài đặt: node tools/build-vhgp-plugin.mjs
 */

if (!defined('ABSPATH')) {
    exit;
}

define('VHGP_VER', '1.0.0');
define('VHGP_DIR', plugin_dir_path(__FILE__));
define('VHGP_URL', plugin_dir_url(__FILE__));
define('VHGP_API', 'https://script.google.com/macros/s/AKfycbwwmEKbhm_tU2C0MtddBsS-3N2tqy5aAvzKPva8_XZUc_EPODnpUXyPnhk8Ia--4B59/exec');
define('VHGP_PROJECT', 'VHCG');
define('VHGP_SOURCE_DOMAIN', 'https://vinhomesgreensparadise.vn/');

/* ============================== Cài đặt ============================== */

function vhgp_opts()
{
    return wp_parse_args(get_option('vhgp_opts', array()), array(
        'enabled' => 1,
        'page_id' => 0,
        'gtm'     => '',
        'head'    => '',
        'author_name'  => '',
        'author_title' => '',
        'author_url'   => '',
    ));
}

function vhgp_sanitize($in)
{
    $in  = is_array($in) ? $in : array();
    $gtm = strtoupper(trim((string) ($in['gtm'] ?? '')));
    $head = (string) ($in['head'] ?? '');
    return array(
        'enabled' => empty($in['enabled']) ? 0 : 1,
        'page_id' => absint($in['page_id'] ?? 0),
        'gtm'     => preg_match('/^GTM-[A-Z0-9]{4,12}$/', $gtm) ? $gtm : '',
        // Mã chèn vào <head> (Search Console, Facebook Pixel...). Chỉ quản trị viên có quyền unfiltered_html được lưu script.
        'head'    => current_user_can('unfiltered_html') ? $head : wp_kses_post($head),
        'author_name'  => sanitize_text_field($in['author_name'] ?? ''),
        'author_title' => sanitize_text_field($in['author_title'] ?? ''),
        'author_url'   => esc_url_raw($in['author_url'] ?? ''),
    );
}

add_action('admin_init', function () {
    register_setting('vhgp', 'vhgp_opts', array('sanitize_callback' => 'vhgp_sanitize', 'default' => array()));
    if (isset($_POST['vhgp_refresh']) && current_user_can('manage_options') && check_admin_referer('vhgp_refresh')) {
        delete_transient('vhgp_live');
        vhgp_live();
        add_settings_error('vhgp_opts', 'vhgp_refreshed', 'Đã tải lại số liệu bảng hàng.', 'updated');
    }
});

add_action('admin_menu', function () {
    add_options_page('VHGP Landing', 'VHGP Landing', 'manage_options', 'vhgp-landing', 'vhgp_settings_page');
});

add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {
    array_unshift($links, '<a href="' . esc_url(admin_url('options-general.php?page=vhgp-landing')) . '">Cài đặt</a>');
    return $links;
});

function vhgp_settings_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $o    = vhgp_opts();
    $live = get_option('vhgp_live_last');
    $url  = vhgp_target_url();
    echo '<div class="wrap"><h1>VHGP Landing: Vinhomes Green Paradise</h1>';
    settings_errors('vhgp_opts');
    echo '<form method="post" action="options.php">';
    settings_fields('vhgp');
    echo '<table class="form-table" role="presentation">';
    echo '<tr><th scope="row">Bật trang</th><td><label><input type="checkbox" name="vhgp_opts[enabled]" value="1" ' . checked(1, $o['enabled'], false) . '> Thay giao diện theme bằng trang Vinhomes Green Paradise</label></td></tr>';
    echo '<tr><th scope="row">Hiển thị trên</th><td>';
    wp_dropdown_pages(array('name' => 'vhgp_opts[page_id]', 'selected' => $o['page_id'], 'show_option_none' => 'Trang chủ của website', 'option_none_value' => 0));
    echo '<p class="description">Nội dung WordPress của trang đó không hiện nữa. Quản trị viên thêm <code>?vhgp_off=1</code> vào địa chỉ để xem bản theme cũ.</p></td></tr>';
    echo '<tr><th scope="row">Google Tag Manager</th><td><input type="text" class="regular-text" name="vhgp_opts[gtm]" value="' . esc_attr($o['gtm']) . '" placeholder="GTM-XXXXXXX"><p class="description">Trang không chạy mã &lt;head&gt; của theme và plugin khác, nên GA4, Pixel... cần gắn qua GTM hoặc ô dưới.</p></td></tr>';
    echo '<tr><th scope="row">Mã thêm vào &lt;head&gt;</th><td><textarea name="vhgp_opts[head]" rows="5" class="large-text code">' . esc_textarea($o['head']) . '</textarea><p class="description">Ví dụ thẻ xác minh Google Search Console, Bing Webmaster Tools.</p></td></tr>';
    echo '<tr><th scope="row">Người phụ trách nội dung</th><td><input type="text" class="regular-text" name="vhgp_opts[author_name]" value="' . esc_attr($o['author_name']) . '" placeholder="Họ tên"> <input type="text" class="regular-text" name="vhgp_opts[author_title]" value="' . esc_attr($o['author_title']) . '" placeholder="Chức danh"><br><input type="url" class="large-text" name="vhgp_opts[author_url]" value="' . esc_attr($o['author_url']) . '" placeholder="Link trang giới thiệu người này (adongland.vn hoặc LinkedIn)"><p class="description">Hiện dưới phần hỏi đáp và khai báo trong dữ liệu cấu trúc (E-E-A-T). Chỉ điền người thật đã đồng ý đứng tên. Để trống thì chỉ ghi Á Đông Land.</p></td></tr>';
    echo '</table>';
    submit_button('Lưu cài đặt');
    echo '</form><hr>';
    echo '<h2>Số liệu bảng hàng dựng sẵn</h2><p>';
    if ($live && !empty($live['at'])) {
        echo 'Lần lấy gần nhất: <b>' . esc_html(vhgp_time($live['at'], 'H:i d/m/Y')) . '</b>, ' . (int) $live['avail'] . ' căn còn hàng / ' . (int) $live['total'] . ' căn. Tự làm mới mỗi 10 phút.';
    } else {
        echo 'Chưa lấy được số liệu. Trang vẫn hiển thị; bảng hàng tải trong trình duyệt.';
    }
    echo '</p><form method="post">';
    wp_nonce_field('vhgp_refresh');
    echo '<input type="hidden" name="vhgp_refresh" value="1">';
    submit_button('Tải lại số liệu ngay', 'secondary', 'submit', false);
    echo ' <a class="button" href="' . esc_url($url) . '" target="_blank" rel="noopener">Xem trang</a></form>';
    echo '<h2>Kiểm tra robots.txt cho bot tìm kiếm</h2>' . vhgp_robots_report();
    echo '</div>';
}

/* ============================== Kiểm tra robots.txt ============================== */

/** Trả bảng cho biết từng bot có bị chặn đọc trang không (đọc robots.txt thật của website, gồm cả dòng Cloudflare chèn). */
function vhgp_robots_report()
{
    $r = wp_remote_get(home_url('/robots.txt'), array('timeout' => 8));
    if (is_wp_error($r) || wp_remote_retrieve_response_code($r) !== 200) {
        return '<p>Không đọc được robots.txt.</p>';
    }
    $groups = vhgp_robots_parse(wp_remote_retrieve_body($r));
    $path   = wp_parse_url(vhgp_target_url(), PHP_URL_PATH) ?: '/';
    $bots   = array(
        'Googlebot'        => 'Google Search, AI Overviews, AI Mode',
        'Bingbot'          => 'Bing, Copilot',
        'OAI-SearchBot'    => 'ChatGPT Search',
        'Claude-SearchBot' => 'Claude',
        'PerplexityBot'    => 'Perplexity',
        'Google-Extended'  => 'Gemini huấn luyện, không ảnh hưởng AI Overviews',
        'GPTBot'           => 'OpenAI huấn luyện, không ảnh hưởng ChatGPT Search',
    );
    $out = '<table class="widefat striped" style="max-width:720px"><thead><tr><th>Bot</th><th>Dùng cho</th><th>Trang này</th></tr></thead><tbody>';
    foreach ($bots as $bot => $use) {
        $ok   = vhgp_robots_allowed($groups, $bot, $path);
        $out .= '<tr><td><code>' . esc_html($bot) . '</code></td><td>' . esc_html($use) . '</td><td>' . ($ok ? '<b style="color:#1d7a4e">Được đọc</b>' : '<b style="color:#b32d2e">Bị chặn</b>') . '</td></tr>';
    }
    return $out . '</tbody></table><p class="description">Bot tìm kiếm (3 dòng đầu sau Bingbot) bị chặn thì trang không xuất hiện trong câu trả lời của nền tảng đó. Cloudflare có thể tự chèn dòng chặn bot AI vào robots.txt.</p>';
}

function vhgp_robots_parse($txt)
{
    $groups = array();
    $cur    = null;
    $lastUa = false;
    foreach (preg_split('/\r\n|\r|\n/', (string) $txt) as $line) {
        $line = trim(preg_replace('/#.*/', '', $line));
        if ($line === '' || strpos($line, ':') === false) {
            continue;
        }
        list($k, $v) = array_map('trim', explode(':', $line, 2));
        $k = strtolower($k);
        if ($k === 'user-agent') {
            if (!$lastUa) {
                $groups[] = array('ua' => array(), 'rules' => array());
                $cur = count($groups) - 1;
            }
            $groups[$cur]['ua'][] = strtolower($v);
            $lastUa = true;
        } elseif (($k === 'allow' || $k === 'disallow') && $cur !== null) {
            $groups[$cur]['rules'][] = array($k, $v);
            $lastUa = false;
        } else {
            $lastUa = false;
        }
    }
    return $groups;
}

function vhgp_robots_allowed($groups, $bot, $path)
{
    $bot = strtolower($bot);
    $pick = array();
    foreach ($groups as $g) {
        if (in_array($bot, $g['ua'], true)) {
            $pick = array_merge($pick, $g['rules']);
        }
    }
    if (!$pick) {
        foreach ($groups as $g) {
            if (in_array('*', $g['ua'], true)) {
                $pick = array_merge($pick, $g['rules']);
            }
        }
    }
    $best = -1;
    $allow = true;
    foreach ($pick as $rule) {
        list($type, $pat) = $rule;
        if ($pat === '') {
            continue;
        }
        $re = '#^' . str_replace(array('\*', '\$'), array('.*', '$'), preg_quote($pat, '#')) . '#';
        if (!preg_match($re, $path)) {
            continue;
        }
        // Quy tắc dài nhất thắng; dài bằng nhau thì Allow thắng (theo chuẩn robots.txt của Google).
        $len = strlen($pat);
        if ($len > $best) {
            $best  = $len;
            $allow = ($type === 'allow');
        } elseif ($len === $best && $type === 'allow') {
            $allow = true;
        }
    }
    return $allow;
}

/* ============================== Số liệu bảng hàng ============================== */

function vhgp_time($ts, $fmt)
{
    $d = new DateTime('@' . (int) $ts);
    $d->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'));
    return $d->format($fmt);
}

function vhgp_num($n, $d = 0)
{
    return number_format((float) $n, $d, ',', '.');
}

function vhgp_ty($v)
{
    return vhgp_num($v / 1e9, $v >= 1e11 ? 0 : 1) . ' tỷ';
}

function vhgp_m2($v)
{
    $v = (float) $v;
    return vhgp_num($v, fmod($v, 1.0) != 0.0 ? 1 : 0);
}

function vhgp_norm_type($t)
{
    $s = mb_strtolower((string) $t, 'UTF-8');
    if (preg_match('/sl|song/u', $s)) {
        return 'sl';
    }
    if (preg_match('/đl|đơn|don|dl/u', $s)) {
        return 'dl';
    }
    if (preg_match('/sh|shop/u', $s)) {
        return 'sh';
    }
    return 'lk';
}

function vhgp_norm_zone($z)
{
    $s = str_replace('đ', 'd', remove_accents(mb_strtolower((string) $z, 'UTF-8')));
    if (preg_match('/tien|haven/', $s)) {
        return 'haven';
    }
    if (preg_match('/ngoc|green/', $s)) {
        return 'green';
    }
    if (preg_match('/dao|island|mat troi/', $s)) {
        return 'island';
    }
    if (preg_match('/danh vong|paradise/', $s)) {
        return 'paradise';
    }
    return '';
}

function vhgp_zone_name($z)
{
    return mb_convert_case(mb_strtolower((string) $z, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
}

/** Tính số liệu giống hệt loadLive trong page.html. */
function vhgp_compute($d)
{
    if (!is_array($d) || empty($d['ok']) || empty($d['projects'])) {
        return null;
    }
    $proj = null;
    foreach ($d['projects'] as $p) {
        if (($p['id'] ?? '') === VHGP_PROJECT) {
            $proj = $p;
        }
    }
    if (!$proj) {
        return null;
    }
    $keep  = array('code', 'zone', 'type', 'land', 'build', 'price', 'status', 'handover');
    $open  = array();
    $avail = 0;
    $minBy = array();
    $zones = array();
    $per   = array();
    $cheap = null;
    foreach ((array) $proj['units'] as $u) {
        $u = array_intersect_key((array) $u, array_flip($keep));
        $st = (string) ($u['status'] ?? '');
        if (mb_stripos($st, 'còn', 0, 'UTF-8') !== false) {
            $avail++;
        }
        if ($st === 'Đã bán') {
            continue;
        }
        $open[] = $u;
        $z = vhgp_norm_zone($u['zone'] ?? '');
        if ($z) {
            $zones[$z] = ($zones[$z] ?? 0) + 1;
        }
        $pr = (float) ($u['price'] ?? 0);
        if ($pr > 0) {
            $k = vhgp_norm_type($u['type'] ?? '');
            if (!isset($minBy[$k]) || $pr < $minBy[$k]['price']) {
                $minBy[$k] = $u;
            }
            if (!$cheap || $pr < $cheap['price']) {
                $cheap = $u;
            }
            if (!empty($u['land']) && $u['land'] > 0) {
                $per[] = $pr / $u['land'];
            }
        }
    }
    sort($per);
    $at = strtotime((string) ($d['updatedAt'] ?? '')) ?: time();
    return array(
        'total'  => count($open),
        'avail'  => $avail,
        'min'    => $cheap ? (float) $cheap['price'] : 0,
        'cheap'  => $cheap,
        'minBy'  => $minBy,
        'zones'  => $zones,
        'median' => $per ? $per[intdiv(count($per), 2)] : 0,
        'at'     => $at,
        'units'  => $open,
    );
}

/** Số liệu đã tính, lưu tạm 10 phút; lỗi thì dùng lần lấy được gần nhất. */
function vhgp_live()
{
    $c = get_transient('vhgp_live');
    if ($c !== false) {
        return $c ?: null;
    }
    $L = null;
    $r = wp_remote_get(add_query_arg('api', 'public', VHGP_API), array('timeout' => 8, 'redirection' => 5));
    if (!is_wp_error($r) && wp_remote_retrieve_response_code($r) === 200) {
        $L = vhgp_compute(json_decode(wp_remote_retrieve_body($r), true));
    }
    if ($L) {
        set_transient('vhgp_live', $L, 10 * MINUTE_IN_SECONDS);
        update_option('vhgp_live_last', $L, false);
    } else {
        $L = get_option('vhgp_live_last') ?: null;
        set_transient('vhgp_live', $L ?: 0, 2 * MINUTE_IN_SECONDS);
    }
    return $L;
}

/** Các khối HTML điền vào <!--S:khoa-->. Khớp từng chữ với liveHtml() trong page.html. */
function vhgp_live_html($L)
{
    $t  = vhgp_time($L['at'], 'H:i');
    $dt = vhgp_time($L['at'], 'd/m/Y');
    $dm = substr($dt, 0, 5);
    $c  = $L['cheap'];
    $o  = array();
    $o['live'] = '<div class="live" id="heroLive"><i></i><span>' . $L['avail'] . ' căn còn hàng trên bảng hàng · cập nhật ' . $t . '</span></div>';
    $o['kpis'] = '<div class="kpi"><span>Căn còn hàng</span><b>' . $L['avail'] . '<small>/ ' . $L['total'] . ' căn</small></b></div>' .
        '<div class="kpi"><span>Giá từ</span><b>' . vhgp_num($L['min'] / 1e9, 1) . '<small>tỷ</small></b></div>' .
        '<div class="kpi"><span>Đơn giá trung vị</span><b>' . vhgp_num($L['median'] / 1e6) . '<small>tr/m² đất</small></b></div>' .
        '<div class="kpi"><span>Cập nhật lúc</span><b>' . $t . '<small>' . $dm . '</small></b></div>';
    if ($c) {
        $land = !empty($c['land']) ? (float) $c['land'] : 0;
        $o['invans'] = 'Theo bảng hàng Á Đông Land cập nhật lúc ' . $t . ' ngày ' . $dt . ', Vinhomes Green Paradise có <b>' . $L['avail'] . ' căn còn hàng</b> trong ' . $L['total'] . ' căn đang chào. Giá niêm yết thấp nhất <b>' . vhgp_ty($c['price']) . '</b> (căn ' . esc_html($c['code']) . ($land ? ', ' . vhgp_m2($land) . ' m² đất' : '') . '), đơn giá trung vị khoảng ' . vhgp_num($L['median'] / 1e6) . ' triệu/m² đất.';
        $o['factprice'] = 'Từ ' . vhgp_ty($c['price']) . ' theo bảng hàng Á Đông Land (' . $t . ' ngày ' . $dt . '). Nhà phố Vịnh Tiên 75–100 m² khoảng 12,8–19,9 tỷ đồng/căn (Vinhomes Market, 23/07/2026).';
        $o['faqprice'] = 'Theo bảng hàng Á Đông Land lúc ' . $t . ' ngày ' . $dt . ', căn có giá niêm yết thấp nhất là ' . esc_html($c['code']) . ($land ? ' (' . vhgp_m2($land) . ' m² đất' . (!empty($c['zone']) ? ', ' . esc_html(vhgp_zone_name($c['zone'])) : '') . ')' : '') . ', giá ' . vhgp_ty($c['price']) . ', gồm VAT và kinh phí bảo trì.';
    }
    foreach (array('lk', 'sh', 'sl', 'dl') as $k) {
        if (empty($L['minBy'][$k])) {
            continue;
        }
        $u = $L['minBy'][$k];
        $o['pp-' . $k] = '<span>Giá từ, theo bảng hàng</span><b>' . vhgp_ty($u['price']) . '</b><small>Căn ' . esc_html($u['code']) . (!empty($u['land']) ? ', ' . vhgp_m2($u['land']) . ' m² đất' : '') . '. Bảng hàng cập nhật ' . $t . ' ' . $dm . '.' . ($k === 'lk' ? ' Dải công bố tại Vịnh Tiên 12,8–19,9 tỷ (Vinhomes Market, 23/07/2026).' : '') . '</small>';
    }
    foreach ($L['zones'] as $z => $n) {
        $o['zc-' . $z] = $n . ' căn đang mở';
    }
    $o['upd']   = $t . ' ' . $dt;
    $o['month'] = 'tháng ' . substr($dt, 3);
    $o['stats'] = vhgp_stats_html($L, $t, $dt);
    $o['table'] = vhgp_table_html($L, $t, $dt);
    return $o;
}

function vhgp_ty_n($v)
{
    return vhgp_num($v / 1e9, $v >= 1e11 ? 0 : 1);
}

function vhgp_range($a, $b, $unit)
{
    return $a === $b ? $a . $unit : $a . ' – ' . $b . $unit;
}

function vhgp_median($arr)
{
    sort($arr);
    return $arr ? $arr[intdiv(count($arr), 2)] : 0;
}

/** Phân tích quỹ căn theo loại hình và phân khu. Khớp từng chữ với statsHtml() trong page.html. */
function vhgp_stats_html($L, $t, $dt)
{
    $types = array('lk' => 'Nhà phố liền kề', 'sh' => 'Shophouse', 'sl' => 'Biệt thự song lập', 'dl' => 'Biệt thự đơn lập');
    $zn    = array('haven' => 'Vịnh Tiên (The Haven Bay)', 'green' => 'Vịnh Ngọc (The Green Bay)', 'island' => 'Đảo Mặt Trời (The Grand Island)', 'paradise' => 'Mũi Danh Vọng (The Paradise)');
    $g = array();
    $z = array();
    $lands = array();
    foreach ($L['units'] as $u) {
        $k  = vhgp_norm_type($u['type'] ?? '');
        $zk = vhgp_norm_zone($u['zone'] ?? '');
        $pr = (float) ($u['price'] ?? 0) > 0 ? (float) $u['price'] : 0;
        $ld = (float) ($u['land'] ?? 0) > 0 ? (float) $u['land'] : 0;
        if (!isset($g[$k])) {
            $g[$k] = array('n' => 0, 'lands' => array(), 'prices' => array(), 'per' => array());
        }
        $g[$k]['n']++;
        if ($ld) {
            $g[$k]['lands'][] = $ld;
            $lk = (string) $ld;
            $lands[$lk] = ($lands[$lk] ?? 0) + 1;
        }
        if ($pr) {
            $g[$k]['prices'][] = $pr;
            if ($ld) {
                $g[$k]['per'][] = $pr / $ld;
            }
        }
        if ($zk) {
            if (!isset($z[$zk])) {
                $z[$zk] = array('n' => 0, 'min' => 0);
            }
            $z[$zk]['n']++;
            if ($pr && (!$z[$zk]['min'] || $pr < $z[$zk]['min'])) {
                $z[$zk]['min'] = $pr;
            }
        }
    }
    $parts = array();
    $rows = '';
    $zrows = '';
    foreach ($types as $k => $name) {
        if (empty($g[$k])) {
            continue;
        }
        $a = $g[$k];
        $parts[] = $a['n'] . ' ' . mb_strtolower($name, 'UTF-8');
        $rows .= '<tr><td>' . $name . '</td><td class="n">' . $a['n'] . '</td><td class="n">' . ($a['lands'] ? vhgp_range(vhgp_m2(min($a['lands'])), vhgp_m2(max($a['lands'])), ' m²') : '') . '</td><td class="n">' .
            ($a['prices'] ? vhgp_range(vhgp_ty_n(min($a['prices'])), vhgp_ty_n(max($a['prices'])), ' tỷ') : 'Liên hệ') . '</td><td class="n">' . ($a['per'] ? vhgp_num(vhgp_median($a['per']) / 1e6) . ' tr/m²' : '') . '</td></tr>';
    }
    foreach ($zn as $k => $name) {
        if (!empty($z[$k])) {
            $zrows .= '<tr><td>' . $name . '</td><td class="n">' . $z[$k]['n'] . '</td><td class="n">' . ($z[$k]['min'] ? vhgp_ty($z[$k]['min']) : 'Liên hệ') . '</td></tr>';
        }
    }
    $mode = 0;
    $modeN = 0;
    foreach ($lands as $k => $n) {
        $v = (float) $k;
        if ($n > $modeN || ($n === $modeN && $v < $mode)) {
            $mode = $v;
            $modeN = $n;
        }
    }
    return '<p class="answer">Lúc ' . $t . ' ngày ' . $dt . ', bảng hàng Á Đông Land có ' . $L['total'] . ' căn Vinhomes Green Paradise đang chào: ' . implode(', ', $parts) . '.' .
        ($modeN ? ' Diện tích đất phổ biến nhất là ' . vhgp_m2($mode) . ' m² (' . $modeN . ' căn).' : '') . '</p>' .
        '<div class="grid"><div class="tw"><table><caption>Theo loại hình</caption><thead><tr><th>Loại hình</th><th>Số căn</th><th>DT đất</th><th>Giá niêm yết</th><th>Đơn giá trung vị</th></tr></thead><tbody>' . $rows . '</tbody></table></div>' .
        '<div class="tw"><table><caption>Theo phân khu</caption><thead><tr><th>Phân khu</th><th>Số căn</th><th>Giá từ</th></tr></thead><tbody>' . $zrows . '</tbody></table></div></div>' .
        '<p class="note">Tổng hợp từ ' . $L['total'] . ' căn đang chào (gồm căn đang giữ chỗ) trên bảng hàng Á Đông Land lúc ' . $t . ' ngày ' . $dt . '. Giá niêm yết gồm VAT và kinh phí bảo trì; đơn giá trung vị tính trên diện tích đất. Số liệu phản ánh quỹ căn đang chào, không phải toàn bộ dự án.</p>';
}

/** Bảng hàng dạng HTML thường: bot không chạy JavaScript vẫn đọc được giá từng căn. Khối bảng hàng tương tác che bảng này khi tải xong. */
function vhgp_table_html($L, $t, $dt)
{
    $units = $L['units'];
    usort($units, function ($a, $b) {
        $pa = (float) ($a['price'] ?? 0) ?: INF;
        $pb = (float) ($b['price'] ?? 0) ?: INF;
        return $pa <=> $pb;
    });
    $rows = '';
    foreach (array_slice($units, 0, 400) as $u) {
        $rows .= '<tr><td>' . esc_html($u['code'] ?? '') . '</td><td>' . esc_html(vhgp_zone_name($u['zone'] ?? '')) . '</td><td>' . esc_html($u['type'] ?? '') . '</td>' .
            '<td class="n">' . (!empty($u['land']) ? vhgp_m2($u['land']) . ' m²' : '') . '</td><td class="n">' . (!empty($u['build']) ? vhgp_m2($u['build']) . ' m²' : '') . '</td>' .
            '<td class="n">' . (!empty($u['price']) ? vhgp_ty($u['price']) : 'Liên hệ') . '</td><td>' . esc_html($u['status'] ?? '') . '</td></tr>';
    }
    return '<div class="ssr"><h3>Bảng hàng Vinhomes Green Paradise, cập nhật ' . $t . ' ngày ' . $dt . '</h3><div class="tw"><table><thead><tr><th>Mã căn</th><th>Phân khu</th><th>Loại hình</th><th>DT đất</th><th>DT xây dựng</th><th>Giá niêm yết</th><th>Tình trạng</th></tr></thead><tbody>' .
        $rows . '</tbody></table></div><p class="note">Giá niêm yết gồm VAT và kinh phí bảo trì, theo bảng hàng Á Đông Land. Bảng tương tác có bộ lọc và phiếu tính giá tải ngay sau đây.</p></div>';
}

/* ============================== Trả trang ============================== */

function vhgp_target_url()
{
    $o = vhgp_opts();
    return $o['page_id'] ? get_permalink($o['page_id']) : home_url('/');
}

function vhgp_is_target()
{
    $o = vhgp_opts();
    if (!$o['enabled']) {
        return false;
    }
    return $o['page_id'] ? is_page($o['page_id']) : is_front_page();
}

add_action('template_redirect', 'vhgp_render', 0);

function vhgp_render()
{
    if (is_admin() || is_feed() || is_robots() || is_trackback() || !vhgp_is_target()) {
        return;
    }
    if (isset($_GET['vhgp_off']) && current_user_can('manage_options')) {
        return;
    }
    $file = VHGP_DIR . 'page.html';
    if (!is_readable($file)) {
        return;
    }
    $html = (string) file_get_contents($file);
    $o    = vhgp_opts();
    $home = trailingslashit(home_url('/'));
    $canonical = vhgp_target_url();
    $assets = VHGP_URL . 'assets/';

    // Đường dẫn ảnh, font và mã bảng hàng về thư mục plugin (ảnh nằm trên chính tên miền, tốt cho Google Hình ảnh).
    $html = preg_replace('#(["\'(\s,])(img|fonts)/#', '$1' . $assets . '$2/', $html);
    $html = str_replace("'../embed.js'", "'" . $assets . 'embed.js?v=' . VHGP_VER . "'", $html);
    // Tên miền: trang mẫu ghi vinhomesgreensparadise.vn; đổi theo website đang chạy.
    $html = str_replace(VHGP_SOURCE_DOMAIN, $home, $html);
    // Chính sách bảo mật: dùng trang Quyền riêng tư của chính website nếu đã đặt (Cài đặt › Quyền riêng tư).
    $privacy = function_exists('get_privacy_policy_url') ? get_privacy_policy_url() : '';
    if ($privacy) {
        $html = str_replace('https://adongland.vn/chinh-sach-bao-mat/" target="_blank" rel="noopener"', esc_url($privacy) . '"', $html);
    }
    $html = str_replace('<link rel="canonical" href="' . $home . '">', '<link rel="canonical" href="' . esc_url($canonical) . '">', $html);
    $html = str_replace('<meta property="og:url" content="' . $home . '">', '<meta property="og:url" content="' . esc_url($canonical) . '">', $html);

    $L = vhgp_live();
    if ($L) {
        $blocks = vhgp_live_html($L);
        $html = preg_replace_callback('#<!--S:([\w-]+)-->(.*?)<!--/S:\1-->#s', function ($m) use ($blocks) {
            return isset($blocks[$m[1]]) ? $blocks[$m[1]] : $m[0];
        }, $html);
        $html = str_replace('"primaryImageOfPage":', '"dateModified":"' . vhgp_time($L['at'], 'c') . '","primaryImageOfPage":', $html);
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $L['at']) . ' GMT');
    }

    if ($o['author_name']) {
        $who  = $o['author_url'] ? '<a href="' . esc_url($o['author_url']) . '">' . esc_html($o['author_name']) . '</a>' : esc_html($o['author_name']);
        $html = preg_replace('#<!--S:author-->.*?<!--/S:author-->#s', '<span>Phụ trách nội dung: <b>' . $who . '</b>' . ($o['author_title'] ? ', ' . esc_html($o['author_title']) : '') . '</span>', $html, 1);
        $person = array('@type' => 'Person', 'name' => $o['author_name'], 'worksFor' => array('@id' => $home . '#org'));
        if ($o['author_title']) {
            $person['jobTitle'] = $o['author_title'];
        }
        if ($o['author_url']) {
            $person['url'] = $o['author_url'];
        }
        $html = str_replace('"primaryImageOfPage":', '"author":' . wp_json_encode($person, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ',"primaryImageOfPage":', $html);
    }

    $head = '';
    $body = '';
    if ($o['gtm']) {
        $id = esc_js($o['gtm']);
        $head .= "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','" . $id . "');</script>\n";
        $body .= '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . esc_attr($o['gtm']) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n";
    }
    if ($o['head']) {
        $head .= $o['head'] . "\n";
    }
    if ($head) {
        $html = preg_replace('#</head>#', $head . '</head>', $html, 1);
    }
    if ($body) {
        $html = preg_replace('#<body([^>]*)>#', '<body$1>' . "\n" . $body, $html, 1);
    }

    status_header(200);
    header('Content-Type: text/html; charset=UTF-8');
    echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- trang dựng sẵn của plugin, số liệu đã escape trong vhgp_live_html.
    exit;
}

/* Xóa dữ liệu tạm khi gỡ plugin. */
register_deactivation_hook(__FILE__, function () {
    delete_transient('vhgp_live');
});
