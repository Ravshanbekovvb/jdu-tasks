function nowTime() {
    let time = document.querySelector('.time')
    let weekday = document.querySelector('.data')

    let now = new Date() 
    let data = now.getDate()
    let day = now.getDay() 
    let month = now.getMonth()

    const months = ["January", "February", "March", "April", "May", "June","July", "August", "September", "October", "November", "December"]
    const days = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"]
    


    let hour = now.getHours().toString().padStart(2,'0')
    let minute = now.getMinutes().toString().padStart(2,'0')
    let secund = now.getSeconds().toString().padStart(2,'0')

    let share2 = `${days[day]}, ${months[month]} ${data}`
    let share1 = `${hour}:${minute}:${secund}`

    share3 = `${time.textContent = share1}${weekday.textContent = share2}`

    return share3
}

document.addEventListener('DOMContentLoaded',function() {
    setInterval(nowTime, 1000)
})

const musics = ['./musics/Stereo.mp3',"./musics/Девочка с картинки - Егор Крид.mp3","./musics/Zubi - sugar.mp3","./musics/Tohir Sodiqov - sevaman.mp3","./musics/Stromae - Formidable.mp3","./musics/Сантиз х Саша Хрипа.mp3","./musics/soginsam.mp3","./musics/Maher Zain - Rahmatun Lil'Alamin.m4a","./musics/Морозы.mp3","./musics/ЕГОР КРИД, Валерия - Часики.mp3"]




