function stone() {
    let sanoq_me = document.querySelector('#sanoq_me')
    let sanoq_comp = document.querySelector('#sanoq_comp')
    let info = document.getElementById('info')
    let image = document.getElementById('my_image')
    let image1 = document.getElementById('comps_image')
    let sanoq_m = Number(sanoq_me.textContent)
    let sanoq_com = Number(sanoq_comp.textContent)
    image.src = './stone_comp.png'
    image.style.transform = 'scale(-1, 1)'

   
    let oyin = {
        number : Math.floor(Math.random()*3),
        info: function() {
            if (this.number === 0 ) {
                return 'DRAW'
            } else if (this.number === 1) {
                return 'LOSE'
            } else if (this.number === 2 ) {
                return 'WIN'
            }
        },

        path: function() {
            if (this.number === 0){
                return './stone_comp.png'
            } else if (this.number === 1) {
                return './paper_comp.png'
            } else if (this.number === 2) {
                return './qaychi_comp.png'
            }
        }
    }

    info.textContent = oyin.info()
    image1.src = oyin.path()

    if (oyin.info() === 'LOSE') {
        sanoq_com = sanoq_com + 1
        sanoq_comp.textContent = sanoq_com
    } else if (oyin.info() === 'WIN') {
        sanoq_m  = sanoq_m + 1
        sanoq_me.textContent = sanoq_m
    }
    
}
// 0 = tosh  1 = qogoz  2 = qaychi
function paper(number) {
    let sanoq_me = document.querySelector('#sanoq_me')
    let sanoq_comp = document.querySelector('#sanoq_comp')
    let info = document.getElementById('info')
    let image = document.getElementById('my_image')
    let image1 = document.getElementById('comps_image')
    let sanoq_m = Number(sanoq_me.textContent)
    let sanoq_com = Number(sanoq_comp.textContent)
    image.src = './paper_comp.png'
    image.style.transform = 'scale(-1, 1)'
    
    let oyin = {
        number : Math.floor(Math.random()*3),
        info: function() {
            if (this.number === 0 ) {
                return 'WIN'
            } else if (this.number === 1) {
                return 'DRAW'
            } else if (this.number === 2 ) {
                return 'LOSE'
            }
        },
        path: function() {
            if (this.number === 0){
                return './stone_comp.png'
            } else if (this.number === 1) {
                return './paper_comp.png'
            } else if (this.number === 2) {
                return './qaychi_comp.png'
            }

        }
    }
    info.textContent = oyin.info()
    image1.src = oyin.path()

    if (oyin.info() === 'LOSE') {
        sanoq_com = sanoq_com + 1
        sanoq_comp.textContent = sanoq_com
    } else if (oyin.info() === 'WIN') {
        sanoq_m  = sanoq_m + 1
        sanoq_me.textContent = sanoq_m
    }
}
// 0 = tosh  1 = qogoz  2 = qaychi
function SCISSORS(number) {
    let sanoq_me = document.querySelector('#sanoq_me')
    let sanoq_comp = document.querySelector('#sanoq_comp')
    let info = document.getElementById('info')
    let image = document.getElementById('my_image')
    let image1 = document.getElementById('comps_image')
    let sanoq_m = Number(sanoq_me.textContent)
    let sanoq_com = Number(sanoq_comp.textContent)
    image.src = './qaychi_comp.png'
    image.style.transform = 'scale(-1, 1)'

    let oyin = {
        number : Math.floor(Math.random()*3),
        info: function() {
            if (this.number === 0 ) {
                return 'LOSE'
            } else if (this.number === 1) {
                return 'WIN'
            } else if (this.number === 2 ) {
                return 'DRAW'
            }
        },
        path: function() {
            if (this.number === 0){
                return './stone_comp.png'
            } else if (this.number === 1) {
                return './paper_comp.png'
            } else if (this.number === 2) {
                return './qaychi_comp.png'
            }
        }
    }
    info.textContent = oyin.info()
    image1.src = oyin.path()

    if (oyin.info() === 'LOSE') {
        sanoq_com = sanoq_com + 1
        sanoq_comp.textContent = sanoq_com
    } else if (oyin.info() === 'WIN') {
        sanoq_m  = sanoq_m + 1
        sanoq_me.textContent = sanoq_m
    }
}