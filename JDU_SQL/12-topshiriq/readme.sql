-- 1. barcelona nomli ma’lumotlar bazasini yarating. Bu ma’lumotlar bazasi ichida futbolchilar nomli jadval yarating futbolchi_ismi, ylik_maoshi , yillik_maoshi ustunlari bo’lsin.✔️

create database barcelone;
use barcelona;

-- 2. after_insert_player nomli trigger yarating . Bu triggerning vazifasi futbolchilar jadvaliga yangi ma’lumot qo’shilganda oylikmaoshiga qarab yillik maoshi xisoblansin.✔️

database: barcelone
table: futbolchilar

CREATE TRIGGER before_insert_player
BEFORE INSERT ON futbolchilar
FOR EACH ROW
SET NEW.yillik_maosh = NEW.oylik_maosh \* 12;

-- 3. after_update_player nomli trigger yarating. Bu triggerning vazifasi futbolchilar jadvalidagi biror futbolchining oylik_maoshi ’zgarganda yillik maoshi ham o’zgarsin.✔️

database: barcelone
table: futbolchilar

CREATE TRIGGER before_update_player
BEFORE UPDATE ON futbolchilar
FOR EACH ROW
SET NEW.yillik_maosh = NEW.oylik_maosh \* 12;
