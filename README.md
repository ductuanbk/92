# Giỏ hàng Á Đông Land — phiên bản 4.2

Web app quản lý và cập nhật giỏ hàng hai dự án **Vinhomes Saigon Park (VHSGP)** và **Vinhomes Green Paradise (VHCG)**.

Google Sheet vẫn là nguồn dữ liệu gốc. App đọc thẳng từ sheet và ghi ngược lại khi admin cập nhật, nên team vẫn làm việc trên sheet như cũ mà không phải nhập liệu hai nơi.

| Dự án | File Google Sheet | Tab dùng làm giỏ hàng |
|---|---|---|
| Vinhomes Saigon Park | `ADL_ GIỎ HÀNG VHSGP` | `GHĐQ ADL` (độc quyền, sửa được), `GIỎ HÀNG ĐỐI TÁC` (chỉ xem) |
| Vinhomes Green Paradise | `ADL - BẢNG HÀNG VHCG` | `GHĐQ` (độc quyền), `GIỎ HÀNG ĐỐI TÁC` (đều sửa được) |

## Phần mềm bán ra thị trường (thư mục `saas/`)

**ADL Giỏ Hàng**: bản SaaS nhiều khách hàng, mỗi sàn hoặc đại lý một tài khoản riêng. Gồm quản lý giỏ hàng, giữ căn, nhập Excel và Google Sheet, bảng hàng công khai mang thương hiệu riêng, gói dịch vụ và thanh toán chuyển khoản. Hướng dẫn chạy và triển khai: [saas/README.md](saas/README.md).

## Có gì mới ở phiên bản 4: giao diện bảng hàng gọn, dễ lọc

- Nền trắng, khung tiêu đề dự án ở đầu trang, menu ở giữa có gạch chân cho mục đang chọn.
- **Bảng hàng** là màn hình mặc định, gồm các cột: Mã căn (ô đỏ) · Giá niêm yết · Giá chưa VAT · Đơn giá (triệu/m² đất) · Loại hình · Hướng · DT đất · DT xây dựng · TCBG · Phân khu · Giỏ · Tình trạng (chấm màu).
  - Cột nào cả dự án đều trống (ví dụ Hướng) sẽ tự ẩn.
  - Màn hình hẹp tự ẩn bớt cột phụ để không phải kéo ngang; xem đủ thông tin trong khung chi tiết căn.
- **Sắp xếp** bằng ô "Sắp xếp" (Mặc định, Giá thấp → cao, Giá cao → thấp, Đơn giá, DT đất, Mã căn, Mới biến động trước) hoặc bấm tiêu đề cột.
  - "Mặc định": căn còn hàng lên đầu, rẻ trước.
- **Bộ lọc**: nút "Bộ lọc" mở bảng lọc theo giỏ, phân khu, loại hình, TCBG, hướng, khoảng giá, căn mới biến động. Nút hiện số bộ lọc đang bật.
- **Lọc nhanh theo tình trạng** bằng hàng nút: Tất cả, Còn hàng, Check admin, Đang lock, Đã cọc, Đã bán (kèm số căn).
- Ô tìm kiếm ngay cạnh tiêu đề "BẢNG HÀNG".
- Nút "Bảng | Sơ đồ" chuyển sang sơ đồ ô màu của bản 3.

## Có gì mới ở phiên bản 3: sơ đồ bảng hàng

- **Sơ đồ trực quan**: mỗi căn là một ô màu theo trạng thái, xếp theo **phân khu → đường/dãy → số căn**. Ô ghi số căn, loại căn, diện tích đất, giá. Căn đã bán gạch ngang.
- Mỗi phân khu có thanh đầu ghi số căn theo trạng thái và tỷ lệ còn hàng; mỗi đường ghi "x/y còn".
- Nhãn trên ô: **MỚI** (vừa biến động), **GIỮ** (đang giữ cho sale), **HẠN** (quá hạn giữ), **YC** (có yêu cầu chờ duyệt). Chấm xám là căn thuộc giỏ chỉ xem.
- **Cập nhật nhanh (admin)**: bật "Cập nhật nhanh", bấm vào ô và chọn trạng thái mới; app lưu ngay vào Google Sheet và hiện nút **Hoàn tác** trong 7 giây.
- **Chọn nhiều căn** ngay trên sơ đồ (bật "Chọn nhiều căn", hoặc giữ Shift/Ctrl khi bấm) để copy tin chào hoặc đổi trạng thái hàng loạt.
- **Ẩn căn đã bán** để bảng gọn; ô thống kê vẫn đếm đủ.
- **Tự cập nhật** mỗi 90 giây; căn vừa đổi nhấp nháy và có thông báo "N căn vừa thay đổi". Bấm "Tự cập nhật" để tắt hoặc bật.
- Ô thống kê tô màu theo trạng thái, bấm để lọc. Chuyển về "Danh sách" để xem dạng bảng như bản 2.

## Có gì mới ở phiên bản 2

| Hạng mục | Bản 1 | Bản 2 |
|---|---|---|
| Đăng nhập admin | Một PIN dùng chung, tên tự gõ | **Mỗi admin một PIN riêng**, nhật ký ghi đúng người sửa |
| Phiên đăng nhập | PIN gửi kèm mỗi lần lưu | Token phiên 6 giờ, đăng xuất được |
| Chống dò PIN | Không có | Sai 8 lần trong 15 phút → khóa đăng nhập 15 phút |
| Bảo vệ dữ liệu xem | Ai có link đều xem (kể cả STK, nhật ký) | Tùy chọn **mã xem** cho sale/CTV; nhật ký chỉ admin xem |
| Giữ căn | Không có | **Sale gửi yêu cầu giữ căn → admin duyệt** (6–72 giờ) → nhả hoặc chuyển Đã cọc |
| Theo dõi biến động | Chỉ ghi sửa trên app | **Phát hiện cả sửa thẳng trên sheet**: căn mới, rút khỏi giỏ, đổi trạng thái, đổi giá |
| Cập nhật | Từng căn | **Chọn nhiều căn, đổi trạng thái một lần** |
| Gửi khách | Copy từng căn | **Copy tin chào nhiều căn**, copy link riêng từng căn |
| Báo cáo | Thống kê tổng | Tab **Tổng quan** theo phân khu, giỏ, loại căn, TCBG; giá/m² đất |
| Lỗi đã sửa | — | Dòng mô tả kiểu "Sắp xếp: Còn hàng → … → Đã bán" không còn bị hiểu nhầm là ô chú thích màu; mã căn trùng trong một tab chỉ lấy dòng đầu; CSV chặn công thức độc hại |

