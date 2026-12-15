# -*- coding: utf-8 -*-
import xml.etree.ElementTree as ET


def obtenerNamespaces(archivoXML, prefijoPorDefecto='u'):

    ns = {}
    for evento, (prefijo, uri) in ET.iterparse(archivoXML, events=['start-ns']):
        ns[prefijo or prefijoPorDefecto] = uri
    return ns


class Svg(object):
    """
    Genera archivos SVG con rectángulos, círculos, líneas, polilíneas y texto
    @version 1.1
    @author: Juan Manuel Cueva Lovelle. Universidad de Oviedo
    """

    def __init__(self, ancho, alto):
        """
        Crea el elemento raíz, el espacio de nombres y la versión
        """
        self.raiz = ET.Element('svg', {'xmlns': "http://www.w3.org/2000/svg",
                                       'version': "1.1",
                                       'width': str(ancho),
                                       'height': str(alto),
                                       'viewBox': "0 0 " + str(ancho) + " " + str(alto)})

    def addCircle(self, cx, cy, r, fill):
        """
        Añade un elemento circle
        """
        ET.SubElement(self.raiz, 'circle',
                      {'cx': str(cx), 'cy': str(cy), 'r': str(r), 'fill': fill})

    def addLine(self, x1, y1, x2, y2, stroke, strokeWidth):
        """
        Añade un elemento line
        """
        ET.SubElement(self.raiz, 'line',
                      {'x1': str(x1), 'y1': str(y1), 'x2': str(x2), 'y2': str(y2),
                       'stroke': stroke, 'stroke-width': str(strokeWidth)})

    def addPolyline(self, points, stroke, strokeWidth, fill):
        """
        Añade un elemento polyline
        """
        ET.SubElement(self.raiz, 'polyline',
                      {'points': points, 'stroke': stroke,
                       'stroke-width': str(strokeWidth), 'fill': fill})

    def addText(self, texto, x, y, fontSize, style, anchor='start', transform=''):
        """
        Añade un elemento texto
        """
        atributos = {'x': str(x), 'y': str(y),
                     'font-family': 'Verdana',
                     'font-size': str(fontSize),
                     'text-anchor': anchor,
                     'style': style}
        if transform != '':
            atributos['transform'] = transform
        ET.SubElement(self.raiz, 'text', atributos).text = texto

    def escribir(self, nombreArchivoSVG):
        """
        Escribe el archivo SVG con declaración y codificación
        """
        arbol = ET.ElementTree(self.raiz)
        ET.indent(arbol)
        arbol.write(nombreArchivoSVG, encoding='utf-8', xml_declaration=True)


def obtenerDatos(archivoXML, namespaces=None):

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

    raiz = arbol.getroot()

    # Cada punto es una lista [nombre, distancia, altitud]
    puntos = list()
    for punto in raiz.findall('u:puntos/u:punto', namespaces):
        nombre = punto.find('u:nombrePunto', namespaces).text
        distancia = float(punto.find('u:distanciaPunto', namespaces).text)
        altitud = float(punto.find('u:altitudPunto', namespaces).text)
        puntos.append([nombre, distancia, altitud])

    # Cada hito es una lista [tipo, nombre, distancia, altitud]
    hitos = list()
    for hito in raiz.findall('u:hitos/u:hito', namespaces):
        tipo = hito.get('tipo')
        nombre = hito.find('u:nombre_hito', namespaces).text
        distancia = float(hito.find('u:distancia_hito', namespaces).text)
        altitud = float(hito.find('u:altitudHito', namespaces).text)
        hitos.append([tipo, nombre, distancia, altitud])

    desnivel = raiz.find('u:desnivel', namespaces).text

    return puntos, hitos, desnivel


def quitarParentesis(nombre):
    """ 'Ronda (Circunvalación)' -> 'Ronda' """
    posicion = nombre.find(' (')
    if posicion == -1:
        return nombre
    return nombre[:posicion]


def textoVertical(svg, texto, x, y, estilo):
    """ Escribe el texto girado 90 grados, hacia arriba, empezando en (x, y) """
    x = x + 4
    giro = "rotate(-90 " + str(x) + " " + str(y) + ")"
    svg.addText(texto, x, y, 10, estilo, 'start', giro)


