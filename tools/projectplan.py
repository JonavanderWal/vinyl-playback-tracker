"""Leest docs/02-projectplan/projectplan.md en maakt daaruit backlog.csv en (met --pdf) projectplan.pdf.
Met --board worden de taken op het takenbord (GitHub Project 1) gelijkgezet: titel, week, uren en status.

Gebruik (vanuit de projectmap):
    python tools/projectplan.py            alleen backlog.csv bijwerken
    python tools/projectplan.py --pdf      ook projectplan.pdf maken (via Microsoft Edge)
    python tools/projectplan.py --board    ook het takenbord bijwerken (via de GitHub CLI)

Statussen (To do / Doing / Done) staan in de kolom Status van backlog.csv: pas die daar aan.
Taken komen uit de tabel in hoofdstuk 4 van projectplan.md; een nieuwe taak krijgt status To do.
"""
import csv, html, json, os, re, subprocess, sys, tempfile

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
MD = os.path.join(ROOT, 'docs', '02-projectplan', 'projectplan.md')
CSV = os.path.join(ROOT, 'docs', '02-projectplan', 'backlog.csv')
PDF = os.path.join(ROOT, 'docs', '02-projectplan', 'projectplan.pdf')
EDGE = r'C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe'
GH = r'C:\Program Files\GitHub CLI\gh.exe'
PID = 'PVT_kwHOEVMhss4BtLuB'; STATUS_F = 'PVTSSF_lAHOEVMhss4BtLuBzhrWYxQ'
OPT = {'To do': 'ce9a357d', 'Doing': 'ab9073fd', 'Done': '95142c54'}
WEEK_F = 'PVTF_lAHOEVMhss4BtLuBzhrWY7w'; UREN_F = 'PVTF_lAHOEVMhss4BtLuBzhrWZAY'


def parse(md):
    """Blokken: ('title'|'h1'|'h2'|'p'|'ul'|'table', inhoud)."""
    blocks, lines, i = [], md.splitlines(), 0
    while i < len(lines):
        l = lines[i]
        if l.startswith('|'):
            rows = []
            while i < len(lines) and lines[i].startswith('|'):
                cells = [c.strip() for c in lines[i].strip().strip('|').split('|')]
                if not all(re.fullmatch(r'-+', c) for c in cells):
                    rows.append(cells)
                i += 1
            blocks.append(('table', rows)); continue
        if l.startswith('- '):
            items = []
            while i < len(lines) and lines[i].startswith('- '):
                items.append(lines[i][2:]); i += 1
            blocks.append(('ul', items)); continue
        if l.startswith('### '): blocks.append(('h2', l[4:]))
        elif l.startswith('## '): blocks.append(('h1', l[3:]))
        elif l.startswith('# '): blocks.append(('title', l[2:]))
        elif l.strip(): blocks.append(('p', l))
        i += 1
    return blocks


def table_after(blocks, heading):
    for k, (t, v) in enumerate(blocks):
        if t in ('h1', 'h2') and v == heading:
            return next(b[1] for b in blocks[k + 1:] if b[0] == 'table')
    raise KeyError(heading)


def tasks(blocks):
    rows = table_after(blocks, '4. Taken en urenschatting')[1:]
    return [(r[0], r[1], r[2]) for r in rows if r[0] != 'Totaal' and r[1] != 'Elke week']


def num(s):
    return float(s.replace(',', '.'))


def fmt(h):
    return str(int(h)) if float(h).is_integer() else str(h).replace('.', ',')


