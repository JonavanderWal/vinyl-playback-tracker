"""Maakt van een HTML-bestand een PDF met Microsoft Edge en wacht tot die PDF echt klaar is."""
import os, subprocess, time

EDGE = r'C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe'


def print_pdf(html_path, pdf_path, timeout=60):
    # Edge geeft soms de controle al terug voordat de PDF is weggeschreven. Daarom eerst de
    # oude PDF weghalen en daarna wachten tot de nieuwe er is en niet meer groeit.
    if os.path.exists(pdf_path):
        os.remove(pdf_path)
    subprocess.run([EDGE, '--headless=new', '--disable-gpu', '--no-pdf-header-footer', '--virtual-time-budget=20000',
                    f'--print-to-pdf={pdf_path}', 'file:///' + html_path.replace(os.sep, '/')], capture_output=True)
    size, deadline = -1, time.time() + timeout
    while time.time() < deadline:
        new = os.path.getsize(pdf_path) if os.path.exists(pdf_path) else 0
        if new > 0 and new == size:
            return
        size = new
        time.sleep(1)
    raise SystemExit(f'De PDF is niet gemaakt: {pdf_path}')
