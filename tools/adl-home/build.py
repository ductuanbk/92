"""Dựng docs/adl/index.html (trang chủ adongland.vn mới) từ template.html và danh sách dự án bên dưới.

Chạy: python3 tools/adl-home/build.py
Thêm, bớt, sắp xếp dự án: sửa PROJECTS. Ảnh lấy từ thư viện ảnh WordPress của adongland.vn (ảnh đại diện trang dự án).
Các vùng <!--S:khoa-->...<!--/S:khoa--> được plugin wordpress/adl-home điền số liệu phía máy chủ.
"""
import html, json, os

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
HERE = os.path.dirname(os.path.abspath(__file__))
U = 'https://adongland.vn/wp-content/uploads/'

# region: hcm | mt. type: can-ho, thap-tang (cách nhau dấu cách). coast: 1 nếu ven biển. live: mã dự án trên bảng hàng.
# from: giá từ (đồng) khi trang dự án có công bố. Thông tin tóm tắt từ trang dự án trên adongland.vn (11/2026).
PROJECTS = [
    dict(name='Vinhomes Saigon Park', url='https://adongland.vn/vinhomes-saigon-park/', loc='Hóc Môn, TP.HCM', meta='Vinhomes · Đại đô thị 1.080 ha phía Tây Bắc', region='hcm', type='thap-tang', live='VHSGP', feat=1,
         img=U + '2026/05/du-an-vinhomes-saigon-park-hoc-mon-2-768x292.jpg', w=768, h=292, full=U + '2026/05/du-an-vinhomes-saigon-park-hoc-mon-2-1024x390.jpg'),
    dict(name='Vinhomes Green Paradise', url='https://adongland.vn/vinhomes-green-paradise/', loc='Cần Giờ, TP.HCM', meta='Vinhomes · Đô thị biển khoảng 2.870 ha', region='hcm', type='thap-tang', coast=1, live='VHCG', feat=1,
         img=U + '2025/05/vinhomes-green-paradise-2000-1-768x434.jpg', w=768, h=434, full=U + '2025/05/vinhomes-green-paradise-2000-1-1024x579.jpg'),
    dict(name='Lotte Thủ Thiêm', url='https://adongland.vn/lotte-thu-thiem/', loc='Thủ Thiêm, TP.HCM', meta='Lotte · Lotte Eco Smart City 7,45 ha, căn hộ', region='hcm', type='can-ho',
         img=U + '2026/11/phoi-canh-lotte-thu-thiem-nhin-tu-tren-cao-768x512.jpg', w=768, h=512),
    dict(name='Vinhomes Kỳ Hòa', url='https://adongland.vn/vinhomes-ky-hoa/', loc='Quận 10 cũ, TP.HCM', meta='Vinhomes · 8,27 ha, 7 tháp căn hộ', region='hcm', type='can-ho',
         img=U + '2026/10/vinhomes-ky-hoa-cum-thap-nhin-tu-tren-cao-768x401.webp', w=768, h=401),
    dict(name='Norton Park', url='https://adongland.vn/norton-park/', loc='Thuận Giao, TP.HCM', meta='Gamuda Land · 7,9 ha, 1.286 căn hộ', region='hcm', type='can-ho',
         img=U + '2026/09/phoi-canh-du-an-norton-park-gamuda-land-768x426.webp', w=768, h=426),
    dict(name='Qtopia', url='https://adongland.vn/qtopia/', loc='Phước Hải, Vũng Tàu cũ', meta='Căn hộ biển 9 tháp, studio đến 3 phòng ngủ', region='hcm', type='can-ho', coast=1, frm=1.2e9,
         img=U + '2026/11/qtopia-phuoc-hai-phoi-canh-tong-the-768x349.webp', w=768, h=349),
    dict(name='Palm City', url='https://adongland.vn/palm-city/', loc='Nam Rạch Chiếc, TP. Thủ Đức', meta='Gateway Thủ Thiêm · Khu đô thị ven sông 30,2 ha', region='hcm', type='can-ho thap-tang',
         img=U + '2026/06/du-an-palm-city-768x384.jpg', w=768, h=384),
    dict(name='The Privé', url='https://adongland.vn/the-prive/', loc='Nam Rạch Chiếc, TP. Thủ Đức', meta='Đất Xanh · Căn hộ cao cấp ba mặt giáp sông', region='hcm', type='can-ho',
         img=U + '2025/04/Phoi-canh-du-an-the-prive-quan-2-1-1-768x432.jpg', w=768, h=432),
    dict(name='Gladia by The Waters', url='https://adongland.vn/gladia-by-the-waters/', loc='TP. Thủ Đức', meta='Khang Điền, Keppel Land · Biệt thự, nhà phố compound', region='hcm', type='thap-tang',
         img=U + '2025/07/Slider-Gladia-Khang-Dien-1-768x440.jpg', w=768, h=440),
    dict(name='Imperia Sensa Park', url='https://adongland.vn/imperia-sensa-park/', loc='Phước Long, TP.HCM', meta='MIK Group phát triển · Khu đô thị 4,9 ha', region='hcm', type='can-ho',
         img=U + '2026/08/imperia-sensa-park-768x349.jpg', w=768, h=349),
    dict(name='Vinhomes Hải Vân Bay', url='https://adongland.vn/vinhomes-hai-van-bay/', loc='Đà Nẵng', meta='Vinhomes · Đô thị biển, biệt thự, shophouse, căn hộ', region='mt', type='can-ho thap-tang', coast=1,
         img=U + '2026/03/Phoi-canh-Vinhomes-Hai-Van-Bay-768x614.jpg', w=768, h=614),
    dict(name='Alora Nha Trang', url='https://adongland.vn/alora-nha-trang/', loc='Nha Trang, Khánh Hòa', meta='Căn hộ ven biển Nha Trang', region='mt', type='can-ho', coast=1,
         img=U + '2026/08/Alora-Nha-Trang-Du-an-Libera-Nha-Trang-768x432.png', w=768, h=432),
]