# ---------- PDF ----------
PRIO = {'Moet': 'moet', 'Zou moeten': 'zou', 'Kan': 'kan', 'Niet': 'niet'}
CSS = '''
@page { size: A4; margin: 18mm 16mm 18mm 16mm;
  @bottom-right { content: counter(page) " / " counter(pages); font: 9pt Segoe UI, Arial; color: #888; } }
* { box-sizing: border-box; }
body { font-family: "Segoe UI", Arial, sans-serif; font-size: 10pt; line-height: 1.45; color: #1d2330; margin: 0; }
.cover { border-bottom: 3px solid #1f3864; padding-bottom: 12px; margin-bottom: 18px; }
.cover .kicker { font-size: 9pt; letter-spacing: .12em; text-transform: uppercase; color: #6b7280; }
.cover h1 { font-size: 24pt; margin: 4px 0 6px; color: #1f3864; }
.cover .meta { color: #4b5563; font-size: 9.5pt; }
.stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin: 14px 0 4px; }
.stats div { background: #eef2f9; border-radius: 6px; padding: 8px 10px; }
.stats b { display: block; font-size: 16pt; color: #1f3864; line-height: 1.1; }
.stats span { font-size: 8.5pt; color: #4b5563; }
h2 { font-size: 13.5pt; color: #1f3864; margin: 20px 0 6px; padding-bottom: 3px; border-bottom: 1px solid #d5dbe6; break-after: avoid; }
h3 { font-size: 11pt; margin: 12px 0 5px; color: #2e4a7d; break-after: avoid; }
p { margin: 0 0 7px; } ul { margin: 0 0 8px; padding-left: 18px; } li { margin-bottom: 3px; }
table { width: 100%; border-collapse: collapse; margin: 4px 0 10px; font-size: 9pt; }
thead { display: table-header-group; }
th { background: #1f3864; color: #fff; text-align: left; font-weight: 600; padding: 5px 7px; }
td { padding: 4px 7px; border-bottom: 1px solid #e3e7ef; vertical-align: top; }
tr { break-inside: avoid; }
tbody tr:nth-child(even) td { background: #f7f9fc; }
tr.total td { font-weight: 700; background: #eef2f9 !important; border-top: 2px solid #1f3864; }
tr.newweek td { border-top: 2px solid #b9c3d6; }
tr.ziek td { color: #8a5a00; background: #fff6dd !important; font-style: italic; }
table.eisen td:first-child { width: 38px; color: #6b7280; font-weight: 600; }
table.eisen td:last-child { width: 88px; }
table.taken td:nth-child(2), table.taken td:nth-child(3), table.taken th:nth-child(2), table.taken th:nth-child(3) { width: 62px; text-align: center; }
table.weken td:first-child { width: 42px; text-align: center; font-weight: 600; }
table.weken td:last-child { width: 46px; text-align: center; }
table.risico td:nth-child(2) { width: 92px; white-space: nowrap; }
.tag { display: inline-block; padding: 1px 7px; border-radius: 10px; font-size: 8pt; font-weight: 600; }
.tag.moet { background: #dcebdc; color: #1f6b2a; } .tag.zou { background: #fff1cc; color: #8a5a00; }
.tag.kan { background: #e3ecfa; color: #2e4a7d; } .tag.niet { background: #eceff3; color: #6b7280; }
'''


def render_table(rows, cls):
    e = html.escape
    head, body = rows[0], rows[1:]
    out = [f'<table class="{cls}"><thead><tr>' + ''.join(f'<th>{e(h)}</th>' for h in head) + '</tr></thead><tbody>']
    prev = None
    for r in body:
        trc = ''
        if r[0] == 'Totaal': trc = ' class="total"'
        elif cls == 'weken' and r[-1] == '0': trc = ' class="ziek"'
        elif cls == 'taken' and r[1] != prev:
            if prev is not None: trc = ' class="newweek"'
            prev = r[1]
        cells = ''.join(f'<td><span class="tag {PRIO[c]}">{e(c)}</span></td>' if head[i] == 'Prioriteit' and c in PRIO else f'<td>{e(c)}</td>' for i, c in enumerate(r))
        out.append(f'<tr{trc}>{cells}</tr>')
    return '\n'.join(out) + '</tbody></table>'


