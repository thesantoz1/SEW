class Carrusel {
    constructor(busqueda) {
        this.busqueda = busqueda
        this.actual = 0
        this.maximo = 4;
    }
    getFotografias() {
        var flickrAPI = "https://api.flickr.com/services/feeds/photos_public.gne?jsoncallback=?";
        $.getJSON(flickrAPI,
            {
                tags: this.busqueda,
                tagmode: "any",
                format: "json"
            })
            .done((data) => {
                this.procesarJSONFotografias(data)
                this.mostrarFotografias()
            })
    }
    procesarJSONFotografias(data) {
        this.fotografias = []
        for (let index = 0; index < 5; index++) {
            const element = data.items[index];
            const url640 = element.media.m.replace("_m.jpg", "_z.jpg");
            this.fotografias.push({
                titulo: element.title || "Fotografía de " + this.busqueda,
                url: url640,
                autor: element.author
            });

        }

    }

    mostrarFotografias() {
        var foto = this.fotografias[this.actual]
        const $articulo = $("<article></article>");
        const $encabezado = $("<h2></h2>").text("Instantáneas de LaVuelta");
        const $imagen = $("<img>")
            .attr("src", foto.url)
            .attr("alt", foto.titulo);

        $articulo.append($encabezado, $imagen);
        $("main").append($articulo);

        setInterval(this.cambiarFotografia.bind(this), 3000)
    }
    cambiarFotografia() {

        this.actual = (this.actual + 1) % this.fotografias.length;
        const siguienteFoto = this.fotografias[this.actual];
        var img = $(" article h2 + img ")

        img
            .attr("src", siguienteFoto.url)
            .attr("alt", siguienteFoto.titulo);
    }
}
var c = new Carrusel("LaVuelta")
c.getFotografias()
