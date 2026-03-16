// 1-topshiriq

// const arr = [44, 550, 22, 63, 17, 89, 97, 89]

// arr.splice(5, 0, 100)
// arr.push(33)

// console.log(arr)

//---------------------------------------------------------------------------------------->>

//   3-topshiriq linked list

// Bog‘langan ro‘yxat uchun tugun (Node) yaratish
class Node {
	constructor(value) {
		this.value = value // Tugun qiymati
		this.next = null // Keyingi tugun manzili (boshlanishiga null)
	}
}

// Bog‘langan ro‘yxat (Linked List) sinfi
class LinkedList {
	constructor() {
		this.head = null // Birinchi tugun (boshi)
		this.size = 0 // Tugunlar soni
	}

	// 1. Oxiriga tugun qo‘shish (append)
	append(value) {
		const newNode = new Node(value)

		if (!this.head) {
			// Bog‘langan ro‘yxat bo‘sh bo‘lsa
			this.head = newNode
		} else {
			let current = this.head
			while (current.next) {
				// Oxirgi tugunni topish
				current = current.next
			}
			current.next = newNode // Oxirga yangi tugunni bog‘lash
		}

		this.size++
	}

	// 2. Boshlanishiga tugun qo‘shish (prepend)
	prepend(value) {
		const newNode = new Node(value)
		newNode.next = this.head // Yangi tugun keyingi tugunni ko‘rsatadi
		this.head = newNode // Boshi yangi tugunga ko‘rsatadi
		this.size++
	}

	// 3. Ma'lum qiymatli tugunni o‘chirish
	delete(value) {
		if (!this.head) return // Agar ro‘yxat bo‘sh bo‘lsa, hech narsa qilmaslik

		// Birinchi tugunni o‘chirish
		if (this.head.value === value) {
			this.head = this.head.next
			this.size--
			return
		}

		let current = this.head
		while (current.next && current.next.value !== value) {
			current = current.next // O‘chiriladigan tugunni topish
		}

		if (current.next) {
			current.next = current.next.next // Tugunni o‘chirib, keyingisini ulash
			this.size--
		}
	}

	// 4. Ro‘yxatni ko‘rsatish (chiqarish)
	display() {
		if (!this.head) {
			return 'Bog‘langan ro‘yxat bo‘sh!'
		}

		let current = this.head
		let result = ''

		while (current) {
			result += `${current.value}`
			current = current.next
		}

		return result + 'null' // Ro‘yxat oxirini ko‘rsatish uchun 'null'
	}
	reverseDisplay() {
		if (!this.head) {
			return 'Bog‘langan ro‘yxat bo‘sh!'
		}

		let current = this.head // Bog‘langan ro‘yxatning boshlanish nuqtasi
		let newArr = [] // Yordamchi massiv

		// Bog‘langan ro‘yxatning barcha qiymatlarini massivga yig‘ish
		while (current) {
			newArr.unshift(current.value) // Har bir tugunni massiv boshiga qo‘shish
			current = current.next
		}

		// Teskari massivni string shaklida qaytarish
		return newArr.join(' -> ') + ' -> null'
	}
}

// Bog‘langan ro‘yxatdan foydalanish va konsolga chiqarish
const list = new LinkedList()

list.append(10) // Oxiriga 10 qo‘shish
list.append(20) // Oxiriga 20 qo‘shish
list.prepend(5) // Boshlanishiga 5 qo‘shish

console.log(list.display()) // Konsolda: 5 -> 10 -> 20 -> null

list.delete(10) // 10 tugunini o‘chirish
console.log(list.display()) // Konsolda: 5 -> 20 -> null

list.delete(5) // 5 tugunini o‘chirish
console.log(list.display()) // Konsolda: 20 -> null
