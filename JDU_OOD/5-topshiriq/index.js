class Company {
	constructor(name, address) {
		this.name = name
		this.address = address
		this.departments = []
	}

	addDepartment(department) {
		this.departments.push(department)
		department.company = this
	}
}

class Department {
	constructor(name, code) {
		this.name = name
		this.code = code
		this.employees = []
		this.company = null
	}

	addEmployee(employee) {
		this.employees.push(employee)
		employee.department = this
	}
}

class Employee {
	constructor(name, position, salary) {
		this.name = name
		this.position = position
		this.salary = salary
		this.department = null
	}
}

const google = new Company('Google', '1600 Amphitheatre Parkway, CA')

const itDept = new Department('IT', 'D01')
const hrDept = new Department('HR', 'D02')

const emp1 = new Employee('Ali', 'Frontend Developer', 120000)
const emp2 = new Employee('Nodira', 'Backend Developer', 125000)
const emp3 = new Employee('Jasur', 'HR Manager', 95000)

itDept.addEmployee(emp1)
itDept.addEmployee(emp2)
hrDept.addEmployee(emp3)

google.addDepartment(itDept)
google.addDepartment(hrDept)

console.log(google)
console.log('IT Department employees:', itDept.employees)
console.log('HR Department employees:', hrDept.employees)
console.log("Ali's department:", emp1.department.name)
console.log("Ali's company:", emp1.department.company.name)
