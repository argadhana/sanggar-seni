from __future__ import annotations

import html
import re
from pathlib import Path


ROOT = Path(__file__).resolve().parent
README = ROOT / "README.md"
HTML_OUT = ROOT / "manual-book.html"


def slugify(text: str) -> str:
    slug = text.strip().lower()
    slug = re.sub(r"[^\w\s-]", "", slug)
    slug = re.sub(r"[\s_-]+", "-", slug)
    return slug.strip("-")


def convert_inline(text: str) -> str:
    parts = re.split(r"(`[^`]+`)", text)
    converted: list[str] = []
    for part in parts:
        if not part:
            continue
        if part.startswith("`") and part.endswith("`"):
            converted.append(f"<code>{html.escape(part[1:-1])}</code>")
            continue
        escaped = html.escape(part)
        escaped = re.sub(r"\[([^\]]+)\]\(([^)]+)\)", r'<a href="\2">\1</a>', escaped)
        converted.append(escaped)
    return "".join(converted)


def render_markdown(md: str) -> str:
    lines = md.splitlines()
    blocks: list[str] = []
    i = 0

    while i < len(lines):
        line = lines[i].rstrip()

        if not line.strip():
            i += 1
            continue

        if line.startswith("#"):
            level = len(line) - len(line.lstrip("#"))
            text = line[level:].strip()
            ident = slugify(text)
            blocks.append(f'<h{level} id="{ident}">{convert_inline(text)}</h{level}>')
            i += 1
            continue

        img_match = re.match(r"!\[([^\]]*)\]\(([^)]+)\)", line.strip())
        if img_match:
            alt, src = img_match.groups()
            blocks.append(
                '<figure class="image-block">'
                f'<img src="{src}" alt="{html.escape(alt)}" />'
                f'<figcaption>{html.escape(alt)}</figcaption>'
                "</figure>"
            )
            i += 1
            continue

        if re.match(r"\d+\.\s", line.strip()):
            items = []
            while i < len(lines) and re.match(r"\d+\.\s", lines[i].strip()):
                item = re.sub(r"^\d+\.\s*", "", lines[i].strip())
                items.append(f"<li>{convert_inline(item)}</li>")
                i += 1
            blocks.append('<ol>' + "".join(items) + '</ol>')
            continue

        if line.strip().startswith("- "):
            items = []
            while i < len(lines) and lines[i].strip().startswith("- "):
                item = lines[i].strip()[2:]
                items.append(f"<li>{convert_inline(item)}</li>")
                i += 1
            blocks.append('<ul>' + "".join(items) + '</ul>')
            continue

        para_lines = [line.strip()]
        i += 1
        while i < len(lines):
            nxt = lines[i].rstrip()
            if not nxt.strip():
                break
            if nxt.startswith("#") or nxt.strip().startswith("- ") or re.match(r"\d+\.\s", nxt.strip()) or re.match(r"!\[([^\]]*)\]\(([^)]+)\)", nxt.strip()):
                break
            para_lines.append(nxt.strip())
            i += 1
        paragraph = " ".join(para_lines)
        blocks.append(f"<p>{convert_inline(paragraph)}</p>")

    return "\n".join(blocks)


def build() -> None:
    body = render_markdown(README.read_text())
    title = "Manual Book Website Sanggar Seni"
    html_doc = f"""<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{title}</title>
  <style>
    @page {{
      size: A4;
      margin: 18mm 14mm 18mm 14mm;
    }}
    :root {{
      --paper: #fcfaf6;
      --ink: #1f1a16;
      --muted: #6f6254;
      --line: #d8c8b5;
      --accent: #7d3f34;
    }}
    * {{ box-sizing: border-box; }}
    body {{
      margin: 0;
      font-family: "Georgia", "Times New Roman", serif;
      color: var(--ink);
      background: var(--paper);
      line-height: 1.65;
      font-size: 12.5pt;
    }}
    .page {{
      max-width: 900px;
      margin: 0 auto;
      padding: 24px 10px 60px;
    }}
    h1, h2, h3, h4 {{
      font-weight: 700;
      line-height: 1.2;
      break-after: avoid-page;
    }}
    h1 {{
      font-size: 28pt;
      margin: 0 0 18px;
      color: var(--accent);
    }}
    h2 {{
      margin-top: 34px;
      padding-top: 10px;
      border-top: 1px solid var(--line);
      font-size: 20pt;
    }}
    h3 {{
      margin-top: 24px;
      font-size: 16pt;
    }}
    p, ul, ol, figure {{
      margin: 0 0 14px;
    }}
    ul, ol {{
      padding-left: 24px;
    }}
    li {{
      margin: 3px 0;
    }}
    code {{
      font-family: "Menlo", "Consolas", monospace;
      background: #efe6db;
      padding: 2px 5px;
      border-radius: 4px;
      font-size: 0.92em;
    }}
    a {{
      color: var(--accent);
      text-decoration: none;
      word-break: break-word;
    }}
    .image-block {{
      margin: 18px 0 22px;
      padding: 12px;
      border: 1px solid var(--line);
      background: #fffdf9;
      break-inside: avoid;
    }}
    img {{
      max-width: 100%;
      height: auto;
      display: block;
      margin: 0 auto;
      border: 1px solid #e2d7ca;
    }}
    figcaption {{
      margin-top: 8px;
      font-size: 10pt;
      color: var(--muted);
      text-align: center;
    }}
    .cover {{
      padding: 28px 24px 36px;
      border: 1px solid var(--line);
      background: linear-gradient(180deg, #fffdf9 0%, #f6efe6 100%);
      margin-bottom: 28px;
    }}
    .cover p {{
      color: var(--muted);
      max-width: 760px;
      font-size: 13pt;
    }}
  </style>
</head>
<body>
  <div class="page">
    <section class="cover">
      <h1>{title}</h1>
      <p>Panduan resmi penggunaan dan pengelolaan website Sanggar Seni, lengkap dengan alur publik, alur admin, screenshot, dan panduan visual untuk kebutuhan operasional maupun training internal.</p>
    </section>
    {body}
  </div>
</body>
</html>
"""
    HTML_OUT.write_text(html_doc)


if __name__ == "__main__":
    build()