def build_pdf(blocks):
    e = html.escape
    title = next(v for t, v in blocks if t == 'title')
    meta = next(v for t, v in blocks if t == 'p')
    ts = tasks(blocks)
    total = table_after(blocks, '4. Taken en urenschatting')[-1][2]
    eisen = table_after(blocks, 'Functionele eisen (wat de app doet)')[1:] + table_after(blocks, 'Technische eisen (hoe ik het bouw)')[1:]
    moet = sum(1 for r in eisen if r[2] == 'Moet')
    weeks = len(table_after(blocks, '5. Planning per week')) - 2
    parts, seen_meta, heading = [], False, ''
    for t, v in blocks:
        if t == 'title': continue
        if t == 'p' and not seen_meta: seen_meta = True; continue
        if t in ('h1', 'h2'): heading = v
        if t == 'h1': parts.append(f'<h2>{e(v)}</h2>')
        elif t == 'h2': parts.append(f'<h3>{e(v)}</h3>')
        elif t == 'p': parts.append(f'<p>{e(v)}</p>')
        elif t == 'ul': parts.append('<ul>' + ''.join(f'<li>{e(x)}</li>' for x in v) + '</ul>')
        elif t == 'table':
            cls = {'4. Taken en urenschatting': 'taken', '5. Planning per week': 'weken', '6. Risico’s': 'risico'}.get(heading, 'eisen')
            parts.append(render_table(v, cls))
    name = title.replace('Projectplan ', '')
    doc = f'''<!doctype html><html lang="nl"><head><meta charset="utf-8"><title>{e(title)}</title><style>{CSS}</style></head><body>
<div class="cover"><div class="kicker">Projectplan · proefexamen</div><h1>{e(name)}</h1>
<div class="meta">{e(meta)}</div>
<div class="stats"><div><b>{weeks}</b><span>weken</span></div><div><b>{len(ts)}</b><span>taken</span></div>
<div><b>{e(total)}</b><span>uur in totaal</span></div><div><b>{len(eisen)}</b><span>eisen, waarvan {moet} Moet</span></div></div></div>
{''.join(parts)}</body></html>'''
    tmp = os.path.join(tempfile.gettempdir(), 'projectplan.html')
    open(tmp, 'w', encoding='utf-8').write(doc)
    subprocess.run([EDGE, '--headless=new', '--disable-gpu', '--no-pdf-header-footer', f'--print-to-pdf={PDF}',
                    'file:///' + tmp.replace(os.sep, '/')], capture_output=True)


def main():
    blocks = parse(open(MD, encoding='utf-8').read())
    status = {}
    if os.path.exists(CSV):
        with open(CSV, encoding='utf-8-sig') as f:
            status = {r['Taak']: r['Status'] for r in csv.DictReader(f, delimiter=';')}
    rows = [(i, t, int(w), num(h), status.get(t, 'To do')) for i, (t, w, h) in enumerate(tasks(blocks), 1)]
    with open(CSV, 'w', encoding='utf-8-sig', newline='') as f:
        w = csv.writer(f, delimiter=';'); w.writerow(['Nr', 'Taak', 'Week', 'Uren', 'Status'])
        for i, t, wk, h, s in rows: w.writerow([i, t, wk, fmt(h), s])
    if '--pdf' in sys.argv: build_pdf(blocks)
    if '--board' in sys.argv: sync_board(rows)
    print('klaar:', len(rows), 'taken')


def sync_board(rows):
    def gh(*a):
        r = subprocess.run([GH, *a], capture_output=True, text=True, encoding='utf-8')
        if r.returncode: raise SystemExit('gh: ' + r.stderr)
        return r.stdout
    items = json.loads(gh('project', 'item-list', '1', '--owner', '@me', '--limit', '200', '--format', 'json'))['items']
    by_nr = {int(i['title'].split('.', 1)[0]): i for i in items}
    for i, t, wk, h, s in rows:
        title = f'{i}. {t}'; it = by_nr.get(i)
        if it is None:
            it = json.loads(gh('project', 'item-create', '1', '--owner', '@me', '--title', title, '--format', 'json'))
            it.update(status=None, week=None, uren=None); print('nieuw:', title)
        elif it['title'] != title:
            gh('project', 'item-edit', '--id', it['content']['id'], '--title', title); print('hernoemd:', title)
        if it.get('status') != s:
            gh('project', 'item-edit', '--id', it['id'], '--project-id', PID, '--field-id', STATUS_F, '--single-select-option-id', OPT[s])
        if it.get('week') != wk:
            gh('project', 'item-edit', '--id', it['id'], '--project-id', PID, '--field-id', WEEK_F, '--number', str(wk))
        if it.get('uren') != h:
            gh('project', 'item-edit', '--id', it['id'], '--project-id', PID, '--field-id', UREN_F, '--number', str(h))
    for nr, it in by_nr.items():
        if nr > len(rows):
            gh('project', 'item-delete', '1', '--owner', '@me', '--id', it['id']); print('verwijderd:', it['title'])


if __name__ == '__main__':
    main()
