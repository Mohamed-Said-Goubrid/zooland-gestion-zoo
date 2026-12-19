from pathlib import Path
import re
root = Path(__file__).resolve().parent.parent
def read_sql(name):
    data = (root / 'sql' / name).read_bytes()
    try:
        return data.decode('utf-8-sig')
    except UnicodeDecodeError:
        return data.decode('cp1252')
schema = read_sql('creation_table.sql')
data = re.sub(r"(?i)\bDATE\s+(?=')", '', read_sql('insertion.sql'))
(root / 'docs' / 'live' / 'seed.sql').write_text(
    '-- Copie de démonstration adaptée à SQLite.\nBEGIN;\n' + schema + '\nBEGIN;\n' + data,
    encoding='utf-8'
)