def main():

    ancho, alto = 1200, 640
    izquierda, derecha = 70, 40
    arriba, abajo = 170, 540       # zona donde se dibuja el perfil

    svg = Svg(ancho, alto)
    puntos, hitos, desnivel = obtenerDatos("etapaEsquema.xml")

    distanciaMaxima = puntos[-1][1]
    altitudMaxima = 1400           # escala vertical de 0 a 1400 m

    # Escala vertical (metros)
    for metros in range(0, altitudMaxima + 1, 200):
        y = abajo - metros / altitudMaxima * (abajo - arriba)
        svg.addLine(izquierda, y, ancho - derecha, y, '#cccccc', 1)
        svg.addText(str(metros), izquierda - 6, y + 4, 11, 'font-weight:normal', 'end')
    svg.addText("m", izquierda - 6, arriba - 12, 11, 'font-weight:bold', 'end')

    # Polilínea cerrada y rellena de rojo
    coordenadas = ""
    for nombre, distancia, altitud in puntos:
        x = izquierda + distancia / distanciaMaxima * (ancho - izquierda - derecha)
        y = abajo - altitud / altitudMaxima * (abajo - arriba)
        coordenadas = coordenadas + str(x) + "," + str(y) + " "
    xFinal = ancho - derecha
    coordenadas = coordenadas + str(xFinal) + "," + str(abajo) + " "
    coordenadas = coordenadas + str(izquierda) + "," + str(abajo) + " "
    primerPunto = coordenadas.split(" ")[0]
    coordenadas = coordenadas + primerPunto
    svg.addPolyline(coordenadas, 'darkred', 1.5, 'red')

    # Escala horizontal (kilómetros)
    svg.addLine(izquierda, abajo, ancho - derecha, abajo, 'black', 1)
    for km in range(0, int(distanciaMaxima) + 1, 10):
        x = izquierda + km / distanciaMaxima * (ancho - izquierda - derecha)
        svg.addLine(x, abajo, x, abajo + 5, 'black', 1)
        svg.addText(str(km), x, abajo + 19, 11, 'font-weight:normal', 'middle')
    svg.addText("km", ancho - derecha, abajo + 36, 11, 'font-weight:bold', 'end')

    # Nombres de la salida y de la meta
    for posicion in (0, len(puntos) - 1):
        nombre, distancia, altitud = puntos[posicion]
        x = izquierda + distancia / distanciaMaxima * (ancho - izquierda - derecha)
        y = abajo - altitud / altitudMaxima * (abajo - arriba)
        svg.addCircle(x, y, 4, 'black')
        texto = quitarParentesis(nombre) + " / " + str(int(altitud)) + " m"
        if posicion == 0:
            x = x + 9              # para que no pise el eje vertical
        textoVertical(svg, texto, x, y - 10, 'font-weight:bold')

    # Hitos: puertos (triángulo verde) y meta volante (círculo azul)
    distanciasHitos = list()
    for tipo, nombre, distancia, altitud in hitos:
        distanciasHitos.append(distancia)
        x = izquierda + distancia / distanciaMaxima * (ancho - izquierda - derecha)
        y = abajo - altitud / altitudMaxima * (abajo - arriba)
        svg.addCircle(x, y, 3, 'black')
        texto = nombre + " / " + str(int(altitud)) + " m"
        if tipo == 'puerto':
            triangulo = (str(x - 7) + "," + str(y - 4) + " " +
                         str(x + 7) + "," + str(y - 4) + " " +
                         str(x) + "," + str(y - 18) + " " +
                         str(x - 7) + "," + str(y - 4))
            svg.addPolyline(triangulo, 'black', 1, '#2e7d32')
            textoVertical(svg, texto, x, y - 24, 'font-weight:bold')
        else:
            svg.addCircle(x, y - 12, 8, 'royalblue')
            svg.addText("S", x, y - 8, 11, 'font-weight:bold', 'middle')
            textoVertical(svg, texto + " (sprint)", x, y - 26, 'font-weight:bold')

    # Puntos con nombre que no son ni salida, ni meta, ni hito
    for nombre, distancia, altitud in puntos[1:-1]:
        esHito = False
        for distanciaHito in distanciasHitos:
            if abs(distancia - distanciaHito) < 0.05:
                esHito = True
        if not esHito:
            x = izquierda + distancia / distanciaMaxima * (ancho - izquierda - derecha)
            y = abajo - altitud / altitudMaxima * (abajo - arriba)
            svg.addCircle(x, y, 3, 'black')
            texto = quitarParentesis(nombre) + " / " + str(int(altitud)) + " m"
            textoVertical(svg, texto, x, y - 8, 'font-weight:normal')

    # Desnivel positivo al pie
    svg.addText("Desnivel positivo: " + desnivel + " m", ancho / 2, alto - 14,
                14, 'font-weight:bold', 'middle')

    nombreSVG = "altimetria.svg"
    svg.escribir(nombreSVG)
    print("Creado el archivo: ", nombreSVG)


if __name__ == "__main__":
    main()
