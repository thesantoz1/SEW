class Etapa {
    constructor() {
        const file_input = document.querySelector("input[type='file']")
        file_input.addEventListener("change", this.cargarArchivo.bind(this))
    }

    cargarArchivo(event) {
        const archivo_xml = event.target.files[0]

        const reader = new FileReader()

        reader.onload = (e) => {

            const archivo = reader.result
            this.procesarXML(archivo)
        }

        reader.readAsText(archivo_xml)
    }

    procesarXML(archivo) {
        const xmlDoc = $.parseXML(archivo)
        const xml = $(xmlDoc)

        this.actualizarTitulo(xml)
        this.generarInformacionGeneral(xml)
        this.generarClasificaciones(xml)
        this.generarMultimedia(xml)
        this.generarAltimertria()
        new CargadorKML("xml/etapa.kml").leerArchivoKML()
        this.limpiarSelector()

    }

    actualizarTitulo(xml) {
        const h2 = document.querySelector("h2")
        const etapa = xml.find("etapa");
        const numEtapa = etapa.attr("numero")
        const salida = xml.find("lugarSalida")
        const salidaNombre = salida.attr("nombre")
        const meta = xml.find("lugarMeta")
        const metaNombre = meta.attr("nombre")
        const fecha = etapa.attr("fecha")
        h2.textContent = `Etapa ${numEtapa}: ${salidaNombre} a ${metaNombre} (${fecha})`

    }

    generarInformacionGeneral(xml) {
        const section = document.createElement("section")
        const h3 = document.createElement("h3")
        h3.textContent = "Datos"
        section.insertAdjacentElement("beforeend", h3)

        const conUnidad = (elemento) => `${elemento.text()} ${elemento.attr("unidad")}`

        const longitud = conUnidad(xml.find("longitud"))
        const desnivel = conUnidad(xml.find("desnivel"))

        const salida = xml.find("lugarSalida")

        const coordenadasSalidaLongitud = conUnidad(salida.find("longitudSalida"))
        const coordenadasSalidaLatitud = conUnidad(salida.find("latitudSalida"))
        const coordenadasSalidaAltitud = conUnidad(salida.find("altitudSalida"))

        const meta = xml.find("lugarMeta")

        const coordenadasMetaLongitud = conUnidad(meta.find("longitudMeta"))
        const coordenadasMetaLatitud = conUnidad(meta.find("latitudMeta"))
        const coordenadasMetaAltitud = conUnidad(meta.find("altitudMeta"))


        const tiempoGanador = xml.find("tiempoGanador").text()
            .replace("PT", "")
            .replace("H", " h ")
            .replace("M", " min ")
            .replace("S", " s")

        const datosEtapa = {
            longitud,
            desnivel,
            coordenadasSalidaLongitud,
            coordenadasSalidaLatitud,
            coordenadasSalidaAltitud,
            coordenadasMetaLongitud,
            coordenadasMetaLatitud,
            coordenadasMetaAltitud,
            tiempoGanador
        };

        const listaHtml = this.crearListaDatosEtapa(datosEtapa);
        section.insertAdjacentHTML("beforeend", listaHtml)
        const main = document.querySelector("main")
        main.insertAdjacentElement("beforeend", section)
        this.crearReferencias(xml)
    }

    crearReferencias(xml) {
        const h4 = document.createElement("h4")
        h4.textContent = "Referencias"
        const section = document.querySelector("section")
        section.insertAdjacentElement("beforeend", h4)

        const ul = document.createElement("ul")
        xml.find("referencia").each((indice, elemento) => {
            const url = $(elemento).text().trim()

            const li = document.createElement("li")
            const enlace = document.createElement("a")
            enlace.href = url
            enlace.setAttribute("target", "_blank")
            enlace.textContent = url

            li.insertAdjacentElement("beforeend", enlace)
            ul.insertAdjacentElement("beforeend", li)
        })

        section.insertAdjacentElement("beforeend", ul)

    }

    crearListaDatosEtapa(datos) {
        return `
        <ul>
      <li>Longitud: ${datos.longitud}</li>
      <li>Desnivel: ${datos.desnivel}</li>
      <li>Salida: Longitud ${datos.coordenadasSalidaLongitud}, Latitud ${datos.coordenadasSalidaLatitud}, Altitud ${datos.coordenadasSalidaAltitud}</li>
      <li>Meta: Longitud ${datos.coordenadasMetaLongitud}, Latitud ${datos.coordenadasMetaLatitud}, Altitud ${datos.coordenadasMetaAltitud}</li>
      <li>Tiempo ganador: ${datos.tiempoGanador}</li>
    </ul>
  `.trim();
    }


    generarClasificaciones(xml) {
        this.generarClasificacion(xml, "podio_etapa", "Podio de la etapa")
        this.generarClasificacion(xml, "clasificacion_general", "Clasificación general")
        this.generarClasificacion(xml, "clasificacion_equipos", "Clasificación por equipos")
    }

    generarClasificacion(xml, etiqueta, titulo) {
        const section = document.createElement("section")
        const h3 = document.createElement("h3")
        h3.textContent = titulo
        section.insertAdjacentElement("beforeend", h3)

        const ol = document.createElement("ol")

        // Recorre los puestos que haya dentro de la clasificación
        xml.find(etiqueta).children().each((indice, elemento) => {
            const puesto = $(elemento)

            // La coma significa "cualquiera de estas etiquetas"
            const nombre = puesto.find("nombre_ciclista, nombre_equipo").text()
            const equipo = puesto.find("equipo").text()   // vacío en la de equipos
            const tiempo = puesto.find("tiempo_lider, tiempo_equipo").text()
            const diferencia = puesto.find("diferencia_tiempo").text()

            const participante = equipo ? `${nombre} (${equipo})` : nombre
            const marca = tiempo ? tiempo : `+${diferencia}`

            const li = document.createElement("li")
            li.textContent = `${participante}: ${marca}`
            ol.insertAdjacentElement("beforeend", li)
        })

        section.insertAdjacentElement("beforeend", ol)
        document.querySelector("main").insertAdjacentElement("beforeend", section)
    }

    generarMultimedia(xml) {
        const section = document.createElement("section")
        const h3 = document.createElement("h3")
        h3.textContent = "Multimedia"
        section.insertAdjacentElement("beforeend", h3)
        const multimedia = xml.find("multimedia")

        const h4_1 = document.createElement("h4")
        h4_1.textContent = "Fotos de la etapa"
        section.insertAdjacentElement("beforeend", h4_1)
        multimedia.find("foto").each((indice, element) => {
            const imagen = document.createElement("img")
            imagen.setAttribute("src", $(element).text().trim())
            imagen.setAttribute("alt", `Foto ${indice + 1} de la etapa`)
            section.insertAdjacentElement("beforeend", imagen)
        })

        const h4_2 = document.createElement("h4")
        h4_2.textContent = "Videos de la etapa"
        section.insertAdjacentElement("beforeend", h4_2)
        multimedia.find("video").each((indice,element) => {

            const video = document.createElement("video")
            video.setAttribute("src", $(element).text().trim())
            video.setAttribute("controls", "")
            section.insertAdjacentElement("beforeend", video)
        })

        const h4_3 = document.createElement("h4")
        h4_3.textContent = "Audios de la etapa"
        section.insertAdjacentElement("beforeend", h4_3)

        multimedia.find("sonido").each((indice,element) => {
           
            const audio = document.createElement("audio")
            audio.setAttribute("src", $(element).text().trim())
            audio.setAttribute("controls", "")
            section.insertAdjacentElement("beforeend", audio)
        })
        document.querySelector("main").insertAdjacentElement("beforeend", section)
    }
    generarAltimertria() {
        const section = document.createElement("section")
        const h3 = document.createElement("h3")
        h3.textContent = "Altimetria"
        section.insertAdjacentElement("beforeend", h3)
        const imagen = document.createElement("img")
        imagen.setAttribute("src", "xml/altimetria.svg")
        imagen.setAttribute("alt", "imagen de la altimetria de la etapa")
        section.insertAdjacentElement("beforeend", imagen)
        document.querySelector("main").insertAdjacentElement("beforeend", section)
    }
    limpiarSelector() {
        console.log("limpiando")
        document.querySelector("input[type='file']").remove()
        document.querySelector("main label").remove()
    }


}

