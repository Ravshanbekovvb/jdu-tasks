# 1. Ikkita jadval bor (ums database) Students va Enrollments. Students jadvalida talabalarning ma'lumotlari, Enrollments jadvalida esa talabalarning kurslarga yozilganligi haqida ma'lumotlar bor. Quyidagi strukturalar asosida INNER JOIN yordamida barcha talabalarning ism va kurs nomlarini ko'rsating. ✔️

SELECT student.name, student.last_name, enrollments.course  
FROM student
INNER JOIN enrollments  
ON enrollments.id = student.course_id;

# 2. Ikkita jadval bor: (ums database) Authors va Books. Authors jadvalida mualliflar haqida ma'lumotlar, Books jadvalida esa kitoblar haqida ma'lumotlar bor. LEFT JOIN yordamida barcha mualliflarning ismlari va ular yozgan kitoblarning nomlarini (agar mavjud bo'lsa) ko'rsating. ✔️

SELECT student.name, student.last_name, enrollments.course  
FROM student
RIGHT JOIN enrollments  
ON enrollments.id = student.course_id;

# 3. Ikkita jadval bor: Departments va Employees. Departments jadvalida bo'limlar haqida ma'lumotlar, Employees jadvalida esa xodimlar haqida ma'lumotlar bor. RIGHT JOIN yordamida barcha xodimlarning ismlari va ular ishlaydigan bo'lim nomlarini (agar mavjud bo'lsa) ko'rsating

SELECT student.name, student.last_name, enrollments.course  
FROM student
LEFT JOIN enrollments  
ON enrollments.id = student.course_id;
