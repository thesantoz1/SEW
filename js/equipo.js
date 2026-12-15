class Ciclista{
    constructor (dorsal , nacionalidad , nacionalidad_codigo, nombre ,apellidos, fecha_nacimiento){
        this.dorsal=dorsal
        this.nacionalidad = nacionalidad
        this.nacionalidad_codigo = nacionalidad_codigo
        this.nombre = nombre
        this.apellidos = apellidos
        this.fecha_nacimiento = fecha_nacimiento
    }

    getNombreCompleto(){
        return `${this.nombre} - ${this.apellidos}`
    }

     getDorsal(){
        return this.dorsal
    }

     getInformacionAdicional(){
        return `${this.fecha_nacimiento}, ${this.nacionalidad}`
    }

}


class Equipo{
    constructor(nombreEquipo, codigoUCI, pais){
        this.nombreEquipo = nombreEquipo
        this.codigoUCI = codigoUCI
        this.pais = pais;
        this.alineacionCiclistas = []
    }

    rellenarAtributos(nombreGerente, categoria,direccion){
        this.nombreGerente = nombreGerente
        this.categoria = categoria
        this.direccion = direccion
    }

    datosBasicos(){
        return `El nombre del equipo es: ${this.nombreEquipo} 
        y su codigo UCI : ${this.codigoUCI}`
    }

    getPais(){
        return this.pais
    }

    getInformacionSecundaria(){
        return `
            <ul>
                <li>Nombre del director: ${this.nombreGerente}</li>
                <li>Categoria :  ${this.categoria}</li>
            </ul>
        `;
    }

    getPaginaWeb(){
          const primeraSeccion = document.querySelector('section:first-of-type')
          const a = document.createElement("a")
          a.textContent = "Pulsa Aqui para saber mas del equipo"
          a.href = "https://www.lavuelta.es/es/equipo/SOQ/soudal-quick-step"
          primeraSeccion.insertAdjacentElement("beforeend",a)

    }

    async leerEquipo(){
        const corredores = await fetch('js/lavuelta.json')
                            .then( promesa => {
                                return promesa.json()
                            })
                            .then(datos => {
                                const equipo = datos.equipos.find(equipo => equipo.codigo_uci == this.codigoUCI)
                                return equipo.corredores
                            
                            })
       this.alinearCiclistas(corredores)

      
    }

    alinearCiclistas(corredores){
        corredores.forEach(element => {
            var ciclista = new Ciclista(element.dorsal,element.nacionalidad,
                element.nacionalidad_codigo,element.nombre,
                element.apellidos, element.fecha_nacimiento)

            this.alineacionCiclistas.push(ciclista)
        });
        this.alineacionCiclistas.sort( (a,b) => a.dorsal - (b.dorsal))
        this.mostrarAlineacion()
    }

    mostrarAlineacion(){
        this.alineacionCiclistas.forEach(element => {
            const article = document.createElement("article")
            const h4 = document.createElement("h4")
            h4.textContent = element.getNombreCompleto()
            const p1 = document.createElement("p")
            p1.textContent = element.getDorsal()
            const img = document.createElement("img")
            img.src="multimedia/ciclista.png" 
            img.alt="Ciclista generico"
            const p2 = document.createElement("p")
            p2.textContent = element.getInformacionAdicional()

            article.insertAdjacentElement("beforeend",h4)
            article.insertAdjacentElement("beforeend",p1)
            article.insertAdjacentElement("beforeend",img)
            article.insertAdjacentElement("beforeend",p2)

            const seccion = document.querySelectorAll('section')[1]
            seccion.insertAdjacentElement("beforeend",article)

        });
    }
}
var miequipo = new Equipo("Soudal Quick-Step","SOQ","Belgica")
miequipo.rellenarAtributos("STEELS Tom","UCI WorldTeam")
const section = document.createElement("section")
const h3 = document.createElement("h3")
h3.textContent = `${miequipo.datosBasicos()} y el pais que representa es : 
                ${miequipo.getPais()}`
section.insertAdjacentElement("beforeend",h3)
section.insertAdjacentHTML("beforeend",miequipo.getInformacionSecundaria())
const equipo = document.querySelector("h2")
equipo.insertAdjacentElement("afterend",section)

const sectionDocument=document.querySelector("h2 + section")
sectionDocument.insertAdjacentElement("afterend",section)


miequipo.getPaginaWeb()

miequipo.leerEquipo()
