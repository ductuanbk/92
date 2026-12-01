<?php
/**
 * Plugin Name:       ADL Home – Trang chủ Á Đông Land
 * Description:       Trang chủ adongland.vn mới, dựng sẵn HTML phía máy chủ: la bàn chọn dự án, 12 dự án, số liệu bảng hàng trực tiếp, bài phân tích mới nhất, form tư vấn. Cài đặt › ADL Home.
 * Version:           1.0.0
 * Author:            Á Đông Land
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * License:           Proprietary
 *
 * Trang lấy từ page.html (bản sao docs/adl/index.html). Vùng <!--S:khoa-->...<!--/S:khoa--> được điền:
 * số liệu bảng hàng (?api=public của Apps Script công khai, lưu tạm 10 phút) và 5 bài viết mới nhất.
 * Chuỗi HTML khớp từng chữ với hàm liveHtml() trong page.html để trang không nhảy khi JavaScript cập nhật.
 * Tạo gói: python3 tools/adl-home/build.py rồi node tools/build-adl-home-plugin.mjs
 */

if (!defined('ABSPATH')) {
    exit;
}

define('ADLH_VER', '1.0.0');
define('ADLH_DIR', plugin_dir_path(__FILE__));
define('ADLH_URL', plugin_dir_url(__FILE__));
define('ADLH_API', 'https://script.google.com/macros/s/AKfycbwwmEKbhm_tU2C0MtddBsS-3N2tqy5aAvzKPva8_XZUc_EPODnpUXyPnhk8Ia--4B59/exec');

function adlh_opts()
{
    return wp_parse_args(get_option('adlh_opts', array()), array('enabled' => 0, 'page_id' => 0, 'gtm' => '', 'head' => ''));
}

function adlh_sanitize($in)
{
    $in  = is_array($in) ? $in : array();
    $gtm = strtoupper(trim((string) ($in['gtm'] ?? '')));
    $head = (string) ($in['head'] ?? '');
    return array(
        'enabled' => empty($in['enabled']) ? 0 : 1,
        'page_id' => absint($in['page_id'] ?? 0),
        'gtm'     => preg_match('/^GTM-[A-Z0-9]{4,12}$/', $gtm) ? $gtm : '',
        'head'    => current_user_can('unfiltered_html') ? $head : wp_kses_post($head),
    );
}

add_action('admin_init', function () {
    register_setting('adlh', 'adlh_opts', array('sanitize_callback' => 'adlh_sanitize', 'default' => array()));
    if (isset($_POST['adlh_refresh']) && current_user_can('manage_options') && check_admin_referer('adlh_refresh')) {
        delete_transient('adlh_live');
        adlh_live();
        add_settings_error('adlh_opts', 'adlh_refreshed', 'Đã tải lại số liệu bảng hàng.', 'updated');
    }
});

add_action('admin_menu', function () {
    add_options_page('ADL Home', 'ADL Home', 'manage_options', 'adl-home', 'adlh_settings_page');
});

add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {
    array_unshift($links, '<a href="' . esc_url(admin_url('options-general.php?page=adl-home')) . '">Cài đặt</a>');
    return $links;
});