## Tính năng

**Cho sale và CTV**
- Xem giỏ hàng từng dự án, gộp tab độc quyền và đối tác. Nhãn **MỚI** cho căn vừa biến động trong 48 giờ.
- Thống kê nhanh theo trạng thái; bấm vào ô để lọc.
- Lọc theo giỏ, phân khu, loại căn, TCBG, khoảng giá (tỷ), "Mới biến động"; tìm theo mã căn, đường, ghi chú, đối tác, tên sale đang giữ.
- Chi tiết căn: thông số, giá/m² đất, phiếu tính giá, lịch sử biến động, toàn bộ cột gốc.
- **Copy tin chào hàng** một hoặc nhiều căn để gửi Zalo; **Copy link căn** mở thẳng căn đó.
- **Gửi yêu cầu giữ căn** (tên, SĐT sale, khách hàng). App chặn hai sale cùng xin một căn.
- Tab **Biến động** 7 ngày, **Tổng quan**, **Thông tin cọc** (STK ký quỹ, quỹ VOS, hạn bàn giao). Xuất CSV.

**Cho admin**
- Sửa Tình trạng, Ghi chú, Ngày từng căn hoặc **hàng loạt**; ghi thẳng vào Google Sheet.
- Tab **Yêu cầu giữ căn**: duyệt (chọn số giờ giữ), từ chối, nhả căn, chuyển sang Đã cọc. Căn quá hạn giữ được tô đỏ và đếm trên huy hiệu.
- Tab **Nhật ký**: ai sửa gì, lúc nào, giá trị cũ và mới.

### Các tab app tự tạo trong file Google Sheet

| Tab | Nội dung |
|---|---|
| `LOG CẬP NHẬT APP` | Mỗi thay đổi admin làm trên app |
| `BIẾN ĐỘNG GIỎ HÀNG` | Căn mới, rút khỏi giỏ, đổi trạng thái, đổi giá (từ app hoặc sửa thẳng trên sheet) |
| `YÊU CẦU GIỮ CĂN` | Yêu cầu của sale và kết quả xử lý |
| `_APP_SNAPSHOT` (ẩn) | Ảnh chụp giỏ hàng để so sánh biến động. **Không sửa tay.** |

### Cách app đọc sheet

- Tự tìm dòng tiêu đề (dòng có cột "Mã căn"), nên chèn thêm dòng thông tin phía trên hay đổi thứ tự cột không làm hỏng app.
- Nhận diện cột theo tên (`Mã căn mới`, `Khu`, `Loại căn`, `TCBG mới`, `DT đất`, `Giá gồm VAT và KPBT`, `TÌNH TRẠNG`, `GHI CHÚ`, `Link PTG`…). Danh sách nằm trong `FIELD_ALIASES` ở `Config.gs`.
- **Tab đánh dấu trạng thái bằng màu** (như `GHĐQ ADL` có ô "ĐÃ BÁN", "ĐANG LOCK" ở dòng 2): app đọc màu nền của ô mã căn và so với màu chú thích; khi đổi trạng thái thì tô màu cả dòng. Muốn dùng đủ 5 trạng thái cho tab này, thêm một cột `TÌNH TRẠNG`.
- Dòng nhóm (ví dụ "PHÂN KHU VỊNH NGỌC") được dùng làm phân khu cho các căn bên dưới nếu cột Khu để trống.

### An toàn dữ liệu

- Không sửa giá trên app; ô có công thức không bị ghi đè.
- Người khác vừa đổi trạng thái căn → app báo, yêu cầu tải lại thay vì ghi đè.
- Không duyệt giữ căn đã cọc hoặc đã bán.
- Sheet bị chèn hoặc xóa dòng → app tìm lại căn theo mã trước khi ghi.
- Ghi tuần tự bằng khóa để hai người lưu cùng lúc không đè nhau.
- Tab đang lỗi (mất tab, đổi tên) không bị báo nhầm là "rút khỏi giỏ" hàng loạt.

## Website bảng hàng công khai cho khách (thư mục `docs/`)

Trang riêng cho khách hàng, đặt trên GitHub Pages. Dữ liệu lấy trực tiếp từ Google Sheet qua một dự án Apps Script công khai.

- **Khách thấy:** mã căn, giá niêm yết (gồm VAT và KPBT), đơn giá triệu/m² đất, loại hình, hướng, diện tích đất, diện tích xây dựng, bàn giao, phân khu, tình trạng (Còn hàng / Đang giữ chỗ).
- **Không bao giờ lộ:** STK, ghi chú nội bộ, đối tác, tên giỏ, người giữ căn, link phiếu tính giá. Căn đã bán bị ẩn (`publicSite.showSold` trong `Config.gs`).
- Có tìm kiếm, sắp xếp, bộ lọc (phân khu, loại hình, hướng, bàn giao, diện tích, khoảng giá), lọc nhanh theo tình trạng.
- Bấm một căn để xem chi tiết. Nút **Gọi hotline**, **Hỏi căn này qua Zalo** (tự sao chép tin nhắn có mã căn), **Sao chép link căn**.
- Tự làm mới mỗi 2 phút. Chữ trên trang theo quy chuẩn thương hiệu: hotline 0901 30 30 92, giá ghi rõ là giá tham khảo có ngày cập nhật.
- Xem thử bằng dữ liệu minh họa: mở `docs/index.html?demo=1`.