let lyrics = [`When you're gonna stop breaking my heart?
I don't wanna be another one
Paying for the things I never done
Don't let go, don't let go to my love

Can I get to your soul?
Can you get to my thought?
Can we promise we won't let go?
All the things that I need

All the things that you need
You can make it feel so real
'Cause you can't deny, you've blown my mind
When I touch your body

I feel I'm losing control
'Cause you can't deny, you've blown my mind
When I see you, baby
I just don't want to let go

I hate to see you cry
Your smile is a beautiful lie
I hate to see you cry
My love is dying inside
I can fix all those lies

Oh baby, baby I run, but I'm running to you
You won't see me cry, I'm hiding inside
My heart is in pain but I'm smiling for you
Can I get to your soul?

Can you get to my thought?
Can we promise we won't let go?
All the things that I need
All the things that you need

You can make it feel so real
'Cause you can't deny, you've blown my mind
When I touch your body
I feel I'm losing control

'Cause you can't deny, you've blown my mind
When I see you baby
I just don't want to let go
When you're gonna stop breaking my heart?

Don't let go, don't let go to my love
I hate to see you cry
Your smile is a beautiful lie
I hate to see you cry

My love is dying inside
I hate to see you cry
My love is dying inside
I hate to see you cry

My love is dying inside
I can fix all those lies
Oh baby, baby I run, but I'm running to you
You won't see me cry, I'm hiding inside

My heart is in pain but I'm smiling for you
Oh baby, I'll try to make the things right
I need you more than air when I'm not with you
Please don't ask me why, just kiss me this time
My only dream is about you and I`,

`Эта девочка с картинки
Мне так нравятся на волосах её резинки
Только не делите нас на половинки
Я люблю её, она любит вечеринки (моя девочка, эта девочка с картинки)

Какое, нафиг, платье? Ей по душе спортивки
Ты вышел с чата, ведь ты для неё ошибка
Она уйдёт и в памяти оставит лишь обрывки
Зайдёт на пати и там соберёт все сливки

Эта девочка топ (воу)
Круче, чем Фотошоп (да)
В сердце пуля как Глок (пиу)
Ты для неё не готов (не-а)

Тебе в голову лезет (в голову лезет)
Эти строки для песен (песен)
Она не рядом, да, бесит (бесит)
Но раз влюбился — добейся

Эта девочка с картинки
Мне так нравятся на волосах её резинки
Только не делите нас на половинки
Я люблю её, но она любит вечеринки (моя девочка)

Эта девочка с картинки
Мне так нравятся на волосах её резинки
Только не делите нас на половинки
Я люблю её, но она любит вечеринки (моя девочка, эта девочка с картинки)

Какие, нафиг, туфли? Ей по душе кроссовки
Ты не узнаешь, где её татуировки
Она уйдёт, ей так плевать на все твои уловки
Но я же знаю, что у нас будет в концовке

Я люблю её тело, сладкая будто Nutella
Снимаю с неё Margiela, всё внутри онемело
Эта бэйби-мечта, ты такая одна
Но в одном ты права, между нами провал

Эта девочка топ (воу)
Круче, чем Фотошоп (да)
В сердце пуля как Глок (пиу)
Ты для неё не готов (не-а)

Тебе в голову лезет (в голову лезет)
Эти строки для песен (песен)
Она не рядом, да, бесит (бесит)
Но раз влюбился — добейся

Эта девочка с картинки
Мне так нравятся на волосах её резинки
Только не делите нас на половинки
Я люблю её, но она любит вечеринки (моя девочка)

Эта девочка с картинки
Мне так нравятся на волосах её резинки
Только не делите нас на половинки
Я люблю её, но она любит вечеринки (моя девочка, эта девочка с картинки)`,

`Know me when I am a slave
Not when I am king
Don't claim your royalty (Big daddy)
Know me when Iam small

Not when I am big
I will stumble over this (Don't call me sugar)
I missed you yesterday
Even when you said

This is not the way
No more playing game
I'm breaking all the chain
We cannot stay same (We cannot stay the same)

Fimile, don't call me sugar
Don't touch the fire
Don't give me drama
My best friend lover

When no money
She no give honey
She wan leave daddy
Big daddy

Fimile, don't call me sugar
Don't touch the fire
Don't give me drama
My best friend lover

When no money
She no give honey
She wan leave daddy
Big daddy

Hold me when I am blind
Not when I can see
I can see my destiny (I can see my destiny)
I know I don't have much

My love should be enough
I guess you wanted more (Wanted more money)
Called me yesterday
I saw but walked away

This hate cannot surface (even peter needs a pan)
You left me on the ground
You turned your back around
Now I'm feeling down (Feelin' underground)

Fimile, don't call me sugar
Don't touch the fire
Don't give me drama
My best friend lover

When no money
She no give honey
She wan leave daddy
Big daddy
Fimile, don't call me sugar
Don't touch the fire
Don't give me drama
My best friend lover
When no money
She no give honey
She wan leave daddy
Big daddy`,

`Necha bor sevmayman deb men o’zimga,
Shuncha bor adashdim boqib ko’zingga.
Yana sen, yana sening vasling aqlu-xayolimda,
Sen o’chmas yagona mavzuyimsan umrimda.

Shoirlikda yo’qdir ma’no, aniqdir yozganlarim,
Oddiyroqdir qo’shig’im ham, balki yoqmaydi.
Tasvirlashga so’zim yo’q, baholashga o’rin yo’q,
Orzu qilsam umid yo’q, o’zgarmasin hech narsa.

Sevaman, bu yetmaydi, bilaman,
Sevaman, ishonmaysan, bilaman.

Yodimda so’nggi qilgan xatolarim,
Sevgi yo’q, ishonmanglar deganlarim.
Endi-chi, tanirmi bu ahvolda meni do’stlarim?
Tushunar yoki kularmikinlar, bilmadim.

Go’yoki zanjirband qalbim endi sening mehringga,
Ko’rinmas kishanlar solgan ajib sehringga.
Ta’riflashga o’rin yo’q, baholashgachi sovrin yo’q,
Bundan o’zga chora yo’q, o’zgarmasin hech narsa.

Sevaman, bu yetmaydi, bilaman,
Sevaman, ishonmaysan, bilaman.

Nahot menmas, kimdir o’zga
Asalim deb, seni erkalasa?
Alamdaman, sen befarqsan,
Kim bilansan?

Sevaman, bu yetmaydi, bilaman,
Sevaman, ishonmaysan, bilaman. (x2)`,

`Formidable, formidable
Tu étais formidable, j'étais fort minable
Nous étions formidables
Formidable

Tu étais formidable, j'étais fort minable
Nous étions formidables
Oh, Bébé, oups, Mademoiselle
J'vais pas vous draguer, promis juré

J'suis célibataire, depuis hier, putain
J'peux pas faire d'enfant et bon, c'est pas...
Hé, reviens, cinq minutes quoi, j't'ai pas insultée
J'suis poli, courtois, et un peu fort bourré

Mais pour les mecs comme moi
Vous avez autre chose à faire, hein
M'auriez vu hier
J'étais formidable, formidable

Tu étais formidable, j'étais fort minable
Nous étions formidables
Formidable
Tu étais formidable, j'étais fort minable

Nous étions formidables
Oh, tu t'es regardé? Tu t'crois beau
Parce que tu t'es marié? Mais c'est qu'un anneau
Mec, t'emballes pas

Elle va t'larguer comme elles le font chaque fois
Et puis l'autre fille, tu lui en as parlé?
S'tu veux j'lui dis, comme ça c'est réglé
Et au petit aussi, enfin si vous en avez

Attends trois ans, sept ans et là vous verrez
Si c'est formidable, formidable
Tu étais formidable, j'étais fort minable
Nous étions formidables

Formidable
Tu étais formidable, j'étais fort minable
Nous étions formidables
Hé petite, oh pardon, petit

Tu sais dans la vie, y a ni méchants ni gentils
Si Maman est chiante
C'est qu'elle a peur d'être mamie
Si Papa trompe Maman

C'est parce que Maman vieillit, tiens
Pourquoi t'es tout rouge? Ben reviens gamin
Et qu'est-ce que vous avez tous
À me regarder comme un singe, vous?

Ah oui, vous êtes saints, vous
Bande de macaques
Donnez-moi un bébé singe
Il sera formidable, formidable

Tu étais formidable, j'étais fort minable
Nous étions formidables
Formidable
Tu étais formidable, j'étais fort minable
Nous étions formidables`,

`Вернуть бы время, хотя бы год назад,
Когда ещё не встретил твои карие глаза,
Когда твоя улыбка не свела с ума,
Когда твоя прядь волос не обвела меня.
Я бы не влюбился не в другую, не в тебя
И щас бы был один, как был один тогда,
Согласен с тем, что одному по жизни плохо,
Скажу всем откровенно, что сейчас мне по хуй.

Да, признаюсь всем, что я любил,
Любил тебя и каждый миг с тобой ценил,
Ценил я поцелуи и твои объятия,
Но ты за годы сумела любовь мою распять.
12 месяцев пролетели незаметно,
За это время заебала ты меня конкретно,
Но всё проходит, горе, радость и любовь,
Я начинаю жить с нуля, вновь и вновь!

Теперь ты объясни мне что между нами вышло,
Ты разлюбила или у тебя поехала крыша,
Или скорее всего, разлюбил я,
Какая разница, впринципе одна хуйня.
За этот год, много, что произошло,
Время любви, на время не навести перешло,
Хотя сейчас с другой и мне совсем не плохо,
Люблю её, а на тебя похуй.

Похуй вообще на то, где ты, сейчас с кем ты,
Под спайсами, ромашками или ещё под чем-то,
Похуй вообще на то, жива ты или нет,
Если тебя увижу, даже не скажу привет!
Ты доиграла свою роль, нашей безумной песни,
Ты показала свою сущность, Володь я бездарь,
Мне нужен ангел, а не бес как ты,
И он сейчас со мной, а в прошлом все равно ты!

Но всё проходит, горе, радость и любовь,
Я начинаю жить с нуля вновь и вновь,
Безответная любовь и мы с тобою поклялись,
Пошла ты нахуй, без тебя мне тоже заебись!`,

`Sog'insam Otajonim izlayin qayerlardan?
Sog'insam nurjahonim izlayin qayerlardan?

Hovlimiz sahnasida izlari qolganmikan?
O'g'lining oq yuzida islari qolganmikan?
Yo ko'zgu nigohlari payt poylab turganmikan?
Sog'insam Otajonim izlayin qayerlardan?

Dasturxon yozilganda ne'matlar to'kiladi
Termulib o'ltiraman yuragim eziladi
Ko'ray deb anorlar ham chokidan so'kiladi
Sog'insam Otajonim izlayin qayerlardan?

Oqsoqol otalarga qush kabi talpinaman
Ko'rsam gar suratlarin suv kabi qalqinaman
Yig'lamay yashayman-u ammo ko'p sog'inaman
Sog'insam Otajonim izlayin qayerlardan?
Sog'insam nurjahonim izlayin qayerlardan?`,

`يا من صلّيتَ بكل الأنبياء
يا من في قلبكَ رحمةٌ للناس
يا من ألّفتَ قلوبًا بالإسلام
يا حبيبي، يا شفيعي، يا رسول الله
بأمّي وأبي فدَيتُكَ، سيِّدي
صلاةٌ وسلامْ عليكَ، يا نبي
حبيبي، يا محمد
أتيتَ بالسلام والهُدى، محمد
حبيبي، يا، يا محمد
يا رحمةً للعالمينَ، يا محمد
يا من حلَّيتَ حياتَنا بالإيمان
يا من بجمالِك علَّمتَ الإحسان
يا من نوَّرتَ قلوبَنا بالقرآن
يا حبيبي، يا شفيعي، يا رسول الله
بأمّي وأبي فدَيتُكَ، سيِّدي
صلاةٌ وسلامْ عليكَ، يا نبي
حبيبي، يا محمد
أتيتَ بالسلام والهُدى، محمد
حبيبي، يا، يا محمد
يا رحمةً للعالمينَ، يا محمد
محمد، محمد
رحمةٌ للعالمين، رحمةٌ للعالمين
محمد، محمد
رحمةٌ للعالمين، رحمةٌ للعالمين
محمد، محمد
رحمةٌ للعالمين، رحمةٌ للعالمين
حبيبي، يا محمد
أتيتَ بالسلام والهُدى، محمد
حبيبي، يا، يا محمد
يا رحمةً للعالمينَ، يا محمد
حبيبي، يا محمد
أتيتَ بالسلام والهُدى، محمد
حبيبي، يا، يا محمد
يا رحمةً للعالمينَ، يا محمد`,

`На душе морозы, но твои глаза
Меня греют-греют, таю до утра
Морозы, но твои глаза
Меня греют-греют, таю до утра

На твоих глазах на мели был
На мели
Все теперь создал не для себя, а для двоих
Каждый день, что болью отзывается внутри
Ты со мной, ты со мной
От первой до последней капли сил
Смори в глаза мои
По любви
Все будет в радости
Ай да стимул
(Ай да стимул)
А я с тобой кто бы не спросил
От первой до последней капли сил

На душе морозы, но твои глаза
Меня греют- греют, таю до утра
Морозы, но твои глаза
Меня греют- греют, таю до утра
На душе морозы, но твои глаза
Меня греют- греют, таю до утра
Морозы, но твои глаза
Меня греют- греют, таю до утра

Те же звезды ей горят
И кто подарит ей сладкий сон?
Укрыв теплом
Как вернуть все то, что было медленно убито тобой?
И как тебя найти мне?
Снова все твои фото в огне
С каждым днем становишься нужней
Ну расскажи, как без меня тебе?
Мы оба сломлены
Я будто под землей, а не на ней
В каждой комнате я вижу след
Вспомнил все, что было дорого и все там о тебе!

На душе морозы, но твои глаза
Меня греют- греют, таю до утра
Морозы, но твои глаза
Меня греют- греют,
(На душе морозы, но твои глаза
Меня греют- греют, таю до утра
Морозы, но твои глаза
Меня греют- греют, таю до утра)`,

`Я вижу твою улыбку
Я помню свою ошибку
Но сердцу уже не важно
И я ошибаюсь дважды

Пусть сегодня ты со мною
Поиграешь в любовь
Девочкой своею ты меня назови
А потом обними, а потом обмани

А маленькие часики смеются тик-так
Ни о чём не жалей и люби просто так
Девочкой своею ты меня назови
А потом обними, а потом обмани

А маленькие часики смеются тик-так
Ни о чём не жалей и люби просто так
Тик-так (тик-так)
Тик-так (тик-так)

За окнами дождик плачет
Я выпью за неудачу
И станет совсем не важно
Что я ошибаюсь дважды

Пусть сегодня ты со мною
Поиграешь в любовь
Девочкой своею ты меня назови
А потом обними, а потом обмани

А маленькие часики смеются тик-так
Ни о чём не жалей и люби просто так
Девочкой своею ты меня назови
А потом обними, а потом обмани

А маленькие часики смеются тик-так
Ни о чём не жалей и люби просто так
Тик-так (тик-так)
Ни о чём не жалей (тик-так)
Тик-так (тик-так)

И люби просто так (тик-так, тик-так)
Девочкой своею ты меня назови
А потом обними, а потом обмани
А маленькие часики смеются тик-так

Ни о чём не жалей и люби просто так
Девочкой своею ты меня назови
А потом обними, а потом обмани
А маленькие часики смеются тик-так
Ни о чём не жалей и люби просто так`]