function adlh_settings_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $o = adlh_opts();
    $preview = add_query_arg('adlh_preview', '1', adlh_target_url());
    echo '<div class="wrap"><h1>ADL Home: trang chủ Á Đông Land</h1>';
    settings_errors('adlh_opts');
    echo '<p>Xem thử trước khi bật (chỉ quản trị viên thấy): <a href="' . esc_url($preview) . '" target="_blank" rel="noopener">' . esc_html($preview) . '</a></p>';
    echo '<form method="post" action="options.php">';
    settings_fields('adlh');
    echo '<table class="form-table" role="presentation">';
    echo '<tr><th scope="row">Bật trang chủ mới</th><td><label><input type="checkbox" name="adlh_opts[enabled]" value="1" ' . checked(1, $o['enabled'], false) . '> Thay giao diện theme bằng trang chủ mới</label><p class="description">Mặc định tắt. Xem thử bằng link trên, ưng rồi mới bật. Tắt là trang về như cũ.</p></td></tr>';
    echo '<tr><th scope="row">Hiển thị trên</th><td>';
    wp_dropdown_pages(array('name' => 'adlh_opts[page_id]', 'selected' => $o['page_id'], 'show_option_none' => 'Trang chủ của website', 'option_none_value' => 0));
    echo '</td></tr>';
    echo '<tr><th scope="row">Google Tag Manager</th><td><input type="text" class="regular-text" name="adlh_opts[gtm]" value="' . esc_attr($o['gtm']) . '" placeholder="GTM-XXXXXXX"><p class="description">Trang không chạy &lt;head&gt; của theme và plugin khác (Site Kit, Pixel...). Gắn đo lường qua GTM hoặc ô dưới.</p></td></tr>';
    echo '<tr><th scope="row">Mã thêm vào &lt;head&gt;</th><td><textarea name="adlh_opts[head]" rows="5" class="large-text code">' . esc_textarea($o['head']) . '</textarea></td></tr>';
    echo '</table>';
    submit_button('Lưu cài đặt');
    echo '</form><hr><h2>Số liệu bảng hàng</h2>';
    $live = get_option('adlh_live_last');
    echo '<p>' . ($live && !empty($live['at']) ? 'Lần lấy gần nhất: <b>' . esc_html(adlh_time($live['at'], 'H:i d/m/Y')) . '</b>. Tự làm mới mỗi 10 phút.' : 'Chưa lấy được số liệu. Trang vẫn hiển thị; số liệu tải trong trình duyệt.') . '</p>';
    echo '<form method="post">';
    wp_nonce_field('adlh_refresh');
    echo '<input type="hidden" name="adlh_refresh" value="1">';
    submit_button('Tải lại số liệu ngay', 'secondary', 'submit', false);
    echo '</form></div>';
}

/* ============================== Số liệu ============================== */

function adlh_time($ts, $fmt)
{
    $d = new DateTime('@' . (int) $ts);
    $d->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'));
    return $d->format($fmt);
}

function adlh_num($n, $d = 0)
{
    return number_format((float) $n, $d, ',', '.');
}

function adlh_tyn($v)
{
    return adlh_num($v / 1e9, $v >= 1e11 ? 0 : 1);
}

function adlh_projects()
{
    return array(
        'VHSGP' => array('Vinhomes Saigon Park', 'Hóc Môn, TP.HCM', 'https://adongland.vn/vinhomes-saigon-park/'),
        'VHCG'  => array('Vinhomes Green Paradise', 'Cần Giờ, TP.HCM', 'https://adongland.vn/vinhomes-green-paradise/'),
    );
}

function adlh_compute($d)
{
    if (!is_array($d) || empty($d['ok']) || empty($d['projects'])) {
        return null;
    }
    $names = adlh_projects();
    $out = array('at' => strtotime((string) ($d['updatedAt'] ?? '')) ?: time(), 'p' => array());
    foreach ($d['projects'] as $p) {
        $id = $p['id'] ?? '';
        if (!isset($names[$id])) {
            continue;
        }
        $total = 0;
        $avail = 0;
        $prices = array();
        $per = array();
        foreach ((array) $p['units'] as $u) {
            $st = (string) ($u['status'] ?? '');
            if (mb_stripos($st, 'còn', 0, 'UTF-8') !== false) {
                $avail++;
            }
            if ($st === 'Đã bán') {
                continue;
            }
            $total++;
            $pr = (float) ($u['price'] ?? 0);
            if ($pr > 0) {
                $prices[] = $pr;
                if ((float) ($u['land'] ?? 0) > 0) {
                    $per[] = $pr / (float) $u['land'];
                }
            }
        }
        sort($per);
        $out['p'][$id] = array('total' => $total, 'avail' => $avail, 'prices' => $prices, 'min' => $prices ? min($prices) : 0, 'median' => $per ? $per[intdiv(count($per), 2)] : 0);
    }
    return $out['p'] ? $out : null;
}

