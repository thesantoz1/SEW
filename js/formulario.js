class Formulario {
    constructor() {
        this.form = document.querySelector("form")
        this.resultado = null
        this.form.addEventListener("submit", (event) => this.analizar(event))
    }

    analizar(event) {
        event.preventDefault()
        this.puntuacion = 0

        const formData = new FormData(this.form)
        this.dureza = formData.get('pregunta7')
        this.descripcion = formData.get('pregunta10')
        this.nombre = formData.get('preguntaFinal')

        if (formData.get('pregunta1') == '19') this.puntuacion++
        if (formData.get('pregunta2') == '2026-09-11') this.puntuacion++
        if (formData.get('ciudad_salida') == 'velez-malaga') this.puntuacion++
        if (formData.get('ciudadLlegada') == 'penas-blancas') this.puntuacion++
        if (formData.get('tipo_etapa') == 'media_montaña') this.puntuacion++
        if (parseFloat(formData.get('pregunta8')) == 210.8) this.puntuacion++
        const hitosSeleccionados = formData.getAll("hitos");
        if (hitosSeleccionados.includes("sprint_intermedio") && hitosSeleccionados.includes("puerto_montaña")) this.puntuacion++ 
        if (parseInt(formData.get('pregunta9'), 10) == 4052) this.puntuacion++

        this.calificar()
    }

    calificar() {
        if (this.resultado) this.resultado.remove()
        this.resultado = document.createElement("p")
        this.resultado.textContent =
            `${this.nombre}, has obtenido ${this.puntuacion} puntos. sobre 8  ` +
            `La dureza que has asignado es ${this.dureza} y tu descripción: ${this.descripcion}`
        this.form.insertAdjacentElement("afterend", this.resultado)
    }


   
}

new Formulario()

