"""theme/salon-demo を salon-demo.zip にまとめる。blueprint.json はこの zip を読み込む。
テーマを直したら、このスクリプトを実行してから commit する:  python build_zip.py"""
import zipfile, pathlib
root = pathlib.Path(__file__).parent / "theme"
out = pathlib.Path(__file__).parent / "salon-demo.zip"
with zipfile.ZipFile(out, "w", zipfile.ZIP_DEFLATED) as z:
    for p in sorted((root / "salon-demo").rglob("*")):
        if p.is_file():
            z.write(p, p.relative_to(root).as_posix())
print("wrote", out, out.stat().st_size, "bytes")
