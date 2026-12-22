class Ciudad {
    constructor(nombre, pais, gentilicio) {
        this.nombre = nombre
        this.pais = pais
        this.gentilicio = gentilicio

    }

    getCiudad() {
        return this.nombre
    }

    getPais() {
        return this.pais
    }


    rellenarAtributos(poblacion, coordenadas) {
        this.poblacion = poblacion
        this.coordenadas = coordenadas
    }
    getInformacionSecundaria() {
        return `
            <ul>
                <li>Gentilicio: ${this.gentilicio}</li>
                <li>Poblacion:  ${this.poblacion}</li>
            </ul>
        `;
    }

    escribirCoordenadas() {
        const primeraSeccion = document.querySelector('section:first-of-type')
        const mensaje = document.createElement("p")
        mensaje.textContent = "Las coordenadas de la ciudad de salida son: "
            + this.coordenadas
        primeraSeccion.insertAdjacentElement("beforeend", mensaje);
    }

    getMeteorologia() {
        const apikey = "c267794cb424bea561a4833156bdd740";
        const ciudad = "Vélez-Málaga";
        const tipo = "&mode=xml";
        const unidades = "&units=metric";
        const idioma = "&lang=es";
        const urlWeather = "https://api.openweathermap.org/data/2.5/weather?q=" + ciudad + tipo +
            unidades + idioma + "&APPID=" + apikey;
        $.ajax({
            dataType: "xml",
            url: urlWeather,
            method: 'GET',
            success: ((datos) => {
                this.procesarXML(datos)
            })
        })
    }

    procesarXML(datos) {

        var temperatura = $('temperature', datos).attr("value")
        var sensacion = $('feels_like', datos).attr("value")
        var humedad = $('humidity', datos).attr("value")
        var presionAtm = $('pressure', datos).attr("value")
        var velocidadViento = $('speed', datos).attr("value")
        var direccionViento = $('direction', datos).attr("value")
        var amanecer = $('sun', datos).attr("rise");
        var minutosZonaHoraria = new Date().getTimezoneOffset();
        var amanecerMiliSeg1970 = Date.parse(amanecer) - minutosZonaHoraria * 60 * 1000;
        var amanecerLocal = (new Date(amanecerMiliSeg1970)).toLocaleTimeString("es-ES");
        var oscurecer = $('sun', datos).attr("set");
        var oscurecerMiliSeg1970 = Date.parse(oscurecer) - minutosZonaHoraria * 60 * 1000;
        var oscurecerLocal = (new Date(oscurecerMiliSeg1970)).toLocaleTimeString("es-ES");
        const icono = $("weather", datos).attr("icon");

        const datosMeteorologia = {
            temperatura: $("temperature", datos).attr("value"),
            sensacion: $("feels_like", datos).attr("value"),
            humedad: $("humidity", datos).attr("value"),
            presionAtm: $("pressure", datos).attr("value"),
            velocidadViento: $("speed", datos).attr("value"),
            direccionViento: $("direction", datos).attr("value"),
            amanecerLocal,
            oscurecerLocal,
            icono: $("weather", datos).first().attr("icon")
        }

        this.escribirEnDocumentoMeteorologia(datosMeteorologia)

    }

    escribirEnDocumentoMeteorologia(datos) {
        const timestamp = Date.now()
        const section = document.createElement("section")
        const h3 = document.createElement("h3")
        const date = new Intl.DateTimeFormat('es-ES', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        }).format(new Date(timestamp));
        h3.textContent = `El tiempo meteorologico hoy ${date}`
        const img = document.createElement("img")
        img.setAttribute("src", `https://openweathermap.org/img/wn/${datos.icono}@2x.png`)
        img.setAttribute("alt", `imagen de la situacion del clima actualmente`)
        var lista = this.pasarALista(datos);
        const main = document.querySelector("main")
        section.insertAdjacentElement("afterbegin", h3)
        section.insertAdjacentElement("beforeend", img)
        section.insertAdjacentHTML("beforeend", lista)
        main.insertAdjacentElement("beforeend", section)
    }

    pasarALista(datos) {
        return `
        <ul>
            <li>Temperatura: ${datos.temperatura} °C</li>
            <li>Sensación térmica: ${datos.sensacion} °C</li>
            <li>Humedad: ${datos.humedad}%</li>
            <li>Presión atmosférica: ${datos.presionAtm} hPa</li>
            <li>Viento: ${datos.velocidadViento} m/s (${datos.direccionViento}°)</li>
            <li>Amanecer: ${datos.amanecerLocal}</li>
            <li>Oscurecer: ${datos.oscurecerLocal}</li>
        </ul>
    `
    }
}

const miciudad = new Ciudad("Velez-Malaga", "España", "Veleño/a")
miciudad.rellenarAtributos("86.048", "-4.124569,36.729258")
const section = document.createElement("section")
const h3 = document.createElement("h3")

h3.textContent = `La ciudad de salida es ${miciudad.getCiudad()} - ${miciudad.getPais()}`
section.appendChild(h3)
section.insertAdjacentHTML("beforeend", miciudad.getInformacionSecundaria());


const meteorologia = document.querySelector("h2")
meteorologia.insertAdjacentElement("afterend", section)

miciudad.escribirCoordenadas()
miciudad.getMeteorologia()
