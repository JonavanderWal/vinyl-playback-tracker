"""Zet een Markdown-document met Mermaid-diagrammen en SVG-afbeeldingen om naar PDF via Microsoft Edge.
Gebruik (vanuit de projectmap): python tools/md2pdf.py docs/03-ontwerp/technisch-ontwerp.md
De PDF komt naast het .md-bestand. Mermaid en marked worden via een CDN geladen (internet nodig).
"""
import html, json, os, re, subprocess, sys, tempfile

EDGE = r'C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe'
md_path = os.path.abspath(sys.argv[1])
pdf_path = md_path[:-3] + '.pdf'
md = open(md_path, encoding='utf-8').read()
md = re.sub(r'```mermaid\n(.*?)```', lambda m: '<pre class="mermaid">' + html.escape(m.group(1)) + '</pre>', md, flags=re.S)
title = re.search(r'^# (.+)$', md, re.M).group(1)

CSS = '''
@page { size: A4; margin: 18mm 16mm;
  @bottom-right { content: counter(page) " / " counter(pages); font: 9pt Segoe UI, Arial; color: #888; } }
body { font-family: "Segoe UI", Arial, sans-serif; font-size: 10pt; line-height: 1.45; color: #1d2330; margin: 0; }
h1 { font-size: 22pt; color: #1f3864; margin: 0 0 4px; border-bottom: 3px solid #1f3864; padding-bottom: 8px; }
h1 + p { color: #4b5563; font-size: 9.5pt; margin-bottom: 18px; }
h2 { font-size: 14pt; color: #1f3864; margin: 22px 0 6px; padding-bottom: 3px; border-bottom: 1px solid #d5dbe6; break-after: avoid; }
h3 { font-size: 11pt; color: #2e4a7d; margin: 14px 0 5px; break-after: avoid; }
p { margin: 0 0 7px; } ul, ol { margin: 0 0 8px; padding-left: 20px; } li { margin-bottom: 3px; }
table { width: 100%; border-collapse: collapse; margin: 4px 0 12px; font-size: 8.8pt; }
th { background: #1f3864; color: #fff; text-align: left; font-weight: 600; padding: 5px 6px; vertical-align: top; }
td { padding: 4px 6px; border-bottom: 1px solid #e3e7ef; vertical-align: top; }
tr { break-inside: avoid; } thead { display: table-header-group; }
tbody tr:nth-child(even) td { background: #f7f9fc; }
code { font-family: Consolas, monospace; font-size: 8.8pt; background: #eef1f6; padding: 1px 4px; border-radius: 3px; }
pre { background: #f4f6fa; border: 1px solid #e0e5ee; border-radius: 5px; padding: 8px 10px; font-size: 8.5pt; break-inside: avoid; white-space: pre-wrap; }
pre code { background: none; padding: 0; }
pre.mermaid { background: #fff; border: none; text-align: center; padding: 0; margin: 8px 0 14px; }
img { max-width: 100%; display: block; margin: 6px auto 12px; border: 1px solid #e0e5ee; border-radius: 4px; break-inside: avoid; }
strong { color: #111; }
'''
SCALE = ("document.querySelectorAll('pre.mermaid svg').forEach(svg => { const vb = svg.viewBox.baseVal; "
         "const s = Math.min(680 / vb.width, 850 / vb.height, 1.4); svg.removeAttribute('style'); "
         "svg.setAttribute('width', Math.round(vb.width * s)); svg.setAttribute('height', Math.round(vb.height * s)); });")
doc = f'''<!doctype html><html lang="nl"><head><meta charset="utf-8">
<base href="file:///{os.path.dirname(md_path).replace(os.sep, '/')}/">
<title>{html.escape(title)}</title><style>{CSS}</style>
<script src="https://cdn.jsdelivr.net/npm/marked@12.0.2/marked.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/mermaid@10.9.1/dist/mermaid.min.js"></script>
</head><body><div id="c"></div>
<script>
document.getElementById('c').innerHTML = marked.parse({json.dumps(md)});
mermaid.initialize({{ startOnLoad: false, theme: 'neutral' }});
mermaid.run({{ querySelector: 'pre.mermaid' }}).then(() => {{ {SCALE} document.title = 'klaar'; }});
</script></body></html>'''
tmp = os.path.join(tempfile.gettempdir(), os.path.basename(md_path)[:-3] + '.html')
open(tmp, 'w', encoding='utf-8').write(doc)
subprocess.run([EDGE, '--headless=new', '--disable-gpu', '--no-pdf-header-footer', '--virtual-time-budget=20000',
                f'--print-to-pdf={pdf_path}', 'file:///' + tmp.replace(os.sep, '/')], capture_output=True)
print(pdf_path)
