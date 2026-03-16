class Person {
	constructor(name, age, hairColor, job) {
		this.name = name
		this.age = age
		this.hairColor = hairColor
		this.job = job
	}
}

class Teacher extends Person {
	constructor(name, age, hairColor, languageLevel) {
		super(name, age, hairColor)
		this.languageLevel = languageLevel
	}

	teach() {
		console.log(`${this.name} is teaching!`)
	}
}
class Student extends Person {
	constructor(name, age, hairColor, job, languageLevel) {
		super(name, age, hairColor, job ?? 'aniqlanmagan')
		this.languageLevel = languageLevel
	}

	study() {
		console.log(`${this.name} is studying!`)
	}
}

const teacher = new Teacher('Behruz', 30, 'black', null, 'ielts 5')
const student = new Student('Sarvar', 20, 'red', null, 'ielts 5')
console.log(teacher)
console.log(teacher.teach())
console.log(student)
console.log(student.study())
