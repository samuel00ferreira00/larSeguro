from __future__ import annotations

from pathlib import Path
import re


PROJECT_ROOT = Path("/Applications/XAMPP/xamppfiles/htdocs/larSeguro")
SOURCE_MD = PROJECT_ROOT / "docs" / "Projeto_Lar_Seguro.md"
OUTPUT_PDF = PROJECT_ROOT / "docs" / "Projeto_Lar_Seguro.pdf"

PAGE_WIDTH = 595
PAGE_HEIGHT = 842
LEFT_MARGIN = 50
TOP_MARGIN = 60
BOTTOM_MARGIN = 55
FONT_SIZE = 11
LINE_HEIGHT = 15
MAX_CHARS = 92


def clean_markdown(text: str) -> list[str]:
    lines: list[str] = []

    for raw_line in text.splitlines():
        line = raw_line.rstrip()

        if line.startswith("```"):
            lines.append("")
            continue

        line = re.sub(r"^#{1,6}\s*", "", line)
        line = re.sub(r"^\-\s*", "- ", line)
        line = re.sub(r"^\d+\.\s*", "- ", line)
        line = re.sub(r"`([^`]+)`", r"\1", line)
        line = re.sub(r"\*\*([^*]+)\*\*", r"\1", line)

        if line == "":
            lines.append("")
            continue

        wrapped = wrap_text(line, MAX_CHARS)
        lines.extend(wrapped if wrapped else [""])

    return lines


def wrap_text(text: str, width: int) -> list[str]:
    words = text.split()
    if not words:
        return [""]

    lines: list[str] = []
    current = words[0]

    for word in words[1:]:
        candidate = current + " " + word
        if len(candidate) <= width:
            current = candidate
        else:
            lines.append(current)
            current = word

    lines.append(current)
    return lines


def pdf_escape(value: str) -> str:
    return value.replace("\\", "\\\\").replace("(", "\\(").replace(")", "\\)")


def build_pages(lines: list[str]) -> list[list[str]]:
    usable_height = PAGE_HEIGHT - TOP_MARGIN - BOTTOM_MARGIN
    max_lines_per_page = usable_height // LINE_HEIGHT

    pages: list[list[str]] = []
    current: list[str] = []

    for line in lines:
        if len(current) >= max_lines_per_page:
            pages.append(current)
            current = []
        current.append(line)

    if current:
        pages.append(current)

    return pages


def build_content_stream(page_lines: list[str]) -> bytes:
    y_start = PAGE_HEIGHT - TOP_MARGIN
    content: list[str] = [
        "BT",
        f"/F1 {FONT_SIZE} Tf",
        f"{LEFT_MARGIN} {y_start} Td",
        f"{LINE_HEIGHT} TL",
    ]

    first_line = True
    for line in page_lines:
        escaped = pdf_escape(line)
        if not first_line:
            content.append("T*")
        content.append(f"({escaped}) Tj")
        first_line = False

    content.append("ET")
    return "\n".join(content).encode("latin-1", errors="replace")


def generate_pdf(lines: list[str], output_file: Path) -> None:
    pages = build_pages(lines)
    objects: list[bytes] = []

    def add_object(data: bytes) -> int:
        objects.append(data)
        return len(objects)

    font_id = add_object(b"<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>")

    content_ids: list[int] = []
    page_ids: list[int] = []

    for page_lines in pages:
        stream = build_content_stream(page_lines)
        content_obj = (
            f"<< /Length {len(stream)} >>\nstream\n".encode("latin-1")
            + stream
            + b"\nendstream"
        )
        content_ids.append(add_object(content_obj))
        page_ids.append(0)

    pages_placeholder_id = add_object(b"<< /Type /Pages /Kids [] /Count 0 >>")

    for index, content_id in enumerate(content_ids):
        page_obj = (
            f"<< /Type /Page /Parent {pages_placeholder_id} 0 R "
            f"/MediaBox [0 0 {PAGE_WIDTH} {PAGE_HEIGHT}] "
            f"/Resources << /Font << /F1 {font_id} 0 R >> >> "
            f"/Contents {content_id} 0 R >>"
        ).encode("latin-1")
        page_ids[index] = add_object(page_obj)

    kids = " ".join(f"{page_id} 0 R" for page_id in page_ids)
    objects[pages_placeholder_id - 1] = (
        f"<< /Type /Pages /Kids [{kids}] /Count {len(page_ids)} >>".encode("latin-1")
    )

    catalog_id = add_object(f"<< /Type /Catalog /Pages {pages_placeholder_id} 0 R >>".encode("latin-1"))

    output = bytearray()
    output.extend(b"%PDF-1.4\n%\xe2\xe3\xcf\xd3\n")

    offsets = [0]
    for index, obj in enumerate(objects, start=1):
        offsets.append(len(output))
        output.extend(f"{index} 0 obj\n".encode("latin-1"))
        output.extend(obj)
        output.extend(b"\nendobj\n")

    xref_offset = len(output)
    output.extend(f"xref\n0 {len(objects) + 1}\n".encode("latin-1"))
    output.extend(b"0000000000 65535 f \n")
    for offset in offsets[1:]:
        output.extend(f"{offset:010d} 00000 n \n".encode("latin-1"))

    trailer = (
        f"trailer\n<< /Size {len(objects) + 1} /Root {catalog_id} 0 R >>\n"
        f"startxref\n{xref_offset}\n%%EOF\n"
    )
    output.extend(trailer.encode("latin-1"))

    output_file.parent.mkdir(parents=True, exist_ok=True)
    output_file.write_bytes(output)


def main() -> None:
    text = SOURCE_MD.read_text(encoding="utf-8")
    lines = clean_markdown(text)
    generate_pdf(lines, OUTPUT_PDF)
    print(f"PDF gerado em: {OUTPUT_PDF}")


if __name__ == "__main__":
    main()
