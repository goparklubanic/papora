import { Terminal } from '@xterm/xterm';
import { FitAddon } from '@xterm/addon-fit';
import { WebLinksAddon } from '@xterm/addon-web-links';
import '@xterm/xterm/css/xterm.css';

const el = document.getElementById('stamplat');
const execUrl = el.dataset.execUrl;
const host = el.dataset.host || 'laravel';
const commands = JSON.parse(el.dataset.commands || '[]');
const csrf = document.querySelector('meta[name="csrf-token"]').content;

// ---------- Inisialisasi xterm.js ----------
const term = new Terminal({
    cursorBlink: true,
    fontFamily: '"Ubuntu Mono", "DejaVu Sans Mono", Menlo, Consolas, monospace',
    fontSize: 16,
    lineHeight: 1.15,
    scrollback: 2000,
    theme: {
        background: '#2b0a22',
        foreground: '#eeeeec',
        cursor: '#eeeeec',
        selectionBackground: '#5a2a4f',
        green: '#8ae234',
        blue: '#729fcf',
        red: '#ef2929',
    },
});

const fit = new FitAddon();
term.loadAddon(fit);
term.loadAddon(new WebLinksAddon());
term.open(el);
fit.fit();
new ResizeObserver(() => fit.fit()).observe(el);

// ---------- State ----------
const PROMPT = `\x1b[1;32mguest@${host}\x1b[0m:\x1b[1;34m~\x1b[0m$ `;
const history = [];
let hIdx = 0;
let draft = '';
let buffer = '';
let cursor = 0;
let busy = false;
let controller = null;

const showPrompt = () => term.write(PROMPT);

function redraw() {
    term.write('\r\x1b[2K' + PROMPT + buffer);
    const back = buffer.length - cursor;
    if (back > 0) term.write(`\x1b[${back}D`);
}

function setBuffer(text) {
    buffer = text;
    cursor = text.length;
    redraw();
}

function insert(text) {
    buffer = buffer.slice(0, cursor) + text + buffer.slice(cursor);
    cursor += text.length;
    redraw();
}

// ---------- Perintah lokal (tanpa request ke server) ----------
const local = {
    help() {
        term.writeln('Perintah lokal : help, clear, history');
        term.writeln('Perintah server:');
        commands.forEach(c => term.writeln('  ' + c));
        term.writeln('\x1b[90mTab = lengkapi, ↑/↓ = riwayat, Ctrl+C = batalkan, Ctrl+L = bersihkan\x1b[0m');
    },
    clear() {
        term.write('\x1b[2J\x1b[3J\x1b[H');
    },
    history() {
        history.forEach((h, i) => term.writeln(String(i + 1).padStart(4) + '  ' + h));
    },
};

// ---------- Kirim perintah ke Laravel ----------
async function runRemote(line) {
    busy = true;
    controller = new AbortController();

    try {
        const res = await fetch(execUrl, {
            method: 'POST',
            signal: controller.signal,
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ command: line }),
        });

        if (res.status === 419) {
            term.writeln('\x1b[31mSesi kedaluwarsa. Muat ulang halaman.\x1b[0m');
        } else if (res.status === 429) {
            term.writeln('\x1b[31mTerlalu banyak perintah. Tunggu sebentar.\x1b[0m');
        } else if (!res.ok) {
            term.writeln(`\x1b[31mServer menjawab ${res.status}.\x1b[0m`);
        } else if (!(res.headers.get('content-type') || '').includes('application/json')) {
            const where = res.redirected ? `dialihkan ke ${res.url}` : res.url;
            console.error('[stamplat] Respons bukan JSON:', res.status, where, (await res.text()).slice(0, 300));
            term.writeln(`\x1b[31mRespons bukan JSON (status ${res.status}, ${where}). Lihat Console browser.\x1b[0m`);
        } else {
            const { output } = await res.json();
            if (output) term.write(output.endsWith('\n') ? output : output + '\r\n');
        }
    } catch (e) {
        if (e.name === 'AbortError') {
            term.write('^C\r\n');
        } else {
            console.error('[stamplat] Request gagal:', execUrl, e);
            term.writeln(`\x1b[31mGagal menghubungi server (${e.message}). Lihat tab Network/Console.\x1b[0m`);
        }
    } finally {
        busy = false;
        controller = null;
        showPrompt();
    }
}

async function submit() {
    term.write('\r\n');
    const line = buffer.trim();
    buffer = '';
    cursor = 0;

    if (!line) return showPrompt();

    history.push(line);
    hIdx = history.length;

    if (local[line]) {
        local[line]();
        return showPrompt();
    }
    await runRemote(line);
}

// ---------- Tab completion ----------
function complete() {
    const all = [...Object.keys(local), ...commands];
    const matches = all.filter(c => c.startsWith(buffer));
    if (!matches.length) return;

    if (matches.length === 1) return setBuffer(matches[0]);

    const common = matches.reduce((a, b) => {
        let i = 0;
        while (i < a.length && a[i] === b[i]) i++;
        return a.slice(0, i);
    });
    if (common.length > buffer.length) return setBuffer(common);

    term.write('\r\n' + matches.join('  ') + '\r\n' + PROMPT + buffer);
}

// ---------- Input keyboard ----------
term.onData(data => {
    if (busy) {
        if (data === '\x03') controller?.abort();
        return;
    }

    switch (data) {
        case '\r':
            return submit();
        case '\x7f': // Backspace
            if (cursor > 0) {
                buffer = buffer.slice(0, cursor - 1) + buffer.slice(cursor);
                cursor--;
                redraw();
            }
            return;
        case '\x1b[3~': // Delete
            if (cursor < buffer.length) {
                buffer = buffer.slice(0, cursor) + buffer.slice(cursor + 1);
                redraw();
            }
            return;
        case '\x1b[D': // Kiri
            if (cursor > 0) { cursor--; term.write('\x1b[D'); }
            return;
        case '\x1b[C': // Kanan
            if (cursor < buffer.length) { cursor++; term.write('\x1b[C'); }
            return;
        case '\x1b[H':
        case '\x01': // Home / Ctrl+A
            cursor = 0; return redraw();
        case '\x1b[F':
        case '\x05': // End / Ctrl+E
            cursor = buffer.length; return redraw();
        case '\x1b[A': // Riwayat sebelumnya
            if (hIdx === history.length) draft = buffer;
            if (hIdx > 0) { hIdx--; setBuffer(history[hIdx]); }
            return;
        case '\x1b[B': // Riwayat berikutnya
            if (hIdx < history.length) {
                hIdx++;
                setBuffer(hIdx === history.length ? draft : history[hIdx]);
            }
            return;
        case '\x03': // Ctrl+C
            term.write('^C\r\n');
            buffer = ''; cursor = 0;
            return showPrompt();
        case '\x0c': // Ctrl+L
            local.clear();
            return redraw();
        case '\t':
            return complete();
    }

    if (data.startsWith('\x1b')) return; // abaikan escape sequence lain

    // Teks biasa atau hasil paste: buang karakter kontrol dan baris baru.
    const clean = data.replace(/[\r\n]+/g, ' ').replace(/[\x00-\x1f\x7f]/g, '');
    if (clean) insert(clean);
});

// ---------- Banner ----------
term.writeln('\x1b[1mLaravel + xterm.js\x1b[0m');
term.writeln('\x1b[90mKetik "help" untuk melihat perintah yang diizinkan.\x1b[0m\r\n');
showPrompt();
term.focus();
