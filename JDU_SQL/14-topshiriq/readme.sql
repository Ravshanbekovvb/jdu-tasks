-- 1. Yangi bank ma'lumotlar bazasini yarating. Bu ma'lumotlar bazasida accounts jadvalini yarating, u quyidagi ustunlarga ega bo'lsin:✔️
create database bank
use bank;

create table accounts(
	id int primary key auto_increment,
    name varchar(255),
    balans int
)

-- 2. Jadvalni 20 ta foydalanuvchilar bilan to’ldiring.✔️

-- 3. Ushbu jadvalda biror bir foydalanuchi balansidan boshqa bir foydalanuvchi balansiga pul o’tkazish operatsiyasini 5 marta transaction orqali amalga oshiring .Rollback orqali operatsiyalarni oldingi xolatiga qaytarish so’rovini ham yozing.

START TRANSACTION;

UPDATE accounts SET balance = balance - 500 WHERE id = 1; 
UPDATE accounts SET balance = balance + 500 WHERE id = 2;  

COMMIT;
