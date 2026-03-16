// 8 - topshiriq 3 - vazifa
const arrr = []
const id = 121452636516432133
const idArr = id.toString().split('')

for (let i = 0; i < idArr.length; i++) {
	arrr.push(idArr[i])
}

function bubbleSort(arr) {
	let n = arr.length

	for (let i = 0; i < n; i++) {
		for (let j = 0; j < n - 1 - i; j++) {
			if (arr[j] > arr[j + 1]) {
				let temp = arr[j]
				arr[j] = arr[j + 1]
				arr[j + 1] = temp
			}
		}
	}
	return arr
}

console.log('Tartiblangan massiv:', bubbleSort(arrr))
//-------------------------------------------------------------------------------------------------------------------------->>

// 8-topshiriq 4 - vazifa

const Arr = []
const ID = 2310532
const idArray = ID.toString().split('')

for (let i = 0; i < idArray.length; i++) {
	Arr.push(idArray[i])
}

function bubbleSort(arr) {
	let n = arr.length

	for (let i = 0; i < n; i++) {
		for (let j = 0; j < n - 1 - i; j++) {
			if (arr[j] > arr[j + 1]) {
				let temp = arr[j]
				arr[j] = arr[j + 1]
				arr[j + 1] = temp
				swapped = true
			}
		}
	}
	return arr
}

console.log('Tartiblangan massiv:', bubbleSort(Arr))
