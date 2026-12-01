// Tạo wordpress/adl-home.zip: plugin trang chủ adongland.vn mới (HTML dựng sẵn phía máy chủ).
// Chạy sau python3 tools/adl-home/build.py:  node tools/build-adl-home-plugin.mjs   (cần lệnh zip)
import { cpSync, mkdtempSync, mkdirSync, rmSync, existsSync, statSync, readFileSync } from 'node:fs';
import { execFileSync } from 'node:child_process';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath(new URL('..', import.meta.url));
const page = readFileSync(join(root, 'docs/adl/index.html'), 'utf8');
for (const mark of ['<!--S:ticker-->', '<!--S:posts-->', '<!--S:inv-VHSGP-->', '<!--S:kp-VHCG-->']) {
  if (!page.includes(mark)) throw new Error('docs/adl/index.html thiếu ' + mark);
}
const tmp = mkdtempSync(join(tmpdir(), 'adlh-'));
const dir = join(tmp, 'adl-home');
mkdirSync(join(dir, 'assets'), { recursive: true });
cpSync(join(root, 'wordpress/adl-home/adl-home.php'), join(dir, 'adl-home.php'));
cpSync(join(root, 'docs/adl/index.html'), join(dir, 'page.html'));
cpSync(join(root, 'docs/adl/img'), join(dir, 'assets/img'), { recursive: true });
cpSync(join(root, 'docs/adl/fonts'), join(dir, 'assets/fonts'), { recursive: true });
const out = join(root, 'wordpress/adl-home.zip');
if (existsSync(out)) rmSync(out);
execFileSync('zip', ['-qr9X', out, 'adl-home'], { cwd: tmp });
rmSync(tmp, { recursive: true, force: true });
console.log('OK', (statSync(out).size / 1024).toFixed(0) + ' KB →', out);
