const body = document.querySelector('body')
body.style.backgroundColor = '#f4f5f9' 
body.style.display = 'flex'
body.style.alignItems = 'center'


    const card1 = document.createElement('div')
    card1.classList.add('hover')
    body.appendChild(card1)
    card1.style.height = '80%'
    card1.style.width = '25%'
    card1.style.margin = ('0 30px')
    card1.style.backgroundColor = 'white'
    card1.style.borderRadius = '0 35px 0 0'
    card1.style.boxShadow = '10px 10px 20px rgba(0, 0, 0, 0.5)'
    card1.style.display = 'flex'
    card1.style.alignItems = 'center'
    card1.style.flexDirection = 'column'
    card1.style.cursor = 'pointer'

        const card1_img = document.createElement('img')
        card1.appendChild(card1_img)
        card1_img.style.maxWidth = '80%'
        card1_img.style.margin = '30px 0'
        card1_img.src = './image-4.png'

        const card1_h3 = document.createElement('h3')
        card1.appendChild(card1_h3)
        card1_h3.textContent = 'Education'
        card1_h3.style.color = 'black'


    const card2 = document.createElement('div')
    card2.classList.add('hover')
    body.appendChild(card2)
    card2.style.height = '80%'
    card2.style.width = '25%'
    card2.style.margin = ('0 30px')
    card2.style.backgroundColor = 'white'
    card2.style.borderRadius = '0 35px 0 0'
    card2.style.boxShadow = '10px 10px 20px rgba(0, 0, 0, 0.5)'
    card2.style.display = 'flex'
    card2.style.alignItems = 'center'
    card2.style.flexDirection = 'column'
    card2.style.cursor = 'pointer'

        const card2_img = document.createElement('img')
        card2.appendChild(card2_img)
        card2_img.style.maxWidth = '80%'
        card2_img.style.margin = '30px 0'
        card2_img.src = './image-1.png'

        const card2_h3 = document.createElement('h3')
        card2.appendChild(card2_h3)
        card2_h3.textContent = 'Credentialing'
        card2_h3.style.color = 'black'


    const card3 = document.createElement('div')
    card3.classList.add('hover')
    body.appendChild(card3)
    card3.style.height = '80%'
    card3.style.width = '25%'
    card3.style.margin = ('0 30px')
    card3.style.backgroundColor = 'white'
    card3.style.borderRadius = '0 35px 0 0'
    card3.style.boxShadow = '10px 10px 20px rgba(0, 0, 0, 0.5)'
    card3.style.display = 'flex'
    card3.style.alignItems = 'center'
    card3.style.flexDirection = 'column'
    card3.style.cursor = 'pointer'

        const card3_img = document.createElement('img')
        card3.appendChild(card3_img)
        card3_img.style.maxWidth = '80%'
        card3_img.style.margin = '30px 0'
        card3_img.src = './image-3.png'

        const card3_h3 = document.createElement('h3')
        card3.appendChild(card3_h3)
        card3_h3.textContent = 'Wallet'
        card3_h3.style.color = 'black'


    const card4 = document.createElement('div')
    card4.classList.add('hover')
    body.appendChild(card4)
    card4.style.height = '80%'
    card4.style.width = '25%'
    card4.style.margin = ('0 30px')
    card4.style.backgroundColor = 'white'
    card4.style.borderRadius = '0 35px 0 0'
    card4.style.boxShadow = '10px 10px 20px rgba(0, 0, 0, 0.5)'
    card4.style.display = 'flex'
    card4.style.alignItems = 'center'
    card4.style.flexDirection = 'column'
    card4.style.cursor = 'pointer'

        const card4_img = document.createElement('img')
        card4.appendChild(card4_img)
        card4_img.style.maxWidth = '80%'
        card4_img.style.margin = '30px 0'
        card4_img.src = './image-2.png'

        const card4_h3 = document.createElement('h3')
        card4.appendChild(card4_h3)
        card4_h3.textContent = 'Human Resources'
        card4_h3.style.color = 'black'



    card1.addEventListener('mouseover',()=> {
        card1.style.backgroundColor = '#ffd861'
        card1.style.boxShadow = '10px 10px 20px rgba(0, 0, 0, 0.1)'
    })
    card1.addEventListener("mouseout", () =>{
        card1.style.backgroundColor = 'white'
        card1.style.boxShadow = '10px 10px 20px rgba(0, 0, 0, 0.5)'
    })


    card2.addEventListener('mouseover',()=> {
        card2.style.boxShadow = '10px 10px 20px rgba(0, 0, 0, 0.1)'
        card2.style.backgroundColor = '#ffd861'
    })
    card2.addEventListener("mouseout", () =>{
        card2.style.boxShadow = '10px 10px 20px rgba(0, 0, 0, 0.5)'
        card2.style.backgroundColor = 'white'
    })


    card3.addEventListener('mouseover',()=> {
        card3.style.boxShadow = '10px 10px 20px rgba(0, 0, 0, 0.1)'
        card3.style.backgroundColor = '#ffd861'
    })
    card3.addEventListener("mouseout", () =>{
        card3.style.boxShadow = '10px 10px 20px rgba(0, 0, 0, 0.5)'
        card3.style.backgroundColor = 'white'
    })


    card4.addEventListener('mouseover',()=> {
        card4.style.boxShadow = '10px 10px 20px rgba(0, 0, 0, 0.1)'
        card4.style.backgroundColor = '#ffd861'
    })
    card4.addEventListener("mouseout", () =>{
        card4.style.boxShadow = '10px 10px 20px rgba(0, 0, 0, 0.5)'
        card4.style.backgroundColor = 'white'
    })


