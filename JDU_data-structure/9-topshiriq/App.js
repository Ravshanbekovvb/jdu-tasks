// Binary Tree tugunini yaratish
class TreeNode {
	constructor(value, question = null) {
		this.value = value
		this.question = question
		this.left = null
		this.right = null
	}
}

// Binary Tree yaratish
class BinaryTree {
	constructor() {
		this.root = null
	}

	// Savollar asosida binary tree yaratish
	insert(value, question) {
		const newNode = new TreeNode(value, question)
		if (this.root === null) {
			this.root = newNode
			return
		}

		let current = this.root
		while (true) {
			if (!current.left) {
				current.left = newNode
				return
			} else if (!current.right) {
				current.right = newNode
				return
			} else {
				current = Math.random() < 0.5 ? current.left : current.right
			}
		}
	}
}

// Binary Tree-ni o'yin uchun tayyorlash
const tree = new BinaryTree()
tree.insert('animal', 'Bu jonivor uchadimi?')
tree.insert('bird', 'Bu qushmi?')
tree.insert('dog', 'Bu itmi?')
tree.insert('fish', 'Bu suvda yashaydimi?')

tree.insert('cat', 'Bu mushukmi?')

tree.insert('dolphin', 'Bu delfinmi?')
tree.insert('eagle', 'Bu burgutmi?')

tree.insert('penguin', 'Bu pingvinmi?')

// O'yin jarayoni
function guessAnimal(node) {
	if (!node) {
		console.log('Afsuski, bu jonivorni topa olmadik!')
		return
	}

	if (!node.left && !node.right) {
		const isCorrect = prompt(`Bu jonivor ${node.value}mi? (ha/yo'q)`)
		if (isCorrect.toLowerCase() === 'ha') {
			console.log('Tabriklaymiz! Sizning jonivoringizni topdik.')
		} else {
			console.log("Bu safar topa olmadik. Yana urinib ko'ring!")
		}
		return
	}

	const answer = prompt(node.question + " (ha/yo'q)")
	if (answer.toLowerCase() === 'ha') {
		guessAnimal(node.left)
	} else {
		guessAnimal(node.right)
	}
}

// O'yinni boshlash
console.log("Jonivorni topish o'yiniga xush kelibsiz!")
guessAnimal(tree.root)
