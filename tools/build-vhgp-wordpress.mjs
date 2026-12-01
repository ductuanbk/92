// Tạo wordpress/vinhomesgreensparadise-trang-chu.html: toàn bộ trang docs/vhgp/index.html (kèm bảng hàng
// docs/embed.js) thành MỘT đoạn mã dán vào WordPress, chạy trong Shadow DOM để CSS theme không làm vỡ trang.
// Chạy: npm i --no-save terser (một lần) rồi node tools/build-vhgp-wordpress.mjs
// Ảnh tải từ jsDelivr theo mã commit gần nhất có sửa docs/vhgp/img: commit và push ảnh TRƯỚC khi build.
import { readFileSync, writeFileSync } from 'node:fs';
import { execSync } from 'node:child_process';
import { minify } from 'terser';

const read = (p) => readFileSync(new URL('../' + p, import.meta.url), 'utf8');
const page = read('docs/vhgp/index.html');
const between = (s, a, b) => {
  const i = s.indexOf(a), j = s.indexOf(b, i + a.length);
  if (i < 0 || j < 0) throw new Error('Không tìm thấy đoạn ' + a);
  return s.slice(i + a.length, j);
};

const dirty = execSync('git status --porcelain docs/vhgp/img', { encoding: 'utf8' }).trim();
if (dirty) throw new Error('Ảnh trong docs/vhgp/img chưa commit:\n' + dirty);
const commit = execSync('git log -1 --format=%H -- docs/vhgp/img', { encoding: 'utf8' }).trim();
const IMG = 'https://cdn.jsdelivr.net/gh/ductuanbk/92@' + commit + '/docs/vhgp/img/';
const withImg = (s) => s.replace(/(["'(\s,])img\//g, '$1' + IMG);

const css = withImg(between(page, '<style>', '</style>'))
  .replace(/\/\*[\s\S]*?\*\//g, '').replace(/\s*\n\s*/g, '').replace(/\s*([{};,])\s*/g, '$1');
let html = withImg(between(page, '<!--VH-->', '<!--/VH-->'))
  .replace(/<!--BH-->[\s\S]*?<!--\/BH-->/, '<slot name="bh"></slot>')
  .replace(/<!--[\s\S]*?-->/g, '').replace(/\n\s*/g, '\n');
const main = (await minify(withImg(between(page, '<script id="vhgp-main">', '</script>')), { compress: true, mangle: true, format: { comments: false } })).code;
const embed = (await minify(read('docs/embed.js'), { compress: true, mangle: true, format: { comments: false } })).code;
const fonts = between(page, '<link rel="stylesheet" href="', '"');

const payload = JSON.stringify({ c: css, h: html, m: main, e: embed, f: fonts });
const b64 = Buffer.from(payload, 'utf8').toString('base64');
// Đoạn nạp cố ý không có các ký tự & < > ' " -- để WordPress/Flatsome không có gì để đổi (xem tools/build-wordpress.mjs).
const loader = '(function(){if(window.__vhgpWp)return;var host=document.querySelector(`[data-vhgp]`);if(!host)return;window.__vhgpWp=1;' +
  'var b=atob(`' + b64 + '`),u=new Uint8Array(b.length);for(var i=0;i!==b.length;i++)u[i]=b.charCodeAt(i);' +
  'var P=JSON.parse(new TextDecoder(`utf-8`).decode(u));' +
  'if(!document.querySelector(`link[data-vhgp-font]`)){var l=document.createElement(`link`);l.rel=`stylesheet`;l.href=P.f;l.setAttribute(`data-vhgp-font`,``);document.head.appendChild(l)}' +
  'var sh=host.attachShadow({mode:`open`}),st=document.createElement(`style`),t=document.createElement(`template`);st.textContent=P.c;t.innerHTML=P.h;sh.appendChild(st);sh.appendChild(t.content);' +
  // Tràn hết bề ngang màn hình dù phần tử HTML nằm trong cột có giới hạn chiều rộng của theme.
  'function fit(){host.style.marginLeft=`0px`;host.style.width=`auto`;host.style.maxWidth=`none`;var W=document.documentElement.clientWidth,x=host.getBoundingClientRect().left;host.style.marginLeft=(0-x)+`px`;host.style.width=W+`px`}' +
  'fit();window.addEventListener(`resize`,fit);window.addEventListener(`load`,fit);' +
  'window.__VHGP_ROOT=sh;window.__VHGP_HOST=host;window.__VHGP_EMBED=function(){(new Function(P.e))()};(new Function(P.m))()})()';
const bad = loader.match(/[&<>'"\n]|--/);
if (bad) throw new Error('Đoạn nạp còn ký tự WordPress có thể đổi: ' + bad[0]);

const out = `<!-- TRANG CHỦ VINHOMESGREENSPARADISE.VN (Á Đông Land) – dán toàn bộ vào MỘT phần tử HTML của Flatsome (Add Elements › Content › HTML) hoặc khối "HTML tùy chỉnh". Trang nên dùng mẫu "Page - No Header / No Footer" vì đoạn mã đã có thanh menu và chân trang riêng. Không sửa dòng script. Ảnh: commit ${commit.slice(0, 7)}. Tạo ngày ${new Date().toISOString().slice(0, 10)}. -->
<link rel="preconnect" href="https://script.google.com"><link rel="preconnect" href="https://script.googleusercontent.com"><link rel="preconnect" href="https://cdn.jsdelivr.net"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<div data-vhgp style="display:block;min-height:100vh;background:#0b2a2f"><p style="margin:0;padding:120px 24px;text-align:center;color:#d7e3e0;font:16px/1.6 Arial,sans-serif">Vinhomes Green Paradise Cần Giờ: quỹ căn, giá, mặt bằng. Đang tải trang... Nếu dòng này không mất sau vài giây, vui lòng gọi 0901 30 30 92.</p><div slot="bh" data-adl-bang-hang data-du-an="VHCG" data-tieu-de="0" id="adlBox"><p style="margin:0;padding:80px 24px;text-align:center;color:#7f8b8c;font:14px Arial,sans-serif">Đang tải bảng hàng Vinhomes Green Paradise...</p></div></div>
<script data-cfasync="false" data-no-optimize="1" data-no-defer="1" data-no-minify="1" data-noptimize="1" nowprocket>${loader}</script>
`;
writeFileSync(new URL('../wordpress/vinhomesgreensparadise-trang-chu.html', import.meta.url), out);
console.log('OK', (out.length / 1024).toFixed(1) + ' KB, ảnh từ commit ' + commit.slice(0, 7));
