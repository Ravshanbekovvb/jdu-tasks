let index = 0

function bos() {   
    const share_image = document.querySelector('.share_image')
    const d1 = document.querySelector('#card_1')
    const d2 = document.querySelector('#card_2')
    const d3 = document.querySelector('#card_3')

    index++ 

    if (index>5){
        index = 1
    }

    if (index === 1) {
        share_image.style.backgroundImage = "url('./image-2.jpg')"
        d1.style.backgroundImage = "url('./image-3.jpg')"
        d2.style.backgroundImage = "url('./image-4.jpg')"
        d3.style.backgroundImage = "url('./image-5.jpg')"
    } else if (index === 2 ) {
        share_image.style.backgroundImage = "url('./image-3.jpg')"
        d1.style.backgroundImage = "url('./image-4.jpg')"
        d2.style.backgroundImage = "url('./image-5.jpg')"
        d3.style.backgroundImage = "url('./image-1.jpg')"
    } else if (index === 3 ) {
        share_image.style.backgroundImage = "url('./image-4.jpg')"
        d1.style.backgroundImage = "url('./image-5.jpg')"
        d2.style.backgroundImage = "url('./image-1.jpg')"
        d3.style.backgroundImage = "url('./image-2.jpg')"
    } else if (index === 4 ) {
        share_image.style.backgroundImage = "url('./image-5.jpg')"
        d1.style.backgroundImage = "url('./image-1.jpg')"
        d2.style.backgroundImage = "url('./image-2.jpg')"
        d3.style.backgroundImage = "url('./image-3.jpg')"
    } else if (index === 5 ) {
        share_image.style.backgroundImage = "url('./image-1.jpg')"
        d1.style.backgroundImage = "url('./image-2.jpg')"
        d2.style.backgroundImage = "url('./image-3.jpg')"
        d3.style.backgroundImage = "url('./image-4.jpg')"
    }    
    
}


function bos2() {

    const share_image = document.querySelector('.share_image')
    const d1 = document.querySelector('#card_1')
    const d2 = document.querySelector('#card_2')
    const d3 = document.querySelector('#card_3')

    index--
    
    if (index < 1) {
        index = 5
    }


    if (index === 1) {
        share_image.style.backgroundImage = "url('./image-2.jpg')"
        d1.style.backgroundImage = "url('./image-3.jpg')"
        d2.style.backgroundImage = "url('./image-4.jpg')"
        d3.style.backgroundImage = "url('./image-5.jpg')"
    } else if (index === 2 ) {
        share_image.style.backgroundImage = "url('./image-3.jpg')"
        d1.style.backgroundImage = "url('./image-4.jpg')"
        d2.style.backgroundImage = "url('./image-5.jpg')"
        d3.style.backgroundImage = "url('./image-1.jpg')"
    } else if (index === 3 ) {
        share_image.style.backgroundImage = "url('./image-4.jpg')"
        d1.style.backgroundImage = "url('./image-5.jpg')"
        d2.style.backgroundImage = "url('./image-1.jpg')"
        d3.style.backgroundImage = "url('./image-2.jpg')"
    } else if (index === 4 ) {
        share_image.style.backgroundImage = "url('./image-5.jpg')"
        d1.style.backgroundImage = "url('./image-1.jpg')"
        d2.style.backgroundImage = "url('./image-2.jpg')"
        d3.style.backgroundImage = "url('./image-3.jpg')"
    } else if (index === 5 ) {
        share_image.style.backgroundImage = "url('./image-1.jpg')"
        d1.style.backgroundImage = "url('./image-2.jpg')"
        d2.style.backgroundImage = "url('./image-3.jpg')"
        d3.style.backgroundImage = "url('./image-4.jpg')"
    }    
    
}