# 1-toshiriq

1. Herd dasturini o’rnatish
2. Laravel da example nomli 1-loyihangizni yarating
   va ishga tushiring.

# 2-topshiriq

1. Yangi /contact route yarating.
2. contact.blade.php view yarating va /contact route
   ushbu view ni chiqarib bersin.

# 3-topshiriq

1.  5 ta route yarating va bu route lar mos ravishda 5 ta
    xar xil view larni chiqarsin.
2.  Har bitta route ga murojat qiluvchi linklarni
    yarating.
3.  Laravel components yordamida layout faylini
    yarating va har bitta sahifada layout faylini
    chaqiring.

# 4-topshiriq

1.  3-topshiriqda yaratilgan viewlarni tailwindcss
    component yuklab olib stillarini o’zgartiring.
2.  Xar bir sahifaga heading va content qismlarini
    layout.blade.php da o’zgaruvchi qilib chaqiring.

# 5-topshiriq

1.  4-topshiriqda bajarilgan topshiriqdagi Navigation
    Link larni stillarini 5-video darsda ko’rsatilgandek
    dinamik holatga keltiring. Ya’ni ixtiyoriy sahifaga
    tashrif buyurganda ushbu link boshqa linklardan
    ajralib tursin.

# 6-topshiriq

1. Yangi users nomli view yarating va bu view ga
   users nomli array ni chiqaring.Har bitta user ustiga
   bosganda user view fayliga o’tsin.
2. User nomli view yarating. Bu view da userlar haqida
   batafsil ma’lumot chiqsin.

# 7-topshiriq

1. Student nomli model yarating.
2. Student modelga tegishli bo’lgan all() nomli
   funksiya yarating bu funksiya 5 ta talabalardan
   iborat bo’lgan massiv(array) ni qaytarsin. Arrayda
   talabaning id , name , lastname keylari bo’lsin.
3. Student modeliga tegishli bo’lgan find() nomli
   funksiya yarating bu funksiya talabani ID bo’yicha
   topish vazifasini bajarsin.

# 8-topshiriq

1. students nomli migration yarating(name ,
   lastname) ustunlari bo’lsin.
2. cars nomli migration yarating(model , year , price)
   ustunlari bo’lsin.
3. laptops nomli migration yarating (brand , price,
   color) ustunlari bo’lsin.

# 9-topshiriq

1. 8-topshiriqdagi students nomli migration uchun
   Student nomli Eloquent Model yarating.
2. 8- topshiriqdagi cars nomli migration uchun Car
   nomli Eloquent Model yarating.
3. 8- topshiriqdagi laptops nomli migration uchun
   Laptop nomli Eloquent Model yarating.

Eslatma: Modellarni artisan command lar orqali
amalga oshiring.

# 10-topshiriq

1. StudentFactory nomli factory yarating.
2. terminal orqali tinker ga kirib students jadvalini 100
   ta talabalar bilan to’ldiring.
3. CarFactory nomli factory yarating.
4. terminal orqali tinker ga kirib cars jadvalini 1000 ta
   ma’shina ma’lumotlari bilan to’ldiring.

# 11-topshiriq

1. Post nomli model va posts(title,description) nomli
   migration yarating.
2. Comment nomli model va comments(comment)
   nomli migration yarating.
3. Post va Comment nomli modellarni bir biriga(one
   to-many) relationship qilib bog’lang.
4. PostFactory va CommentFactory yarating va 10 ta
   ma’lumotlar bilan to’ldiring.
5. terminalda tinker orqali birinchi post ga tegishli
   bo’lgan comment larni chiqarib ko’rsating.

# 12-topshiriq

1. Subject va Teacher nomli modellar yarating va
   ularga mos ravishda jadvallar ham shakllantiring.
2. subject_teacher nomli pivot table yarating.Bu jadval
   subjects va teachers jadvallarini many-to-many
   shaklda bog’lash vazifasini bajarsin.
3. Subject va Teacher modellarini belongsToMany()
   relationship qilib bog’lang.
4. Har bitta jadvalga ma’lumot qo’shing va Subject
   ya’ni fanlarni Teacher ya’ni o’qituvchilarga
   bog’lang,ma’lumotlarni tinker orqali chiqarib
   ko’rsating.

# 13-topshiriq

1. Laravel debugbar packageini proektingizga
   o’rnating.
2. Eager loading va Lazy loading farqini debugbarda
   ko’rsatib bering

# 14-topshiriq

1. students jadvalini 100 ta fake ma’lumotlar bilan
   to’ldiring.
2. students.blade.php da students jadvaldagi
   ma’lumotlarni pagination orqali chiqarib ko’rsating

# 15-topshiriq

1. StudentSeeder nomli seeder yarating. Bu seeder ni
   vazifasi StudentFactory orqali students nomli
   jadvalga 50 ta talabalarni qo’shsin.
2. CarSeeder nomli seeder yarating. Bu seeder ni
   vazifasi CarFactory orqali students nomli jadvalga
   50 ta talabalarni qo’shsin