function adlh_live()
{
    $c = get_transient('adlh_live');
    if ($c !== false) {
        return $c ?: null;
    }
    $L = null;
    $r = wp_remote_get(add_query_arg('api', 'public', ADLH_API), array('timeout' => 8, 'redirection' => 5));
    if (!is_wp_error($r) && wp_remote_retrieve_response_code($r) === 200) {
        $L = adlh_compute(json_decode(wp_remote_retrieve_body($r), true));
    }
    if ($L) {
        set_transient('adlh_live', $L, 10 * MINUTE_IN_SECONDS);
        update_option('adlh_live_last', $L, false);
    } else {
        $L = get_option('adlh_live_last') ?: null;
        set_transient('adlh_live', $L ?: 0, 2 * MINUTE_IN_SECONDS);
    }
    return $L;
}

/** Khớp từng chữ với liveHtml() trong page.html. */
function adlh_live_html($L)
{
    $names = adlh_projects();
    $buckets = array(array(0, 10), array(10, 15), array(15, 20), array(20, 30), array(30, 50), array(50, 1e9));
    $t = adlh_time($L['at'], 'H:i');
    $dt = adlh_time($L['at'], 'd/m/Y');
    $o = array();
    $sum = 0;
    foreach ($names as $id => $n) {
        if (empty($L['p'][$id])) {
            continue;
        }
        $p = $L['p'][$id];
        $sum += $p['avail'];
        $cnt = array();
        foreach ($buckets as $b) {
            $c = 0;
            foreach ($p['prices'] as $v) {
                if ($v >= $b[0] * 1e9 && $v < $b[1] * 1e9) {
                    $c++;
                }
            }
            $cnt[] = $c;
        }
        $mx = max(array_merge($cnt, array(1)));
        $bars = '';
        foreach ($buckets as $i => $b) {
            $label = $b[0] === 0 ? 'Dưới 10 tỷ' : ($b[1] > 1e8 ? 'Trên 50 tỷ' : $b[0] . '–' . $b[1] . ' tỷ');
            $bars .= '<div class="bar"><span>' . $label . '</span><i style="width:' . (int) round($cnt[$i] / $mx * 100) . '%"></i><b>' . $cnt[$i] . '</b></div>';
        }
        $o['inv-' . $id] = '<div class="top"><div><h3>' . $n[0] . '</h3><span class="loc">' . $n[1] . ' · cập nhật ' . $t . ' ' . $dt . '</span></div><span class="live"><i></i>Trực tiếp</span></div>' .
            '<div class="kpis"><div><span>Còn hàng</span><b>' . $p['avail'] . '<small>/ ' . $p['total'] . '</small></b></div><div><span>Giá từ</span><b>' . adlh_tyn($p['min']) . '<small>tỷ</small></b></div><div><span>Đơn giá</span><b>' . adlh_num($p['median'] / 1e6) . '<small>tr/m²</small></b></div></div>' .
            '<div class="dist"><h4>Số căn theo tầm giá niêm yết</h4>' . $bars . '</div>' .
            '<div class="acts"><a class="btn btn-blue btn-sm" href="https://adongland.vn/bang-hang/">Xem bảng hàng</a><a class="btn btn-line btn-sm" href="' . $n[2] . '">Thông tin dự án</a></div>';
        $o['kp-' . $id] = '<div><b>' . $p['avail'] . '</b>căn còn hàng</div><div><b>' . adlh_tyn($p['min']) . ' tỷ</b>giá từ</div>';
    }
    $items = array();
    foreach ($names as $id => $n) {
        if (!empty($L['p'][$id])) {
            $items[] = '<span>' . str_replace('Vinhomes ', '', $n[0]) . ': <b>' . $L['p'][$id]['avail'] . '</b> căn, từ <b>' . adlh_tyn($L['p'][$id]['min']) . ' tỷ</b></span>';
        }
    }
    $o['ticker'] = '<div class="wrap"><span class="live"><i></i>Bảng hàng trực tiếp</span><span><b>' . $sum . ' căn</b> còn hàng</span><span class="sep"></span>' .
        implode('<span class="sep"></span>', $items) . '<span class="sep"></span><span>cập nhật ' . $t . ' ' . $dt . '</span><a href="https://adongland.vn/bang-hang/">Mở bảng hàng →</a></div>';
    return $o;
}

