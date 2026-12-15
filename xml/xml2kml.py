# -*- coding: utf-8 -*-
import xml.etree.ElementTree as ET


# Colores en formato KML: aabbggrr (alfa, azul, verde, rojo), sin '#'
COLOR_AMARILLO = 'ff00ffff'   # puntos del recorrido
COLOR_AZUL = 'ffff0000'       # sprints intermedios (metas volantes)
COLOR_VERDE = 'ff00ff00'      # puertos de montaña
COLOR_ROJO = 'ff0000ff'       # salida y meta


# ---------------------------------------------------------------------------
# Lectura del XML
# ---------------------------------------------------------------------------
def obtenerNamespaces(archivoXML, prefijoPorDefecto='u'):

    ns = {}
    for evento, (prefijo, uri) in ET.iterparse(archivoXML, events=['start-ns']):
        ns[prefijo or prefijoPorDefecto] = uri
    return ns


def ObtenerPuntosNecesarios(archivoXML, namespaces=None):

    try:
        if namespaces is None:
            namespaces = obtenerNamespaces(archivoXML)
        arbol = ET.parse(archivoXML)

    except IOError:
        print('No se encuentra el archivo ', archivoXML)
        exit()

    except ET.ParseError:
        print("Error procesando en el archivo XML = ", archivoXML)
        exit()

    lugarSalida = obtenerLongitudyLatitudSalida(arbol, namespaces)
    lugarMeta = obtenerLongitudyLatitudMeta(arbol, namespaces)
    puertosMontaña = obtenerPuertosDeMontaña(arbol, namespaces)
    sprintIntermedios = obtenerSprintsIntermedios(arbol, namespaces)
    puntos = obtenerLongitudyLatitudPuntos(arbol, namespaces)

    return lugarSalida, lugarMeta, puertosMontaña, sprintIntermedios, puntos


def _texto(elemento, ruta, namespaces):
    hijo = elemento.find(ruta, namespaces)
    if hijo is None or hijo.text is None:
        return None
    return hijo.text.strip()


def obtenerLongitudyLatitudSalida(arbol, namespaces):
    """Devuelve (lon, lat) del lugar de salida"""
    salida = arbol.getroot().find('u:lugarSalida', namespaces)
    if salida is None:
        return None
    return (_texto(salida, 'u:longitudSalida', namespaces),
            _texto(salida, 'u:latitudSalida', namespaces))


def obtenerLongitudyLatitudMeta(arbol, namespaces):
    """Devuelve (lon, lat) del lugar de meta"""
    meta = arbol.getroot().find('u:lugarMeta', namespaces)
    if meta is None:
        return None
    return (_texto(meta, 'u:longitudMeta', namespaces),
            _texto(meta, 'u:latitudMeta', namespaces))


def _obtenerHitosPorTipo(arbol, namespaces, tipo):
    """Lista de (nombre, lon, lat) de los hitos con ese atributo 'tipo'"""
    hitos = list()
    for hito in arbol.getroot().findall('u:hitos/u:hito', namespaces):
        if hito.get('tipo') == tipo:
            hitos.append((_texto(hito, 'u:nombre_hito', namespaces),
                          _texto(hito, 'u:longitudHito', namespaces),
                          _texto(hito, 'u:latitudHito', namespaces)))
    return hitos


def obtenerPuertosDeMontaña(arbol, namespaces):
    return _obtenerHitosPorTipo(arbol, namespaces, 'puerto')


def obtenerSprintsIntermedios(arbol, namespaces):
    return _obtenerHitosPorTipo(arbol, namespaces, 'meta volante')


def obtenerLongitudyLatitudPuntos(arbol, namespaces):
    """Lista de (lon, lat) de los puntos del recorrido"""
    puntos = list()
    for punto in arbol.getroot().findall('u:puntos/u:punto', namespaces):
        puntos.append((_texto(punto, 'u:longitudPunto', namespaces),
                       _texto(punto, 'u:latitudPunto', namespaces)))
    return puntos


