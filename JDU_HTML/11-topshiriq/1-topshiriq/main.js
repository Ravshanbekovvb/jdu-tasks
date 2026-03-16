const body = document.querySelector('body')

body.style.backgroundColor = 'yellow'
body.style.display = 'flex'
body.style.justifyContent = 'center'
body.style.alignItems = 'center'
body.style.flexDirection = 'column'

const h1 = document.createElement('h1')
body.appendChild(h1);
h1.textContent = 'CSS Color Text Box'
h1.style.fontSize = '80px'
h1.style.color = 'darkRed'

    const div1 = document.createElement('div')
    body.appendChild(div1)
    div1.style.display = 'grid'
    div1.style.gridTemplateColumns = '1fr 1fr'
    div1.style.gridTemplateRows = '1fr 1fr'
    div1.style.rowGap = '15px'
    div1.style.columnGap = '50px'



                const box1 = document.createElement('div')
                div1.appendChild(box1)
                box1.textContent = 'this is a simple text box with background color 02f3ef'
                box1.style.backgroundColor = '#02f3ef'
                box1.style.padding = '30px'
                box1.style.borderRadius = '15px'

                const box2 = document.createElement('div')
                div1.appendChild(box2)
                box2.textContent = 'this is a simple text box with background color 02f3ef'
                box2.style.backgroundColor = 'silver'
                box2.style.padding = '30px'
                box2.style.borderRadius = '15px'

                const box3 = document.createElement('div')
                div1.appendChild(box3)
                box3.textContent = 'this is a simple text box with background color 02f3ef'
                box3.style.backgroundColor = 'pink'
                box3.style.padding = '30px'
                box3.style.borderRadius = '15px'

                const box4 = document.createElement('div')
                div1.appendChild(box4)
                box4.textContent = 'this is a simple text box with background color 02f3ef'
                box4.style.backgroundColor = 'red'
                box4.style.padding = '30px'
                box4.style.borderRadius = '15px'


    const div2 = document.createElement('div')
    body.appendChild(div2)
    div2.style.width = '100%'
    div2.style.display = 'flex'
    div2.style.flexDirection = 'column'
    div2.style.marginTop = '20px'
    
                

                const box5 = document.createElement('div')
                div2.appendChild(box5)
                box5.textContent = 'This is a sample text box with background color green with white text'
                box5.style.padding = '30px'
                box5.style.backgroundColor = 'darkGreen'
                box5.style.color = 'white'
                box5.style.borderRadius = '15px'
                box5.style.textAlign = 'center'

                const box6= document.createElement('div')
                div2.appendChild(box6)
                box6.style.padding = '30px'
                box6.style.marginTop = '15px'
                box6.textContent = 'This is a sample text box with background color purple with white text'
                box6.style.backgroundColor = 'purple'
                box6.style.color = 'white'
                box6.style.borderRadius = '15px'
                box6.style.textAlign = 'center'