**Cách dựng**

1. Dự án Apps Script công khai gồm `Code.gs`, `Config.gs` (lấy từ `apps-script/`), cùng `PublicOnly.gs` và `appsscript.json` trong `public-script/`. Triển khai web app với quyền **Bất kỳ ai, kể cả ẩn danh**. Nhờ file `PublicOnly.gs`, dự án này chỉ trả dữ liệu đã lọc qua `?api=public`, không mở app quản lý.
2. Trong trình soạn thảo của dự án công khai, chạy hàm `kiemTraBangHangCongKhai` một lần để cấp quyền đọc Sheet.
3. Dán link `/exec` của dự án công khai vào `API_URL` trong `docs/config.js`.
4. Bật GitHub Pages: repo **Settings → Pages → Build and deployment → Deploy from a branch**, chọn nhánh chứa thư mục `docs` và thư mục `/docs`.
5. Muốn dùng tên miền riêng (ví dụ `banghang.adongland.vn`): nhập vào ô **Custom domain** trong trang Pages, rồi tạo bản ghi CNAME trỏ về `ductuanbk.github.io` ở nhà cung cấp tên miền.

## Website dự án vinhomesgreensparadise.vn (thư mục `docs/vhgp/`)

Trang giới thiệu Vinhomes Green Paradise viết lại toàn bộ (12/2026): một file `docs/vhgp/index.html`, ảnh WebP đã nén trong `docs/vhgp/img/` (khoảng 3,5 MB), không cần build.

- **Hero** trình chiếu 3 phối cảnh, số căn còn hàng lấy trực tiếp từ bảng hàng.
- **Phân khu**: bản đồ tổng thể có ghim và vùng sáng theo phân khu, thẻ chi tiết (quy mô, định hướng, điểm nhấn, số căn đang mở, mặt bằng tiện ích).
- **Tiện ích** dạng lưới ảnh, **Vị trí** dạng dòng thời gian hạ tầng, **Sản phẩm** theo tab với giá "từ" tính từ bảng hàng, bảng so sánh ba dòng sản phẩm.
- **Bảng hàng trực tiếp**: dùng khối nhúng `docs/embed.js` (chỉ tab Quỹ căn và Mặt bằng quỹ căn), nạp khi khách cuộn gần tới.
- **Công cụ dòng tiền** (giá, tỷ lệ vay, thời hạn, lãi suất), **danh mục pháp lý** đánh dấu được, **hỏi đáp** kèm dữ liệu FAQPage, **form** nhận bảng giá.
- Điện thoại: thanh Gọi, Zalo, Nhận bảng giá cố định ở đáy màn hình.

**Cấu hình** ở đầu thẻ `<script id="vhgp-main">` (`SITE`):

- `hotline`, `hotlineText`, `zalo`: hotline riêng của vinhomesgreensparadise.vn là **0901 30 30 92** (quyết định 01/12/2026).
- `LEAD`: form gửi về `?api=lead` của dự án Apps Script công khai (`API_URL`). Lỗi hoặc quá 15 giây không phản hồi thì form sao chép tin nhắn và mở Zalo.
- `EMBED`: đường dẫn `embed.js` cho bản chạy độc lập (bản WordPress đã gồm sẵn mã bảng hàng).

### Form gửi email (dự án Apps Script công khai)

Mỗi lượt khách gửi form: một email về địa chỉ đặt trong Script Properties và một dòng trong tab `LEAD WEBSITE` (tự tạo) của file Sheet VHCG. Có ô bẫy chống bot, cùng số điện thoại trong 10 phút chỉ gửi một lần, tối đa 40 email mỗi giờ. Email nhận **không ghi trong mã** vì repo công khai.

1. Mở dự án **Bảng hàng công khai Á Đông Land**, dán đè `Code.gs` (từ `apps-script/`) và `appsscript.json` (từ `public-script/`, đã thêm quyền gửi email `script.send_mail`).
2. **Cài đặt dự án › Thuộc tính tập lệnh › Thêm thuộc tính**: khóa `LEAD_EMAIL`, giá trị là email nhận (nhiều email cách nhau dấu phẩy).
3. Chọn hàm `guiThuEmailForm`, bấm **Chạy**, cho phép quyền gửi email. Hộp thư nhận được thư "Khách thử" là xong.
4. **Triển khai › Quản lý các lần triển khai › Chỉnh sửa › Phiên bản mới** (giữ nguyên link `/exec`).

Gửi bằng Gmail cá nhân giới hạn khoảng 100 email mỗi ngày.

### Đưa lên WordPress: cài plugin (khuyến nghị, tốt nhất cho SEO/GEO)

File `wordpress/vhgp-landing.zip` (khoảng 4 MB) là plugin **VHGP Landing**. Trên trang chọn (mặc định trang chủ), plugin trả thẳng HTML dựng sẵn của trang thay cho giao diện theme: toàn bộ nội dung, bảng thông tin dự án, hỏi đáp và **bảng giá 258 căn dạng HTML thường** nằm sẵn trong mã nguồn trang. Bot tìm kiếm AI (ChatGPT Search, Claude, Perplexity) không chạy JavaScript vẫn đọc được; Google không phải chờ dựng trang.