let bxPlay = document.querySelector('.playbtn')
let shareImage = document.querySelector('.section-1')
let smallImage = document.querySelector('.small_img')
let authorMusic = document.querySelector('.author') 
let albumYear = document.querySelector('.album')
let textArea = document.querySelector('.textarea')
let musicBar = document.querySelector('.music-bar')
let backward = document.querySelector('.bx-rotate-180')
let forward = document.querySelector('.fast')
let progress_bar = document.querySelector('.progress_bar')
let shareimages = ['./images/7005194642.jpg','./images/egor-1.jpg','./images/zubi.jpg','./images/tohir.png','./images/stromae.jpg','./images/santiz.jpg','./images/zohirshox.jpg','./images/maher.jpg','./images/gafur.jpg','./images/egor-2.jpg']
let author = ['Stereo','Крид','Zubi','Tohir Sodiqov','Stromae','Саша Хрипа',"Zohirshox",'Maher Zayn','Gafur','Егор Крид']    
let musicName = ['LOVE','ДЕВОЧКА С КАРТИНКИ','SUGAR','SEVAMAN','FORMIDABLE','ВЕРНУТЬ БЫ',"SOG'INSAM","LIL A'LAMIN",'МОРОЗЫ','ЧАСИКИ']
let albumyear = [2009,2020,2019,1990,2013,2020,2018,2009,2020,2018]

