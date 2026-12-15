class Menu{
    constructor(){
        this.button = document.querySelector("header>button")
        this.menu = document.querySelector("header > nav")
        this.button.addEventListener("click",this.desplegar.bind(this))
    }
    desplegar(){
        const estaAbierto = this.menu.classList.toggle("abierto")
        if(estaAbierto){
            this.button.textContent = "X";
            this.button.setAttribute("aria-expanded", "true");
            this.button.setAttribute("aria-label", "Cerrar menú de navegación");
        } else{
            this.button.textContent = "☰";
            this.button.setAttribute("aria-expanded", "false");
            this.button.setAttribute("aria-label", "Abrir menú de navegación");
        }
        
    }
}

const menu = new Menu();