class Noticias {
    constructor(busqueda, url) {
        this.busqueda = busqueda
        this.url = url
    }

    async buscar() {
        try {
            const respuesta = await fetch(this.url);
            const datos = await respuesta.json();
            this.procesarInformacion(datos)
        } catch (error) {
            console.error("Error al consultar NewsAPI con fetch:", error.message);
        }
    }
    procesarInformacion(datos) {
        const section = document.createElement("section")
        section.setAttribute("title", "Noticias")
        const titulo = document.createElement('h3');
        titulo.textContent = 'Noticias';
        seccion.appendChild(titulo);
        if (!datos || !Array.isArray(datos.data) || datos.data.length === 0) {
            const aviso = document.createElement('p');
            aviso.textContent = 'No hay noticias disponibles.';
            contenedor.appendChild(aviso);
            return;
        }
        datos.data.forEach(element => {
            const h3 = document.createElement("h3")
            h3.textContent = element.title
            const p = document.createElement("p")
            p.textContent = element.description
            const a = document.createElement("a")
            a.setAttribute("href", element.url)
            a.textContent = "Enlace a la noticia"

            section.insertAdjacentElement("beforeend", h3)
            section.insertAdjacentElement("beforeend", p)
            section.insertAdjacentElement("beforeend", a)
        });

        const main = document.querySelector("main")
        main.insertAdjacentElement("beforeend", section)
    }
}
const busqueda = "La Vuelta españa 2026";
const apiKey = "rjaNCBNOHFduvsy8Mp8blfePwazWRqwBPCgJGrWk";
const url = `https://api.thenewsapi.com/v1/news/all?language=es&search=${encodeURIComponent(busqueda)}&api_token=${apiKey}`;
new Noticias(busqueda, url).buscar()