let raqam = 0

function get(raqam) {  
    index = raqam 
    musicBar.src = `${musics[raqam]}`
    musicBar.play()
    bxPlay.classList.remove('bx-pause')
    bxPlay.classList.add('bx-play')

    shareImage.style.backgroundImage = `url('${shareimages[raqam]}')`
    smallImage.src = `${shareimages[raqam]}`
    authorMusic.textContent = `${author[raqam]} - ${musicName[raqam]}`
    albumYear.textContent = `album - ${albumyear[raqam]}`
    textArea.value = `${lyrics[raqam]}`

}

musicBar.addEventListener('timeupdate', () => {
    const progress = (musicBar.currentTime / musicBar.duration) * 100
    progress_bar.value = progress
})

progress_bar.addEventListener('input', () => {
    const seekTime = (progress_bar.value / 100) * musicBar.duration;
    musicBar.currentTime = seekTime;
})



backward.addEventListener('click',()=>{
    musicBar.pause()
    raqam -= 1
    if (raqam < 0) {
        raqam = musics.length - 1; // Ro'yxat oxiriga o'tamiz
    }
    get(raqam)
})

forward.addEventListener('click',()=>{
    musicBar.pause()
    raqam += 1
    if (raqam > 10) {
        raqam = 0; // Ro'yxat oxiriga o'tamiz
    }
    get(raqam)
})


bxPlay.addEventListener('click', ()=> {
    if (musicBar.paused){
        musicBar.play()
        bxPlay.classList.remove('bx-pause')
        bxPlay.classList.add('bx-play')
    } else {
        musicBar.pause()
        bxPlay.classList.remove('bx-play')
        bxPlay.classList.add('bx-pause')
    }
})


