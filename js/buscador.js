class Buscador {
    constructor() {
        const imagen = document.querySelector("search label img")
        const s_input = document.querySelector("search input")
        imagen.addEventListener("click", this.buscar.bind(this))
        s_input.addEventListener("keypress", (event) => {
            if (event.key === 'Enter') {
                this.buscar();
            }
        })

    }

    buscar() {
        this.limpiar_busqueda()
        var resultados = []
        var textoABuscar = document.querySelector("search input").value
        if (textoABuscar != "") {
            var regexp = RegExp(textoABuscar, 'gi')
            let tree = document.createTreeWalker(document.querySelector("body"),
                NodeFilter.SHOW_TEXT)
            let nodo
            while ((nodo = tree.nextNode()) !== null) {
                if (regexp.test(nodo.textContent)) {
                    resultados.push(nodo);
                }
            }
        }
        console.log(resultados)
        resultados.forEach(element => {
            var new_text = element.textContent.replaceAll(regexp, '<mark>$&</mark>')
            element.parentElement.innerHTML = new_text

        });
    }

    limpiar_busqueda() {
        var elementosMarcados = document.querySelectorAll("mark")
        elementosMarcados.forEach(element => {

            const textoOriginal = element.textContent;

            const nodoTexto = document.createTextNode(textoOriginal);

            element.replaceWith(nodoTexto);
        });

        document.normalize()
    }
}
new Buscador()