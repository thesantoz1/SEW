import xml.etree.ElementTree as ET

def obtenerNamespaces(archivoXML, prefijoPorDefecto='u'):
    
    ns = {}
    for evento, (prefijo, uri) in ET.iterparse(archivoXML, events=['start-ns']):
        ns[prefijo or prefijoPorDefecto] = uri
    return ns

class Svg(object):
    """
    Genera archivos SVG con rectángulos, círculos, líneas, polilíneas y texto
    @version 1.0 18/Octubre/2024
    @author: Juan Manuel Cueva Lovelle. Universidad de Oviedo
    """
    def __init__(self):
        """
        Crea el elemento raíz, el espacio de nombres y la versión
        """
        self.raiz = ET.Element('svg', xmlns="http://www.w3.org/2000/svg", version="2.0")

    
    def addRect(self,x,y,width,height,fill, strokeWidth,stroke):
        """
        Añade un elemento rect
        """
        ET.SubElement(self.raiz,'rect',
                      x=x,
                      y=y,
                      width=width,
                      height=height,
                      fill=fill, 
                      strokeWidth=strokeWidth,
                      stroke=stroke)
        
    def addCircle(self,cx,cy,r,fill):
        """
        Añade un elemento circle
        """
        ET.SubElement(self.raiz,'circle',
                      cx=cx,
                      cy=cy,
                      r=r,
                      fill=fill)
        
    def addLine(self,x1,y1,x2,y2,stroke,strokeWith):
        """
        Añade un elemento line
        """
        ET.SubElement(self.raiz,'line',
                      x1=x1,
                      y1=y1,
                      x2=x2,
                      y2=y2,
                      stroke=stroke,
                      strokeWith=strokeWith)

    def addPolyline(self,points,stroke,strokeWith,fill):
        """
        Añade un elemento polyline
        """
        ET.SubElement(self.raiz,'polyline',
                      points=points,
                      stroke=stroke,
                      strokeWith=strokeWith,
                      fill=fill)
        
    def addText(self,texto,x,y,fontFamily,fontSize,style):
        """
        Añade un elemento texto
        """
        ET.SubElement(self.raiz,'text',
                      x=x,
                      y=y,
                      fontFamily=fontFamily,
                      fontSize=fontSize,
                      style=style).text=texto

    def escribir(self,nombreArchivoSVG):
        """ de
        Escribe el archivo SVG con declaración y codificación
        """
        arbol = ET.ElementTree(self.raiz)
        
        """
        Introduce indentacióon y saltos de línea
        para generar XML en modo texto
        """
        ET.indent(arbol)
        
        arbol.write(nombreArchivoSVG, 
                    encoding='utf-8', 
                    xml_declaration=True
                    )
    
    def ver(self):
        """
        Muestra el archivo SVG. Se utiliza para depurar
        """
        
        print("\nElemento raiz = ", self.raiz.tag)

        if self.raiz.text != None:
            print("Contenido = "    , self.raiz.text.strip('\n')) #strip() elimina los '\n' del string
        else:
            print("Contenido = "    , self.raiz.text)
        
        print("Atributos = "    , self.raiz.attrib)

def escalarPuntos(puntos, ancho, alto, margen):
    
    maxDist = max(d for d, a in puntos)
    maxAlt = max(a for d, a in puntos)
    coordenadas = []
    for d, a in puntos:
        x = margen + d / maxDist * (ancho - 2 * margen)
        y = (alto - margen) - a / maxAlt * (alto - 2 * margen)
        coordenadas.append(f"{x:.1f},{y:.1f}")
    return coordenadas

def obtenerAltoYDistancia(archivoXML,namespaces = None):
     # Recorrido de los elementos del árbol
    
    try:
        if namespaces is None:
            namespaces=obtenerNamespaces(archivoXML)
        arbol = ET.parse(archivoXML)
                    
    except IOError:
                    print ('No se encuentra el archivo ', archivoXML)
                    exit()
                    
    except ET.ParseError:
                    print("Error procesando en el archivo XML = ", archivoXML)
                    exit()

    expresionXPath = "u:puntos/u:punto"
    raiz= arbol.getroot()
    puntosAltimetria = list()
    nombres= list()
    for punto in raiz.findall(expresionXPath,namespaces): # Expresión XPath
        if punto.text != None:
            nombres.append(punto.find('u:nombrePunto', namespaces).text)
            alt = float(punto.find('u:altitudPunto', namespaces).text)
            distancia = float(punto.find('u:distanciaPunto', namespaces).text)
            puntosAltimetria.append((distancia,alt))
    print(puntosAltimetria)
    
    return puntosAltimetria,nombres


     

def main():
    
    print(Svg.__doc__)

    """Prueba unitaria de la clase Svg"""
    
    """ nombreSVG = input('Introduzca el nombre del archivo SVG = ') """
   

    nombreSVG = "altimetria.svg"

    nuevoSVG = Svg()

    ancho, alto, margen = 900, 400, 50
    
    
    puntos,nombres=obtenerAltoYDistancia("etapaEsquema.xml")
   
    coordenadas=escalarPuntos(puntos, ancho, alto, margen)

    nuevoSVG.addPolyline(",".join(coordenadas), 'red', '2', 'none')

    for coordenada, nombre in zip(coordenadas,nombres):
        coordenadax=coordenada.split(",")[0]
        nuevoSVG.addText(nombre,coordenadax,'410','Verdana','55',
                             "writing-mode: tb; glyph-orientation-vertical: 0;")
         
    
    
   

  
    
    """Creación del archivo en formato SVG"""
    nuevoSVG.escribir(nombreSVG)
    print("Creado el archivo: ", nombreSVG)
    
if __name__ == "__main__":
    main()    
