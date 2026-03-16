const arr = [11, 500, 21, 45, 78, 953, 215, 47, 51, 200, 1, 2, 94, 546, 12, 42]

arr.sort((a, b) => a - b)

arr.sort((a, b) => a - b)
console.log('Sorted array:', arr)

const binarySearch = (arr, target) => {
	let start = 0
	let end = arr.length - 1

	while (start <= end) {
		let mid = Math.floor((start + end) / 2)

		if (arr[mid] === target) {
			return `Element ${target} found at index ${mid}`
		} else if (arr[mid] < target) {
			start = mid + 1
		} else {
			end = mid - 1
		}
	}

	return `Element ${target} not found in the array`
}