# ---------------------------------------------------------------------------
# Escritura del KML
# ---------------------------------------------------------------------------
def prologoKML(archivo, nombre):
    """ Escribe en el archivo de salida el prólogo del archivo KML"""

    archivo.write('<?xml version="1.0" encoding="UTF-8"?>\n')
    archivo.write('<kml xmlns="http://www.opengis.net/kml/2.2">\n')
    archivo.write("<Document>\n")
    archivo.write("<name>" + nombre + "</name>\n")

    # Estilo de la línea del recorrido: amarillo
    archivo.write("<Style id='lineaAmarilla'>\n")
    archivo.write("<LineStyle>\n")
    archivo.write("<color>" + COLOR_ROJO + "</color>\n")
    archivo.write("<width>5</width>\n")
    archivo.write("</LineStyle>\n")
    archivo.write("</Style>\n")

    # Estilos de los marcadores
    for idEstilo, color in (('marcaRoja', COLOR_ROJO),
                            ('marcaVerde', COLOR_VERDE),
                            ('marcaAzul', COLOR_AZUL)):
        archivo.write("<Style id='" + idEstilo + "'>\n")
        # Sin icono (escala 0): el color se muestra en el texto de la etiqueta
        archivo.write("<IconStyle>\n")
        archivo.write("<scale>0</scale>\n")
        archivo.write("</IconStyle>\n")
        archivo.write("<LabelStyle>\n")
        archivo.write("<color>" + color + "</color>\n")
        archivo.write("<scale>1.2</scale>\n")
        archivo.write("</LabelStyle>\n")
        archivo.write("</Style>\n")

    # Placemark con la línea del recorrido
    archivo.write("<Placemark>\n")
    archivo.write("<name>" + nombre  + "</name>\n")
    archivo.write("<styleUrl>#lineaAmarilla</styleUrl>\n")
    archivo.write("<LineString>\n")
    # la etiqueta <extrude> extiende la línea hasta el suelo
    archivo.write("<extrude>1</extrude>\n")
    # La etiqueta <tessellate> descompone la línea en porciones pequeñas
    archivo.write("<tessellate>1</tessellate>\n")
    archivo.write("<altitudeMode>relativeToGround</altitudeMode>\n")
    archivo.write("<coordinates>\n")


def escribirCoordenadas(archivo, puntos):
    for (lon, lat) in puntos:
        archivo.write(lon + "," + lat + ",0.0" + '\n')


def cierreLinea(archivo):
    """ Cierra la línea del recorrido"""

    archivo.write("</coordinates>\n")
    archivo.write("</LineString>\n")
    archivo.write("</Placemark>\n")


def escribirMarcador(archivo, nombre, lon, lat, estilo):
    """ Escribe un Placemark puntual con el estilo indicado"""

    archivo.write("<Placemark>\n")
    archivo.write("<name>" + nombre + "</name>\n")
    archivo.write("<styleUrl>#" + estilo + "</styleUrl>\n")
    archivo.write("<Point>\n")
    archivo.write("<coordinates>" + lon + "," + lat + ",0.0</coordinates>\n")
    archivo.write("</Point>\n")
    archivo.write("</Placemark>\n")


def escribirMarcadores(archivo, lugarSalida, lugarMeta, puertos, sprints):
    # Salida y meta: rojo
    if lugarSalida is not None:
        escribirMarcador(archivo, 'Salida', lugarSalida[0], lugarSalida[1], 'marcaRoja')
    if lugarMeta is not None:
        escribirMarcador(archivo, 'Meta', lugarMeta[0], lugarMeta[1], 'marcaRoja')
    # Puertos de montaña: verde
    for (nombre, lon, lat) in puertos:
        escribirMarcador(archivo, nombre, lon, lat, 'marcaVerde')
    # Sprints intermedios: azul
    for (nombre, lon, lat) in sprints:
        escribirMarcador(archivo, nombre, lon, lat, 'marcaAzul')


def epilogoKML(archivo):
    """ Escribe en el archivo de salida el epílogo del archivo KML"""

    archivo.write("</Document>\n")
    archivo.write("</kml>\n")


def main():

    miArchivoXML = input('Introduzca un archivo XML = ')
    salida, meta, puertos, sprints, puntos = ObtenerPuntosNecesarios(miArchivoXML)

    with open('etapa.kml', 'w', encoding='utf-8') as archivo:
        prologoKML(archivo, "etapa")
        escribirCoordenadas(archivo, puntos)
        cierreLinea(archivo)
        escribirMarcadores(archivo, salida, meta, puertos, sprints)
        epilogoKML(archivo)


if __name__ == "__main__":
    main()