class CargadorKML {
    constructor(ruta) {
        this.ruta = ruta
    }

    async leerArchivoKML() {
        try {
            const respuesta = await fetch(this.ruta);
            this.xml = await respuesta.text()
            this.procesarArchivoKML()
            this.insertarCapaKML()
        } catch (error) {
            console.error("Error al consultar con fetch:", error.message);
        }
    }
    procesarArchivoKML() {
        const xmlDoc = $.parseXML(this.xml)
        const xmlProcesado = $(xmlDoc)
        this.puntos_kml = []
        xmlProcesado.find("LineString coordinates").each((indice, elemento) => {
            const tuplas = $(elemento).text().trim().split(/\s+/)
            tuplas.forEach(tupla => {
                const [ longitud ,latitud] = tupla.split(",").map(Number)
                this.puntos_kml.push({ longitud, latitud })
            })
        })

        this.salida = this.puntos_kml[0]
        console.log(this.salida)

    }
    insertarCapaKML() {
        const h3 = document.createElement("h3")
        h3.textContent = "Mapa dinamico"
        document.querySelector("main").insertAdjacentElement("beforeend", h3)
        const contenedor = document.createElement("div")
        console.log("insertando")
        const coorSalida = [this.salida.latitud,this.salida.longitud]
        document.querySelector("main").insertAdjacentElement("beforeend", contenedor)
        const mapa = L.map(contenedor).setView(coorSalida, 15)

        L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: "&copy; OpenStreetMap"
        }).addTo(mapa)

        L.marker(coorSalida).addTo(mapa)
            this.puntos_kml.forEach(element => {
                
                const punto = [element.latitud, element.longitud]
                L.marker(punto).addTo(mapa)
            });
            const coordenadas = this.puntos_kml.map(p => [p.latitud, p.longitud])
            mapa.fitBounds(coordenadas)
            L.polyline(coordenadas).addTo(mapa)
        
    }
}

new Etapa()


