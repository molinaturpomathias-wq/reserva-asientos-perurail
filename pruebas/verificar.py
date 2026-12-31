"""Desde Caso03, con el servidor iniciado. Solo para la base de práctica tren03."""
import subprocess,os,sys,json,urllib.request as web,urllib.parse as url,http.cookiejar,re
from concurrent.futures import ThreadPoolExecutor
from threading import Barrier
import csv,io,html
if '--reiniciar' not in sys.argv or not __debug__:
    sys.exit('Usa python pruebas/verificar.py --reiniciar. Se borrarán los datos de práctica de tren03.')
base=os.getenv('URL_TREN','http://127.0.0.1/Caso03/public/')
assert url.urlparse(base).hostname in ('localhost','127.0.0.1')
from pathlib import Path
destino=Path(os.getenv('CAPTURAS_TREN','.'))
def guardar(nombre,texto):
    if 'CAPTURAS_TREN' in os.environ:
        (destino/nombre).write_text(texto,encoding='utf8')
def pausa(texto):
    if 'CAPTURAS_TREN' in os.environ:
        for consulta in ['resumen','03_verificar']:
            ruta='pruebas/' if consulta=='resumen' else 'sql/'
            sql=Path(ruta+consulta+'.sql').read_text()
            salida=subprocess.check_output(os.environ['CLI_TREN'].split(), input=sql.encode())
            guardar(f'P0{n}_{texto.split()[0].strip(".")}_{consulta}.txt',salida.decode())

    if '--paso' in sys.argv:
        input(texto+' Ejecuta sql/03_verificar.sql y toma la captura. Pulsa Enter para continuar.')
def datos(op='leer'):
    raw=subprocess.check_output([os.getenv('PHP_TREN','php'),'pruebas/datos.php',op])
    if op=='leer': return json.loads(raw)
def abrir(cliente,p=None,ruta=''):
    try: r=cliente.open(base+ruta,None if p is None else url.urlencode(p).encode(),timeout=12)
    except web.HTTPError as e: r=e
    body=r.read().decode('utf-8-sig')
    if "CAPTURAS_TREN" in os.environ and p and 'accion' in p:
        limpio=re.sub('<input[^>]*>', '', body)
        guardar(f"P0{n}_{p['clave']}_{r.code}_{p['accion']}_{p['version']}_{len(list(destino.glob('P0'+str(n)+'_*.html')))}.html",limpio)
    return r.code,body
def sesion(i):
    c=web.build_opener(web.HTTPCookieProcessor(http.cookiejar.CookieJar()))
    def token(t):
        return re.search('name="token" value="([^"]+)"',t)[1]
    t=abrir(c)[1]
    codigo,t=abrir(c,dict(token=token(t),cuenta=i))
    assert codigo==200,t
    return c,dict(token=token(t),accion='Confirmar',solicitud=101,version=1,clave='envio'+str(i))
def confirmar(c,p,codigo=200):
    status,t=abrir(c,p)
    assert status==codigo,(status,t[:550])
    msg=re.search(r'HTTP 200 · ([^<]+)',t)
    print('HTTP',status,msg[1] if msg else ' '.join(re.sub('<[^>]+>',' ',t).split())[:185])
    return t
def reserva(ids):
    d=datos()
    assert d['solicitudes'][0]['version']==2 and len(d['historial'])==2
    assert [a['asiento'] for a in d['reservas']]==ids
    assert [a['viajero'] for a in d['reservas']]==[1,2,3]
def auditoria():
    c,_=sesion(6)
    t=abrir(c)[1]
    guardar('reporte.html',re.sub('<input[^>]*>', '', t))
    guardar('Centro.csv',abrir(c,ruta='?csv=1')[1])
    rows=[[html.unescape(x) for x in re.findall('<td>(.*?)</td>',f)] for f in re.findall('<tr>(.*?)</tr>',t)]
    archivo=list(csv.reader(io.StringIO(abrir(c,ruta='?csv=1')[1]),delimiter=';'))
    assert rows==archivo and len(rows)==4 and rows[-1][1]=='2' and 'B5, B6, B7' in rows[2][6],rows
    print('HTML = CSV. Dos movimientos, una confirmación.')
for n in range(1,8):
    print('P0'+str(n))
    datos('reset')
    if n in (2,3): datos('P0'+str(n))
    c,p=sesion(2)
    antes=datos()
    pausa('ANTES.')
    if n==3:
        confirmar(c,p,409)
        assert antes==datos()
    elif n==4:
        confirmar(*sesion(4),403)
        datos('autor')
        confirmar(*sesion(1),403)
        sur,_=sesion(5)
        contenido=abrir(sur,ruta='?csv=1')[1]
        assert '101' not in contenido and 'Total;0;' in contenido and antes==datos()
        guardar('Sur.csv',contenido)
        print('CSV de Sur',contenido)
    elif n==7:
        barrera=Barrier(2)
        def enviar(par):
            barrera.wait()
            return abrir(*par)[0]
        with ThreadPoolExecutor(2) as pool:
            codigos=sorted(pool.map(enviar,[(c,p),sesion(3)]))
        print('Dos sesiones',codigos)
        assert codigos==[200,409]
        reserva([25,26,27])
        auditoria()
    else:
        if n==5:
            confirmar(c,dict(p,fallo=1),500)
            assert antes==datos()
            pausa("Tras el fallo y antes de reintentar.")
        t=confirmar(c,p)
        reserva([14,15,16] if n==2 else [25,26,27])
        if n==1: assert sum(a['libre'] for a in datos()['asientos'] if a['coche']==1)==3
        if n==6:
            previo=datos()
            assert confirmar(c,p)==t
            pausa('Comprobante repetido.')
            confirmar(c,dict(p,motivo='Cambio'),409)
            assert previo==datos()
    print('Correcto')
    pausa('DESPUÉS.')
n=8
datos('reset')
c,p=sesion(2)
confirmar(c,dict(p,accion='Devolver',motivo='Revisar disponibilidad'))
o,q=sesion(1)
confirmar(o,dict(q,accion='Corregir',version=2,motivo='Verificado'))
confirmar(o,dict(q,accion='Enviar',version=3,clave='nuevo'))
confirmar(c,dict(p,version=4,clave='final'))
guardar('ciclo.json',json.dumps(datos()['detalles'],ensure_ascii=False,indent=2))
assert len(datos()['detalles'])==15 and datos()['solicitudes'][0]['version']==5
datos('reset')
print('P01 a P07 y corrección verificadas. Se restauró la versión 1.')
