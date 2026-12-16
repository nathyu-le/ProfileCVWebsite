"""Run from the project root with Chromium, Playwright and FFmpeg installed."""
from base64 import b64decode
from pathlib import Path
import sys
import shutil

closing = '--close' in sys.argv
frames = 66 if closing else 96
import subprocess
from playwright.sync_api import sync_playwright

with sync_playwright() as pw:
    browser = pw.chromium.launch(executable_path=shutil.which('chromium'))
    page = browser.new_page()
    page.set_content(Path('tools/flight.html').read_text())
    encoder = subprocess.Popen([
        'ffmpeg', '-loglevel', 'error', '-y', '-r', '48', '-f', 'image2pipe',
        '-i', '-', '-an', '-vf', 'scale=in_range=pc:out_range=tv:out_color_matrix=bt709,format=yuv420p', '-color_range', 'tv', '-colorspace', 'bt709', '-vcodec', 'libx264', '-preset', 'fast', '-crf', '15',
        '-movflags', '+faststart', '-pix_fmt', 'yuv420p', 'public/studio/close.mp4' if closing else 'public/studio/flight.mp4'
    ], stdin=subprocess.PIPE)
    for n in range(frames):
        data = page.evaluate("""([n, closing]) => {
            render(n, closing);
            return canvas.toDataURL('image/png').split(',')[1];
        }""", [n/(frames-1), closing])
        encoder.stdin.write(b64decode(data))
    encoder.stdin.close()
    if encoder.wait():
        raise RuntimeError('Video encode failed')
    if not closing:
        plate = page.evaluate("canvas.toDataURL('image/webp', .98).split(',')[1]")
        Path('public/studio/laptop.webp').write_bytes(b64decode(plate))
    browser.close()