1. WordPress › Plugin › Cài mới › **Tải plugin lên** › chọn `vhgp-landing.zip` › Cài đặt › Kích hoạt.
2. **Cài đặt › VHGP Landing**: chọn trang hiển thị (mặc định Trang chủ), điền mã Google Tag Manager nếu có, dán thẻ xác minh Search Console / Bing Webmaster vào ô "Mã thêm vào head". Trang này không chạy `<head>` của theme và plugin SEO, nên tiêu đề, mô tả, canonical, Open Graph, JSON-LD đã có sẵn trong trang.
3. Cùng trang cài đặt có bảng **kiểm tra robots.txt**: báo Googlebot, Bingbot, OAI-SearchBot, Claude-SearchBot, PerplexityBot có bị chặn không (Cloudflare có thể tự chèn dòng chặn bot AI).
4. Quản trị viên xem lại giao diện theme cũ bằng `?vhgp_off=1`. Tắt plugin là trang trở về như trước.

Số liệu bảng hàng (số căn còn hàng, giá thấp nhất, giá từ theo loại, số căn từng phân khu, bảng giá) lấy từ `?api=public`, lưu tạm 10 phút, lỗi thì dùng lần lấy gần nhất. Chữ dựng sẵn khớp từng chữ với chữ JavaScript cập nhật sau đó, nên trang không nhảy. Ảnh và font nằm trên chính tên miền (thư mục plugin).

Tạo lại gói sau khi sửa `docs/vhgp/index.html` hoặc `wordpress/vhgp-landing/vhgp-landing.php`: `node tools/build-vhgp-plugin.mjs`, rồi cài đè plugin (WordPress hỏi "Thay thế bản hiện tại").

### Phương án B: đoạn mã dán vào phần tử HTML

`wordpress/vinhomesgreensparadise-trang-chu.html` vẫn dùng được khi không cài được plugin, nhưng nội dung dựng bằng JavaScript trong Shadow DOM: **bot AI không đọc được**, Google đọc chậm hơn. Cách dán:

1. Thuộc tính trang › Mẫu "Page - No Header / No Footer" của Flatsome.
2. UX Builder › một phần tử **HTML** › dán toàn bộ file › Update.
3. Plugin cache/tối ưu JS: loại trừ `vhgp`, `adl-bang-hang`, `script.google.com` khỏi Delay JavaScript, Combine/Minify inline JS.

### SEO và GEO kỹ thuật (12/2026)

Căn cứ: hướng dẫn chính thức của Google Search Central (FAQ rich result đã ngừng từ 05/2026; llms.txt không cần cho Google Search), tài liệu bot của OpenAI (OAI-SearchBot dùng cho ChatGPT Search, GPTBot chỉ để huấn luyện), các nghiên cứu GEO (Princeton/IIT-Delhi: thêm số liệu và nguồn tăng hiển thị trong câu trả lời AI; Ahrefs: tiêu đề sát câu hỏi người dùng được ChatGPT trích nhiều hơn; schema không tạo thêm lượt trích dẫn AI).

- **HTML dựng sẵn** (plugin): nội dung không phụ thuộc JavaScript.
- **Tiêu đề mục là câu hỏi người mua thật sự gõ** ("Vinhomes Green Paradise có mấy phân khu?", "Giá Vinhomes Green Paradise hôm nay"...), câu ngay dưới trả lời thẳng, có tên dự án, con số, ngày và nguồn: AI trích riêng đoạn đó vẫn đúng nghĩa.
- **Bảng thông tin chính** (tên, chủ đầu tư, vị trí, quy mô, phân khu, loại hình, sở hữu, tiến độ, bàn giao, hồ sơ pháp lý và tình trạng thế chấp, giá) theo các mục dự án bất động sản phải công bố; mục chưa có nguồn ghi rõ là chưa có, không bỏ trống.
- **Giá có ngày giờ** từ bảng hàng: "Theo bảng hàng Á Đông Land cập nhật lúc ... có ... căn còn hàng, giá niêm yết thấp nhất ...".
- Phân khu, sản phẩm, hỏi đáp là HTML có sẵn (tab chỉ ẩn bằng `hidden`), không sinh bằng JavaScript.
- JSON-LD: RealEstateAgent (Á Đông Land, mã số thuế, địa chỉ, `sameAs` các kênh chính thức), WebSite, Place (dự án và 4 phân khu), WebPage có `dateModified`. Không dùng FAQPage (Google đã ngừng hiển thị).
- `robots` cho phép đoạn trích dài và ảnh lớn; canonical, Open Graph ảnh 1200×630.
- Core Web Vitals đo bằng Chromium: LCP khoảng 0,3 giây (máy tính), 1,1 giây (điện thoại mô phỏng mạng chậm, CPU chậm 4 lần); CLS 0,001. Font tự lưu, tải trước font tiêu đề, Playfair dùng `font-display: optional`; ảnh có kích thước sẵn, ảnh dưới màn hình đầu tải trễ, ảnh 2 và 3 của hero tải sau khi trang xong.

Audit 01/12/2026 (theo bộ tiêu chí seo-audit-adongland và đối chiếu các trang đang đứng đầu Google cho Vinhomes Green Paradise, Vinhomes Cần Giờ): tiêu đề 49 ký tự, mô tả 147 ký tự; chính sách bảo mật lấy trang Quyền riêng tư của WordPress; VideoObject; người phụ trách nội dung đặt trong cài đặt plugin (Person trong JSON-LD); mục **Phân tích quỹ căn** tính từ bảng hàng (theo loại hình, phân khu); bảng đối chiếu tên thương mại với phân khu A, B, C, D-E của quy hoạch 1/500; mốc pháp lý; hạ tầng cập nhật 11/2026; mục **Có nên mua** ba phần (phù hợp, cần cân nhắc, bước tiếp theo); viết lại các đoạn trùng chữ với trang dự án adongland.vn (còn khoảng 8% câu trùng, chủ yếu là số liệu). Bỏ số 7.000 phòng khách sạn vì không tìm được nguồn đối chiếu.

