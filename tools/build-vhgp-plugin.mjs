// Tạo wordpress/vhgp-landing.zip: plugin WordPress trả trang Vinhomes Green Paradise dựng sẵn HTML phía máy chủ.
// Gói gồm: vhgp-landing.php (mã plugin), page.html (= docs/vhgp/index.html), assets/img (ảnh), assets/fonts (font), assets/embed.js (bảng hàng).
// Chạy: node tools/build-vhgp-plugin.mjs   (cần lệnh zip). Cài: WordPress › Plugin › Cài mới › Tải plugin lên.
import { cpSync, mkdtempSync, mkdirSync, rmSync, existsSync, statSync, readFileSync } from 'node:fs';
import { execFileSync } from 'node:child_process';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath(new URL('..', import.meta.url));
const page = readFileSync(join(root, 'docs/vhgp/index.html'), 'utf8');
for (const mark of ['<!--S:live-->', '<!--S:kpis-->', '<!--S:table-->', "'../embed.js'"]) {
  if (!page.includes(mark)) throw new Error('docs/vhgp/index.html thiếu ' + mark + ' (plugin cần để điền số liệu)');
}
const tmp = mkdtempSync(join(tmpdir(), 'vhgp-'));
const dir = join(tmp, 'vhgp-landing');
mkdirSync(join(dir, 'assets'), { recursive: true });
cpSync(join(root, 'wordpress/vhgp-landing/vhgp-landing.php'), join(dir, 'vhgp-landing.php'));
cpSync(join(root, 'docs/vhgp/index.html'), join(dir, 'page.html'));
cpSync(join(root, 'docs/vhgp/img'), join(dir, 'assets/img'), { recursive: true });
cpSync(join(root, 'docs/vhgp/fonts'), join(dir, 'assets/fonts'), { recursive: true });
cpSync(join(root, 'docs/embed.js'), join(dir, 'assets/embed.js'));
const out = join(root, 'wordpress/vhgp-landing.zip');
if (existsSync(out)) rmSync(out);
execFileSync('zip', ['-qr9X', out, 'vhgp-landing'], { cwd: tmp });
rmSync(tmp, { recursive: true, force: true });
console.log('OK', (statSync(out).size / 1024 / 1024).toFixed(2) + ' MB →', out);