# 16-topshiriq

1. CSRF haqida tushunganlaringizni gapirib bering.
2. HTML da formaning action va method atributlari
   vazifalarini tushintirib bering.
3. students jadvali uchun create operatsiyasini
   amalga oshiring. Ya’ni forma orqali ma’lumotlar
   bazasidagi jadvalga ma’lumot qo’shish

# 17-topshiriq

1. 16-topshiriqda yaratilgan forma dan kelgan
   ma’lumotlarni validation orqali tekshiring. Bunda
   students jadvaldagi name ustuni kiritish shart
   bo’lsin va kamida 3 ta belgidan iborat bo’lsin.
2. lastname ustuni kiritilishi shart bo’lsin va kamida 5
   ta belgidan iborat bo’lsa bazaga ma’lumot
   kiritishga ruhsat bersin.
3. Validation dan qaytgan xatoliklar create.blade.php
   faylida chiqarilsin

# 18-topshiriq

1. students jadvali uchun update operatsiyasini
   amalga oshiring. Ya’ni forma orqali ixtiyoriy talaba
   ma’lumotlarini o’zgartirb bo’lsin.
2. students jadvali uchun delete operatsiyasini
   amalga oshiring. Ya’ni delete button orqali
   ma’lumotni o’chirib bo’lsin

# 19-topshiriq

1. StudentController nomli controller yarating.
2. CRUD operatsiyasi uchun kerakli bo’lgan barcha
   funksiyalarni yarating(index , create , show, edit,
   update, destroy).
3. CRUD operatsiyasini Route (web.php) dan
   StudentController ga o’tkazing

# 20-topshiriq

1. app nomli laravel proekt yarating.
2. Ushbu proektda laravel breeze auth ni ishlatib ko’rsating.

# 21-topshiriq

1. 21-video darsda bajarilgan ishlarni o’z
   loyihangizda parallel bajarib ko’rsatib bering

# 22-topshiriq

1. 22-video darsda bajarilgan ishlarni o’z
   loyihangizda parallel bajarib ko’rsatib bering.
   (Login va Resgistratsiya to’liq ishlashi kerak).

# 23-topshiriq

1.  Student model bilan User modelni bog’lash
2.  edit-student nomli Gate yarating (uning
    vazifasi har bitta foydalanuvchi o’zi yaratgan
    studentni o’zgartirish huquqiga ega bo’lishi
    kerak)
3.  StudentPolicy nomli Policy yarating (edit
    student nomli Gateni vazifasini bajarsin)
    ESLATMA: (User modeli bilan ixtiyoriy Modelni
    bog’lashingiz mumkun)

# 24-topshiriq

1.  Student model uchun StudentPosted nomli
    mail yarating, Mailtrap dan ro’yhatdan o’ting
    va .env file ni kerakli ma’lumotlar bilan
    to’ldiring
2.  Yangi Student qo’shilganda, studentga
    bog’langan userga e-mailga xabar yuboring
3.  Edit amali bajarilganda studentga bog’langan
    userga xabar yuboring
4.  Delete amali bajarilganda bog’langan userga xabar yuboring studentga
    ESLATMA: (Xohlasangiz boshqa jadvaldan
    foydalanishingiz mumkun)

# 25-topshiriq

1.  24-topshiriqdagi e-mailga xabar
    yuborishni queue orqali amalga oshiring
2.  Yangi Student qo’shilganda yangi student
    qo’shilganligi haqidagi ma’lumotni
    StudentJob orqali log filega yozing.

# 26-topshiriq

1.  tailwindcss css frameworkini laravel projectingizga o’rnating.

# 27-topshiriq

1.  Tailwindcss da tayyorlangan ixtiyoriy
    shablonni Laravelga o’rnating va
    takrorlanadigan qismlarini
    componentalarga ajrating

# 28-topshiriq

1.  Loyihangizdagi dinamik qismlarni

Model
Migration
Factory
Seeder
Controller
Test

fayllarini yarating va foydalanuvchi uchun
malumotlarni bazadan chiqarib bering va
tizimni dinamik ravishda boshqaring.

# 29-topshiriq

1.  Loyihangizda foydalanuvchi ro'yxatdan
    o'tish sahifasini yarating va dinamik
    ishlashini ta'minlang!
2.  Ro’yhatdan o’tish sahifasida
    foydalanuvchi logosini ham yuklay olsin
3.  Loyihangizda foydalanuvchi tizimga kirish
    sahifasini yarating va dinamik ishlashini
    ta'minlang!
4.  Loyihangizda tizimdan chiqish
    funksiyasini yarating

# 30-topshiriq

1.  Loyihangizda ixtiyoriy jadval uchun
    qidiruv qismini ishga tushuring
2.  Laravel loyihangizda ixtiyoriy jadvalga
    tegishli ma'lumotlarni boshqarish uchun
    CRUD (Create, Read, Update, Delete)
    funksiyalarini yarating.
