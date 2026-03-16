let left_arrow = document.querySelector('.bx-chevron-left')
let rigth_arrow = document.querySelector('.bx-chevron-right')
const right = document.querySelector('.for')
const left = document.querySelector('.bx-rotate-180')
const background = document.querySelector('.background_fon');
const musics = ['./musics/173344079.out.mp3','./musics/KETGIM KELMAYAPTI   RAHMATILLA YUSUPOV.mp3','./musics/muzlome_Billie_Eilish_Khalid_-_Lovely_62583778.mp3','./musics/Я по уши в тебя влюблен   Мияги.mp3']
let audio = document.querySelector('.audio')
let play = document.querySelector('.bx-play')
let Hour = document.querySelector('.Time1')
let Sana = document.querySelector('.date1')
let hello = document.querySelector('.hello')
const strelka = document.querySelector('.bx-sync')
let gaplar = document.querySelector('.gaplar')
let author = document.querySelector('.author')
let index;

function oyna(raqam) {
    index = raqam
    audio.src = musics[raqam]
    audio.load()
    audio.play()
    return index
}

play.addEventListener('click', () => {
    if (audio.paused) {
        audio.play()
        play.classList.remove('bx-pause')
        play.classList.add('bx-play')
    } else {
        audio.pause()
        play.classList.add('bx-pause')
        play.classList.remove('bx-play')        
    }
})

left.addEventListener('click', ()=> {
    index--
    if (index === -1){index = 3}
    audio.src = musics[index]
    audio.play()
})

right.addEventListener('click', ()=> {
    audio.pause()
    index++
    if (index === 4){index = 0}
    audio.src = musics[index]
    audio.play()
})

let City = document.querySelector('.city')
let cloud = document.querySelector('.cloud')
let temperature = document.querySelector('.temperature')
let wind = document.querySelector('.wind')
let homudity = document.querySelector('.homudity')
const APIkey = 'c7b9180d7d90f33365abe38b65a5485d'

City.addEventListener('input', () => {
    let city = City.value;

    if (!city) {
        cloud.textContent = '';
        temperature.textContent = '';
        wind.textContent = '';
        homudity.textContent = '';
        return;
    }

    const path = `http://api.openweathermap.org/data/2.5/weather?q=${city}&appid=${APIkey}&units=metric`;

    fetch(path)
        .then(response => {
            if (!response.ok) {
                throw new Error(`Xato: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            console.log(data);

            let TEMP = data.main.temp;
            let WIND = data.wind.speed;
            let HUMIDITY = data.main.humidity;

            if (data.clouds.all > 10) {
                cloud.textContent = 'Bulutli';
            } else {
                cloud.textContent = 'Bulutsiz';
            }

            temperature.textContent = `Temperature: ${TEMP} °C`;
            wind.textContent = `Wind speed: ${WIND} m/s`;
            homudity.textContent = `Humidity: ${HUMIDITY} %`;
        })
        .catch(error => {
            console.log(error.text);
            
        });
});




const accessKey = 'Y-yJYINRiQ5fAiQ4OJnl5ma1mz_P5zt6TkR8OVIsGg0'
const unsplashUrl = `https://api.unsplash.com/photos/random?client_id=${accessKey}&count=10`;
let list = []

document.addEventListener('DOMContentLoaded',function() {
    fetch(unsplashUrl)
        .then(res => {

            if (!res.ok){
                console.log(`qaytgan javob ok statusi emas`);
            } return res.json()
        })
        .then((data) => {
            list = data
            background.style.backgroundImage = `url('${data[0].urls.raw}')`
            return data
        })    
})


let k = 0

left_arrow.addEventListener('click',()=>{
    k++
    if (k === 10) {
        k = 0
    }

    background.style.backgroundImage = `url('${list[k].urls.raw}')`
    })

rigth_arrow.addEventListener('click',()=>{
    k--
    if (k === -1) {
        k = 9
    }

    background.style.backgroundImage = `url('${list[k].urls.raw}')`
    })

document.addEventListener('DOMContentLoaded',function() {
    function nowTime() {

        let now = new Date() 
        let data = now.getDate()
        let day = now.getDay() 
        let month = now.getMonth()
    
        const months = ["January", "February", "March", "April", "May", "June","July", "August", "September", "October", "November", "December"]
        const days = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"]
        
        Sana.textContent = `${days[day]}, ${months[month]} ${data}`
    
        let hour = now.getHours().toString().padStart(2,'0')
        let minute = now.getMinutes().toString().padStart(2,'0')
        let secund = now.getSeconds().toString().padStart(2,'0')
    
        Hour.textContent = `${hour}:${minute}:${secund}`
    
        if (hour > '06' && hour < '12') {
            hello.textContent = 'Good morning, Ser'
        } else if (hour > '12' && hour < '18') {
            hello.textContent = 'Good afternoon, Ravshanbekov'
        }else if (hour > '18' ) {
            hello.textContent = 'Good Evening, Ser'
        }
    }
    setInterval(nowTime, 1000)
})


strelka.addEventListener('click', ()=> {
    fetch('https://recite.onrender.com/api/v1/random')
        .then(response => {
            return response.json();
        })
        .then(data => {
            gaplar.textContent = `"${data.quote}"`
            author.innerHTML = `<i>${data.author}</i>`
            // Tasodifiy iqtibosni ko'rsatish
        })
        .catch(error => {
            console.error('Error:', error);
        });
})