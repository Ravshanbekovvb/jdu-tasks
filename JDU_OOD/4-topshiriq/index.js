// class Car {
// 	move() {
// 		console.log('car started moving!')
// 	}
// }

// class ElectricCar extends Car {
// 	move() {
// 		console.log('electric car started moving!')
// 	}
// }

// class HybridCar extends Car {
// 	move() {
// 		console.log('Hybrid car started moving!')
// 	}
// }

// class HydrogenCar extends Car {
// 	move() {
// 		console.log('Hydrogen car started moving!')
// 	}
// }
// class DieselCar extends Car {
// 	move() {
// 		console.log('Diesel car started moving!')
// 	}
// }

// const car = new Car()
// car.move()

// const electricCar = new ElectricCar()
// electricCar.move()

// const hybridCar = new HybridCar()
// hybridCar.move()

// const hydrogenCar = new HydrogenCar()
// hydrogenCar.move()

// const dieselCar = new DieselCar()
// dieselCar.move()

class Artel {
	constructor(company_name, year) {
		this.company_name = company_name
		this.year = year
	}
	getCompanyName() {
		console.log(this.company_name)
	}

	getYear() {
		console.log(this.year)
	}
}

class MedaiPark extends Artel {
	getCompanyName() {
		console.log(this.company_name)
	}

	getYear() {
		console.log(this.year)
	}
}
class Bosch extends Artel {
	getCompanyName() {
		console.log(this.company_name)
	}

	getYear() {
		console.log(this.year)
	}
}
class Apple extends Artel {
	getCompanyName() {
		console.log(this.company_name)
	}

	getYear() {
		console.log(this.year)
	}
}

const artel = new Artel('ARTEL', 2020)
artel.getCompanyName()
artel.getYear()
const mediaPark = new MedaiPark('MEDIA PARK', 2000)
mediaPark.getCompanyName()
mediaPark.getYear()
const bosch = new Bosch('BOSCH', 1990)
bosch.getCompanyName()
bosch.getYear()
const apple = new Apple('APPLE', 1880)
apple.getCompanyName()
apple.getYear()