Việc cần làm ngoài mã: xác minh tên miền trên Google Search Console và Bing Webmaster Tools (Bing cấp dữ liệu cho Copilot), gửi sitemap; theo dõi báo cáo AI trong Search Console và lượt giới thiệu từ chatgpt.com, perplexity.ai, gemini.google.com trong GA4.

Sửa giao diện về sau: sửa `docs/vhgp/index.html`, commit và push ảnh nếu có ảnh mới, chạy `npm i --no-save terser` một lần rồi `node tools/build-vhgp-wordpress.mjs`, dán lại file vào WordPress.

Đo lường: sự kiện `vhgp_site` vào `dataLayer`, biến `vhgp_action` (`goi`, `zalo`, `dang_ky`, `phan_khu`, `video`, `tinh_dong_tien`).

## Trang chủ adongland.vn mới (plugin ADL Home)

Trang chủ làm lại theo hướng phục vụ người mua, cùng bộ nhận diện Á Đông Land (xanh hoàng gia #00237A đến #003FBC, xanh đậm #0A2540, vàng #C9A24E, Be Vietnam Pro):

- **La bàn quyết định** ở đầu trang: chọn mục đích, ngân sách, loại hình; trang làm mờ dự án không hợp và đếm số căn thật trong tầm tiền từ bảng hàng Saigon Park, Green Paradise.
- Dải số liệu trực tiếp (tổng căn còn hàng, giá từ của từng dự án, giờ cập nhật).
- **12 dự án** dạng thẻ có lọc khu vực, loại hình; hai dự án có bảng hàng hiện số căn và giá từ. Menu "Dự án" xổ ra danh sách có ảnh.
- **Cách Á Đông Land tư vấn**: lời hứa ba phần (điều phù hợp, điều cần cân nhắc, bước tiếp theo) và quy trình 4 bước.
- **Bảng hàng hôm nay**: số căn còn hàng, giá từ, đơn giá trung vị, biểu đồ số căn theo tầm giá của hai dự án.
- 5 bài phân tích mới nhất (lấy từ WordPress), ảnh đội ngũ thật, chủ đầu tư đối tác, 3 văn phòng, form nhận phương án (gửi qua `?api=lead`), thanh Gọi, Zalo, Nhận tư vấn trên điện thoại.

Sửa nội dung: `tools/adl-home/template.html` (giao diện, chữ), danh sách dự án trong `tools/adl-home/build.py`; chạy `python3 tools/adl-home/build.py` để tạo `docs/adl/index.html`, rồi `node tools/build-adl-home-plugin.mjs` để tạo `wordpress/adl-home.zip`.

Cài: Plugin › Cài mới › Tải plugin lên `adl-home.zip` › Kích hoạt. Plugin **mặc định tắt**: vào Cài đặt › ADL Home, mở link xem thử (`?adlh_preview=1`, chỉ quản trị viên, gắn noindex), ưng rồi tích "Bật trang chủ mới". Trang không chạy `<head>` của theme và plugin khác nên Site Kit, Pixel cần gắn qua ô GTM hoặc "Mã thêm vào head". Tắt plugin là trang chủ cũ trở lại.

Form gửi về cùng email `LEAD_EMAIL` của dự án Apps Script công khai (dòng "Dự án" ghi "Á Đông Land: ..."). Muốn tách email nhận cho adongland.vn, cần thêm cấu hình email theo nguồn trong `leadResponse_`.

## Đưa bảng hàng lên website adongland.vn (WordPress, theme Flatsome)

Website chỉ có **một trang bảng hàng công khai cho khách**, chạy trực tiếp trên adongland.vn, **không phụ thuộc GitHub**. App quản lý nội bộ vẫn dùng riêng qua link Apps Script (cần đăng nhập Google).

**Cách dán (khoảng 3 phút)**

1. Mở file `wordpress/bang-hang-cong-khai.html`, chọn tất cả và sao chép (3 dòng, khoảng 27 KB; dòng thứ ba rất dài, đó là toàn bộ mã bảng hàng đã nén).
2. WordPress › Trang › Thêm mới (ví dụ "Bảng hàng", đường dẫn `bang-hang`) › mở bằng UX Builder.
3. Add Elements › Content › **HTML**, dán toàn bộ, bấm Apply rồi Update. Trình soạn khối WordPress: dùng khối **HTML tùy chỉnh**.
4. Mở trang ở chế độ xem (không phải trong UX Builder) để kiểm tra; trong khung soạn thảo, bảng có thể không chạy.

**Cách hoạt động**

- Toàn bộ mã bảng hàng nằm sẵn trong đoạn dán, chỉ lấy dữ liệu từ dự án Apps Script công khai (`script.google.com`) và font chữ từ Google Fonts.
- Bảng chạy trong Shadow DOM nên CSS Flatsome không làm vỡ bảng và ngược lại. Tự co theo bề rộng cột nội dung, trên điện thoại chuyển sang dạng thẻ.
- Bấm một căn để xem chi tiết, có nút gọi hotline và hỏi qua Zalo.
- Thêm `data-du-an="VHSGP"` (hoặc `VHCG`) vào thẻ `<div data-adl-bang-hang>` để chỉ hiện một dự án.
- Cần quyền Quản trị viên (Administrator) để lưu đoạn mã có `<script>`; tài khoản Biên tập viên sẽ bị WordPress xóa phần mã.

**Lưu ý cache và tối ưu JS**

- Nếu dùng WP Rocket, LiteSpeed Cache hoặc Autoptimize: loại trừ `adl-bang-hang` (từ khóa có trong đoạn mã) và `script.google.com` khỏi "Delay JavaScript execution", "Combine/Minify inline JS". Không loại trừ thì bảng chỉ hiện khi khách cuộn hoặc chạm.
- Không cần xóa cache trang khi bảng hàng đổi: dữ liệu tải trong trình duyệt, trễ tối đa khoảng 2 phút.

**Căn ĐQ:** căn thuộc tab giỏ có `kind: 'exclusive'` (ví dụ `GHĐQ ADL`, `GHĐQ`) có nhãn "HOT" cạnh mã căn (chữ đổi ở `dqShort` trong `docs/embed.js`) và đứng đầu danh sách ở thứ tự mặc định (HOT trước, rồi còn hàng, giá thấp). Đã bỏ hai tab "Tất cả căn" / "ĐQ Á Đông Land". Đổi chữ nhãn trong `publicSite.exclusiveTab` (`Config.gs`).

**Khung chi tiết căn:** bấm vào một căn để xem các mục Giá (kèm nút **Phiếu tính giá** mở link PTG của đúng căn đó), Diện tích (kèm nút **Chỉ căn** nếu sheet có link), Thông tin căn, Trạng thái và liên hệ. Có nút chuyển sang căn trước/sau (hoặc phím mũi tên trái/phải). Link lấy từ cột `Link PTG` / `PTG + Chỉ căn` trong sheet; bật tắt bằng `publicSite.showLinks` trong `Config.gs`.

**Vì sao mã trong đoạn dán được mã hóa:** WordPress/Flatsome đổi ký tự `&` thành `&#038;` ngay cả bên trong thẻ `<script>`, làm mã hỏng và bảng không hiện (lỗi gặp thật trên adongland.vn ngày 07/11/2026). Mã bảng hàng vì vậy được mã hóa base64 và tự giải mã khi chạy; đoạn dán không chứa ký tự nào WordPress có thể đổi.

**Sửa giao diện bảng hàng về sau:** sửa `docs/embed.js`, chạy `npm i terser` một lần rồi `node tools/build-wordpress.mjs` để tạo lại `wordpress/bang-hang-cong-khai.html`, sau đó dán lại vào WordPress.

### Các tab thông tin dự án

Phía trên bảng hàng có thanh tab: **Quỹ căn** (bảng hàng, đứng đầu, mở mặc định khi vào link), Mặt bằng quỹ căn, Tổng quan, Vị trí, Phân khu, Chính sách bán hàng, Tài liệu. (Đã bỏ tab Tiến độ và Tin tức; mục "Tiến độ…" trên trang dự án không hiện ở tab nào, xem `dropSections`.)

- **Nội dung lấy trực tiếp từ trang dự án trên WordPress** (`projectLinks`, ví dụ https://adongland.vn/vinhomes-saigon-park/). Mỗi tiêu đề H2 của trang được xếp vào tab có từ khóa khớp: "Vị trí…" vào tab Vị trí, "Phân khu…" vào Phân khu, "Mặt bằng…" vào Mặt bằng quỹ căn (dự án chưa có bản đồ), "Giá bán / Chính sách…" vào Chính sách bán hàng, "Tiến độ…" vào Tiến độ, "Pháp lý…" vào Tài liệu, còn lại vào Tổng quan. Mục hỏi đáp và khung "Nhận bảng giá / tài liệu" được bỏ qua.
- **Sửa nội dung**: sửa trang dự án trong WordPress (thêm, bớt, đổi tiêu đề H2). Tab cập nhật sau tối đa 30 phút với khách đã xem trước đó, ngay lập tức với khách mới. Muốn một mục vào đúng tab, đặt tiêu đề H2 chứa từ khóa của tab đó.
- **Mặt bằng quỹ căn** (mã tab `mat-bang`, Vinhomes Saigon Park): ảnh tổng mặt bằng Khu 1 Ivy Park, Khu 2 Global Park, mỗi căn trong giỏ hàng có ghim giá niêm yết (tỷ đồng) đặt đúng lô. Màu ghim: đỏ đậm HOT (giỏ độc quyền), đỏ tươi VOS (Quỹ VOS), cam Thường; căn đang giữ chỗ hiện nhạt. Bấm nút HOT / VOS / Thường để ẩn hiện từng nhóm. Căn chưa có giá ghi LH (liên hệ). Kéo chuột để di chuyển (rê dưới 3 px không tính là kéo), rê chuột trên bản đồ rồi cuộn để phóng to mượt (đang cuộn trang mà con trỏ chỉ lướt qua bản đồ thì trang vẫn cuộn; Ctrl/⌘ + cuộn luôn phóng to), kéo xong bản đồ trôi nhẹ theo quán tính; trên điện thoại một ngón cuộn trang, hai ngón di chuyển và phóng to bản đồ; ở chế độ toàn màn hình cuộn chuột và một ngón đều điều khiển bản đồ. Có ô tìm mã căn, nút toàn màn hình. Căn đang giữ chỗ hiển thị như căn còn hàng. Bấm ghim mở chi tiết căn. Nhãn giá chồng nhau thì căn ưu tiên thấp hơn chỉ hiện chấm màu, phóng to để thấy hết; khi phóng gần nhãn có thêm mã căn.
  - Dữ liệu bản đồ nằm ở `docs/map/vhsgp/`: ảnh xem trước và ảnh toàn cảnh, 110 ô ảnh gốc (`t/`), 136 ô nét gấp 2 (`t2/`) và 465 ô nét gấp 4 (`t4/`, xuất véc-tơ từ PDF nên đọc được mã căn, diện tích từng lô; chỉ ở vùng có lô đất), `map.json` chứa toạ độ 10.725 mã căn, hướng chữ và bề ngang lô từng dãy. Chữ mã căn trong bản vẽ gốc rất nhỏ nên bảng hàng tự vẽ thêm mã căn cỡ lớn xoay theo lô: phóng vừa hiện số lô, phóng thêm hiện đủ mã căn, phóng gần dùng chữ của bản vẽ (kèm diện tích). Ô nét tải theo độ phân giải màn hình (Retina, điện thoại tải tầng nét hơn), chỉ khi cần. Tạo từ file PDF tổng mặt bằng của chủ đầu tư (bản xuất từ CAD có lớp chữ mã căn) bằng `python3 tools/map-from-pdf.py <file.pdf> docs/map/vhsgp`. Widget tải qua jsDelivr theo mã commit (`unitMaps` trong `docs/embed.js`), lỗi thì tải từ raw.githubusercontent.com. Khi chủ đầu tư ra mặt bằng mới: chạy lại công cụ, commit, đổi mã commit trong `unitMaps`, build lại mã nhúng.
  - Căn trong Sheet ghi mã không đúng dạng DÃY-SỐ (ví dụ thiếu số dãy "TL-12") không đặt được lên bản đồ.
  - Vinhomes Green Paradise: bản đồ Phân khu A The Haven Bay (`docs/map/vhcg/`, 3.126 mã căn gồm cả dạng không có số dãy như VT-156; dãy cong lưu góc chữ riêng từng căn), tạo từ `https://adongland.vn/wp-content/uploads/2026/11/Khu-A-.pdf` bằng `python3 tools/map-from-pdf.py Khu-A-.pdf docs/map/vhcg 80 330 1840 1250`. Căn thuộc phân khu khác (VN, AS, TĐX...) chưa có trên bản đồ; nút VOS chỉ hiện khi dự án có căn VOS.
  - Dự án chưa có bản đồ: tab vẫn là thư viện file mặt bằng như dưới đây.
- **Thư viện mặt bằng** (dự án chưa có bản đồ): thư viện file mặt bằng và layout thiết kế, chia nhóm Mặt bằng tổng thể / Phân khu, tiện ích / Sản phẩm, thiết kế / Tài liệu mặt bằng; mỗi thẻ có nút Phóng to và Ảnh gốc. Tự gom ảnh trong mục Mặt bằng, Phân khu của trang dự án và ảnh có chú thích (alt) chứa "mặt bằng", "layout", "thiết kế", "sơ đồ", "kiến trúc". Thêm ảnh: chèn vào trang dự án với chú thích như trên; thêm file PDF/Drive: khai báo ở `layouts` trong `docs/embed.js`.
- **Tài liệu**: tự liệt kê link PDF, Google Drive, Google Docs có trong trang dự án; thêm tài liệu riêng ở `docs` trong cấu hình `embed.js`.
- **Tin tức**: tự lấy bài viết trên website theo cụm từ trong `newsSearch` (bài có tên dự án trong tiêu đề xếp trước).
- Đổi tên, thứ tự hoặc bỏ tab: sửa danh sách `tabs` trong `docs/embed.js` rồi tạo lại đoạn mã WordPress (`node tools/build-wordpress.mjs`).

### Các khối "Skin" trên trang Bảng hàng (thêm ngày 13/11/2026)

Trang https://adongland.vn/bang-hang/ có thêm 3 khối mã vẽ lại giao diện một số tab (không phải mã trong `docs/embed.js`): Skin tab Tổng quan, Skin tab Mặt bằng Layout, Skin tab Chính sách bán hàng. Khi dán lại mã bảng hàng thì giữ nguyên các khối này. Khối Skin tab Mặt bằng chỉ vẽ vào khung bài viết của tab, nên không đè lên bản đồ Mặt bằng quỹ căn của Saigon Park.

- `wordpress/skin-tab-mat-bang-v1.5.html`: bản sửa của khối Skin tab Mặt bằng, chỉ dựng tab Mặt bằng; tab Tài liệu dùng 6 nút thư mục Drive (`docButtons`). Bản v1.4 cũ vẽ đè lên tab Tài liệu.

### Giá TTS, Giá TTTĐ, Quỹ căn

- Thêm cột tiêu đề bắt đầu bằng **"Giá TTS"** hoặc **"Giá TTTĐ"** vào tab giỏ hàng là bảng hàng tự hiện các giá này, không cần sửa mã.
- **Quỹ căn Sơ cấp / Thứ cấp**: nếu tab có cột "Quỹ căn" thì lấy theo cột đó; nếu không, STK hoặc ghi chú chứa từ trong `publicSite.primaryKeywords` (CĐT, chủ đầu tư, sơ cấp, Berjaya) là Sơ cấp, còn lại là Thứ cấp. Thêm tên quỹ chủ đầu tư vào danh sách này trong `Config.gs` khi cần.

### Đo lường (Google Tag Manager / GA4)

Bảng hàng đẩy sự kiện `adl_bang_hang` vào `dataLayer` nếu website có cài Google Tag Manager. Biến `adl_action` cho biết khách làm gì: `xem_can`, `goi`, `zalo`, `phieu_tinh_gia`, `chi_can`, `thong_tin_du_an`, `chia_se`, `gui_thong_tin`; kèm `adl_project`, `adl_unit` (mã căn), `adl_price`. Trong GTM: tạo trigger Custom Event tên `adl_bang_hang`, tạo các biến Data Layer tương ứng, rồi gửi sự kiện GA4. Website chưa cài GTM thì bảng hàng vẫn chạy bình thường.

## Ảnh thư mục phiếu tính giá trong chi tiết căn

- Mục Thông tin căn có nút **Layout** mở thư mục layout của phân khu căn đó (`layoutLinks` trong `docs/embed.js`: Saigon Park theo phân khu Ivy Park, Global Park; Green Paradise một thư mục chung cho mọi phân khu, khai báo bằng khóa `*`). Phân khu chưa có link thì nút hiện **Chỉ căn** như trước.

- Khung ảnh trong chi tiết căn là slide lướt ngang các ảnh trong thư mục phiếu tính giá (cột PTG) của căn: ảnh vẽ căn đứng đầu (file trùng link ảnh chỉ căn, hoặc tên bắt đầu "VẼ CĂN" hay chứa mã căn), tiếp theo là phiếu giá thanh toán chuẩn (TTC hoặc "CHUẨN"), thanh toán sớm (TTS hoặc "SỚM"), vay ("VAY 30TH" = vay 30 tháng, "VAY 70 18" = vay 70% trong 18 tháng), rồi các ảnh khác. Bấm ảnh để xem toàn màn hình; file PDF mở trên Drive.
- Danh sách file lấy qua `?api=ptg&f=<id thư mục>` của Apps Script công khai (`ptgResponse_`): chỉ trả thư mục có trong link PTG của bảng hàng công khai, lưu tạm 30 phút; trình duyệt nhớ thêm 3 giờ.
- Cần quyền **Drive chỉ đọc** (`drive.readonly`, khai báo trong `appsscript.json`). Sau khi đẩy mã lên, mở dự án công khai trong trình soạn thảo Apps Script, chọn hàm `capQuyenAnhPTG`, bấm **Chạy** và cho phép, rồi mới triển khai bản mới (triển khai trước khi cấp quyền thì web app báo lỗi).
- Ảnh tải từ `lh3.googleusercontent.com` với `referrerpolicy="no-referrer"` (Google chặn ảnh khi trang gửi kèm địa chỉ website). Thư mục và ảnh cần chia sẻ "Bất kỳ ai có đường liên kết".

## Bản đang chạy

- Dự án Apps Script: **Giỏ hàng Á Đông Land**, tạo ngày 04/11/2026 trên tài khoản `tranductuan06@gmail.com`. Mở để sửa tại `https://script.google.com/d/1dQF-b0wb7FiatIk102i5If10gvQzCI4WYGik-AG23-wN_89Q0IamweX6/edit`.
- Lần triển khai nội bộ hiện tại: @6 "Giá TTS, TTTĐ, Quỹ căn, hotline mới" (cùng link với @1). Web app chạy dưới tài khoản trên, người dùng cần đăng nhập Google để mở.
- Dự án công khai: **Bảng hàng công khai Á Đông Land**, script ID `112W2VPk53f-7NyYsZva1mFYMXcEnNESx7s-nMiRcp8NBqpP1bGMhCj2K`, triển khai @9 truy cập ẩn danh (có quyền Drive chỉ đọc cho ảnh thư mục phiếu tính giá). Link `/exec` của dự án này nằm trong `docs/config.js` (chỉ trả dữ liệu đã lọc nên để công khai được).
- Link web app (`.../exec`) xem trong dự án: **Triển khai → Quản lý các lần triển khai**. Không ghi link vào repo để tránh lộ giỏ hàng.
- Cập nhật bản mới bằng clasp: tạo `apps-script/.clasp.json` với `{"scriptId": "1dQF-b0wb7FiatIk102i5If10gvQzCI4WYGik-AG23-wN_89Q0IamweX6", "rootDir": "."}`, chạy `clasp push`, rồi `clasp update-deployment <deploymentId>` để giữ nguyên link.

## Triển khai (khoảng 10 phút)

1. Vào <https://script.google.com>, chọn **Dự án mới**, đặt tên "Giỏ hàng ADL".
2. Tạo các tệp và dán nội dung từ thư mục `apps-script/`:
   - `Code.gs`, `Config.gs` (Tệp → + → Tập lệnh)
   - `Index.html` (Tệp → + → HTML, đặt tên `Index`)
3. Bật hiển thị manifest (⚙ Cài đặt dự án → "Hiển thị tệp kê khai appsscript.json") rồi dán `appsscript.json`.
4. **Đặt quyền truy cập**: mở `Code.gs`, trong hàm `setupAccess` sửa danh sách admin và mã PIN (mỗi người một mã, ít nhất 6 số), điền `viewPin` nếu muốn sale/CTV phải nhập mã xem. Chọn hàm `setupAccess` → **Chạy** → cấp quyền. Sau đó **xóa các PIN khỏi mã** (thay bằng `'xxxxxx'`) để không lộ khi chia sẻ dự án.
5. **Triển khai** → **Tùy chọn triển khai mới** → loại **Ứng dụng web**:
   - Thực thi dưới dạng: **Tôi** (tài khoản có quyền sửa 2 file sheet)
   - Người có quyền truy cập: **Bất kỳ ai**
6. Copy URL `/exec` và gửi cho team.

Khi sửa mã hoặc cấu hình: **Triển khai → Quản lý các lần triển khai → Chỉnh sửa → Phiên bản mới** để giữ nguyên URL.

**Nâng cấp từ bản 1:** dán đè 4 tệp, chạy `setupAccess` một lần (PIN cũ `ADMIN_PIN` sẽ được thay), rồi triển khai phiên bản mới. Lần mở đầu tiên app chỉ chụp ảnh giỏ hàng; biến động được ghi từ lần tải sau.

### Triển khai bằng clasp (tùy chọn)

```bash
npm i -g @google/clasp && clasp login
cd apps-script
clasp create --type webapp --title "Giỏ hàng ADL" --rootDir .
clasp push && clasp deploy
```

## Cấu hình

Mọi thiết lập nằm trong `apps-script/Config.gs`:

- Thêm hoặc bớt tab giỏ hàng: `sources` của từng dự án (`editable`, `enabled`).
- Thêm dự án mới: thêm một phần tử vào `projects` với `spreadsheetId` của file sheet.
- Bảng tham khảo ở tab "Thông tin cọc": `references`.
- Thời hạn giữ căn mặc định (`lockHours`), số ngày biến động (`feedDays`), nhãn MỚI (`recentHours`).
- File VHSGP còn có tab `VHCG ADL` (giỏ độc quyền Green Paradise). Nếu tab đó còn dùng, bỏ dấu `//` ở dòng mẫu trong cấu hình VHCG.

## Xem thử không cần Google

Mở trực tiếp `apps-script/Index.html` bằng trình duyệt. App chạy với **dữ liệu mẫu**; PIN admin thử: `000000`.
