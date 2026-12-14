import sys
from urllib.parse import urlsplit, urlunsplit, parse_qsl, urlencode
import qrcode
if len(sys.argv)!=3:
    raise SystemExit('Uso: python generar_qr.py https://tu-dominio/raices_web/ RA-CH-001')
base, lote=sys.argv[1:]
p=urlsplit(base)
if p.scheme not in ('http','https') or not p.netloc:
    raise SystemExit('Escribe una URL HTTP o HTTPS válida.')
if not lote or not all(c.isalnum() or c in '-_' for c in lote):
    raise SystemExit('Código de lote inválido.')
params=dict(parse_qsl(p.query));params['lote']=lote
url=urlunsplit((p.scheme,p.netloc,p.path,urlencode(params),''))
qrcode.make(url).save(f'QR_{lote}.png')
print(url)