def e(s):
    return html.escape(str(s), quote=True)


def ty(v):
    return ('%.1f' % (v / 1e9)).replace('.', ',')


def card(p):
    live = p.get('live')
    tag = '<span class="tag live">Bảng hàng trực tiếp</span>' if live else ''
    if live:
        kp = f'<div class="kp" data-s="kp-{live}"><!--S:kp-{live}--><div><b>Trực tiếp</b>bảng hàng</div><!--/S:kp-{live}--></div>'
    elif p.get('frm'):
        kp = f'<div class="kp"><div><b>Từ {ty(p["frm"])} tỷ</b>theo trang dự án</div></div>'
    else:
        kp = ''
    act = (f'<a class="btn btn-blue btn-sm" href="https://adongland.vn/bang-hang/">Bảng hàng</a>' if live
           else f'<a class="btn btn-blue btn-sm" href="#tu-van" data-need="{e(p["name"])}">Nhận bảng giá</a>')
    img = p.get('full') if p.get('feat') else p['img']
    return (f'<article class="card{" feat" if p.get("feat") else ""} rv" data-name="{e(p["name"])}" data-region="{p["region"]}" data-type="{p["type"]}" '
            f'data-coast="{p.get("coast", 0)}" data-live="{live or ""}" data-from="{int(p.get("frm", 0))}">'
            f'<div class="cimg"><img src="{img}" width="{p["w"]}" height="{p["h"]}" alt="Phối cảnh {e(p["name"])}" loading="lazy" decoding="async">{tag}</div>'
            f'<div class="cb"><span class="loc">{e(p["loc"])}</span><h3><a href="{p["url"]}">{e(p["name"])}</a></h3><p class="meta">{e(p["meta"])}</p>{kp}'
            f'<p class="match"></p><div class="acts"><a class="btn btn-line btn-sm" href="{p["url"]}">Xem dự án</a>{act}</div></div></article>')


def mega():
    out = ['<h4>Dự án đang phân phối</h4>']
    for p in PROJECTS:
        out.append(f'<a href="{p["url"]}"><img src="{p["img"]}" width="64" height="44" alt="" loading="lazy"><span><b>{e(p["name"])}</b><small>{e(p["loc"])}</small></span></a>')
    out.append('<a class="all" href="https://adongland.vn/du-an/">Tất cả dự án</a>')
    return ''.join(out)


def build():
    t = open(os.path.join(HERE, 'template.html'), encoding='utf-8').read()
    rep = {
        '{{FACES}}': open(os.path.join(HERE, 'faces.css'), encoding='utf-8').read(),
        '{{POSTS}}': open(os.path.join(HERE, 'posts-default.html'), encoding='utf-8').read(),
        '{{CARDS}}': ''.join(card(p) for p in PROJECTS),
        '{{MEGA}}': mega(),
        '{{SHEETPROJ}}': ''.join(f'<a href="{p["url"]}">{e(p["name"])}</a>' for p in PROJECTS),
        '{{FOOTPROJ}}': ''.join(f'<a href="{p["url"]}">{e(p["name"])}</a>' for p in PROJECTS[:7]) + '<a href="https://adongland.vn/du-an/">Tất cả dự án</a>',
        '{{OPTIONS}}': '<option>Chưa chọn dự án</option>' + ''.join(f'<option>{e(p["name"])}</option>' for p in PROJECTS),
        '{{ITEMLIST}}': json.dumps([{'@type': 'ListItem', 'position': i + 1, 'name': p['name'], 'url': p['url']} for i, p in enumerate(PROJECTS)], ensure_ascii=False),
    }
    for k, v in rep.items():
        assert k in t, k
        t = t.replace(k, v)
    assert '{{' not in t
    out = os.path.join(ROOT, 'docs', 'adl', 'index.html')
    open(out, 'w', encoding='utf-8').write(t)
    print('OK', out, len(t) // 1024, 'KB')


if __name__ == '__main__':
    build()