/** 5 bài viết mới nhất, cùng khuôn với posts-default.html. */
function adlh_posts_html()
{
    $q = get_posts(array('numberposts' => 5, 'post_status' => 'publish', 'suppress_filters' => false));
    if (!$q) {
        return null;
    }
    $out = '';
    foreach ($q as $i => $p) {
        $cat = 'Tin tức';
        foreach ((array) get_the_category($p->ID) as $c) {
            if (mb_strtoupper($c->name, 'UTF-8') !== 'TIN TỨC') {
                $cat = $c->name;
                break;
            }
        }
        $tid = get_post_thumbnail_id($p->ID);
        $img = $tid ? wp_get_attachment_image_src($tid, 'medium_large') : false;
        $title = get_the_title($p);
        $ex = '';
        if ($i === 0) {
            $ex = wp_strip_all_tags(get_the_excerpt($p));
            if (mb_strlen($ex, 'UTF-8') > 150) {
                $ex = mb_substr($ex, 0, 150, 'UTF-8');
                $ex = mb_substr($ex, 0, (int) mb_strrpos($ex, ' ', 0, 'UTF-8'), 'UTF-8') . '...';
            }
        }
        $out .= '<article class="post' . ($i === 0 ? ' big' : '') . '"><a href="' . esc_url(get_permalink($p)) . '"><div class="pimg">' .
            ($img ? '<img src="' . esc_url($img[0]) . '" width="' . (int) $img[1] . '" height="' . (int) $img[2] . '" alt="' . esc_attr($title) . '" loading="lazy" decoding="async">' : '') .
            '</div><div class="pbody"><span class="pcat">' . esc_html($cat) . '</span><h3>' . esc_html($title) . '</h3>' . ($ex ? '<p>' . esc_html($ex) . '</p>' : '') .
            '<time datetime="' . esc_attr(get_the_date('Y-m-d', $p)) . '">' . esc_html(get_the_date('d/m/Y', $p)) . '</time></div></a></article>';
    }
    return $out;
}

/* ============================== Trả trang ============================== */

function adlh_target_url()
{
    $o = adlh_opts();
    return $o['page_id'] ? get_permalink($o['page_id']) : home_url('/');
}

function adlh_is_target()
{
    $o = adlh_opts();
    $on = $o['page_id'] ? is_page($o['page_id']) : is_front_page();
    if (!$on) {
        return false;
    }
    if (isset($_GET['adlh_preview']) && current_user_can('manage_options')) {
        return true;
    }
    return (bool) $o['enabled'];
}

add_action('template_redirect', 'adlh_render', 0);

function adlh_render()
{
    if (is_admin() || is_feed() || is_robots() || is_trackback() || is_search() || is_paged() || !adlh_is_target()) {
        return;
    }
    $file = ADLH_DIR . 'page.html';
    if (!is_readable($file)) {
        return;
    }
    $html = (string) file_get_contents($file);
    $o = adlh_opts();
    $assets = ADLH_URL . 'assets/';
    $html = preg_replace('#(["\'(\s,])(img|fonts)/#', '$1' . $assets . '$2/', $html);
    $home = trailingslashit(home_url('/'));
    $html = str_replace('https://adongland.vn/', $home, $html);
    $privacy = function_exists('get_privacy_policy_url') ? get_privacy_policy_url() : '';
    if ($privacy) {
        $html = str_replace($home . 'chinh-sach-bao-mat/', esc_url($privacy), $html);
    }

    $blocks = array();
    $L = adlh_live();
    if ($L) {
        $blocks = adlh_live_html($L);
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $L['at']) . ' GMT');
    }
    $posts = adlh_posts_html();
    if ($posts) {
        $blocks['posts'] = $posts;
    }
    $html = preg_replace_callback('#<!--S:([\w-]+)-->(.*?)<!--/S:\1-->#s', function ($m) use ($blocks) {
        return isset($blocks[$m[1]]) ? $blocks[$m[1]] : $m[0];
    }, $html);
    if (isset($_GET['adlh_preview'])) {
        $html = str_replace('<meta name="robots" content="index, follow,', '<meta name="robots" content="noindex, follow,', $html);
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
    echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- trang dựng sẵn của plugin, số liệu đã escape.
    exit;
}

register_deactivation_hook(__FILE__, function () {
    delete_transient('adlh_live');
});
