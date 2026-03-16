-- 1. universitet ma’lumotlar bazasini va uning ichida talabalar jadvalini yarating (id, ismi, familyasi, viloyati, yonalishi) ustunlari bo’lsin. Ushbu jadvalni 20 ta talaba bilan to’ldiring.✔️
create database universitet;
use universitet;

create table talabar(
    id int primary key auto_increment,
    name varchar(255),
    last_name varchar(255),
    region varchar(255),
    fakultet varchar(255)
)

-- 2. talabalar jadvalidan qaysi yonalishda nechta talaba o’qishini guruhlab chiqaruvchi so’rov yozing.✔️

select fakultet, count(fakultet) as talabaSoni FROM talabar GROUP BY fakultet

-- 3. talabalar jadvalidan har bir viloyatda nechta talaba o’qishini kamayish tartibida guruhlab chiqaruvchi so’rov yozing.✔️

select region, count(region) as talabaSoni from talabar group by region order by talabaSoni desc
