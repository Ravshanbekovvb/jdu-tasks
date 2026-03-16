// // 6-topshiriq 2-vazifa
// const arr = [10,9,5,11,20,2,69]

// const sort = (arr) => {
//     if(arr <= 1) {
//         return arr
//     }
//     let pivot = arr[Math.floor(arr.length / 2)]

//     let left = []
//     let teng = []
//     let rigth = []

//     for (const val of arr) {
//         if (val>pivot) {
//             rigth.push(val)
//         } else if (val<pivot) {
//             left.push(val)
//         } else {
//             teng.push(val)
//         }
//     }

//     let finalArr = []

//     finalArr = finalArr.concat(sort(left), teng, sort(rigth));

//     return finalArr
// }

// console.log(sort(arr));

// 6-topshiriq 3-vazifa    fibonachchi with rekursiv

// const fibo = (son) => {
//     let list = [1,1]
//     while (list.length !== son ) {

//         let lastOne = list[list.length - 1]
//         let lastTwo = list[list.length - 2]

//         list.push(lastOne + lastTwo)

//     }
//     return list
// }

// console.log(fibo(40));

//----------------------------------------------------------------------------
const fibo = (son, list = [1, 1]) => {
	if (list.length === son || son <= 0) {
		return list
	}

	let lastOne = list[list.length - 1]
	let lastTwo = list[list.length - 2]

	list.push(lastOne + lastTwo)

	return fibo(son, list)
}

console.log(fibo(5))
//--------------------------------------------------------------------------------------------------------------------------------------->>>
// 6-topshiriq 4 - vazifa

// const arr = [10, 3, 6, 2, 8, 4, 7]

// const quickSort = (arr) => {

//     if (arr.length <= 1 ) {
//         return arr
//     }

//     let pivot = arr[Math.floor(arr.length / 2)]

//     let left = []
//     let teng = []
//     let rigth = []

//     for (const i of arr) {
//         if(pivot>i) {
//             left.push(i)
//         } else if (pivot<i) {
//             rigth.push(i)
//         } else {
//             teng.push(i)
//         }
//     }

//     let newList = []
//     newList = newList.concat(quickSort(left),teng,quickSort(rigth))

//     return newList
// }

// console.log(quickSort(arr));
//--------------------------------------------------------------------------------------------------------------------------------------->>>
// selection sort

// function selectionSort(arr) {
//     let n = arr.length;

//     for (let i = 0; i < n - 1; i++) {

//         let minIndex = i;
//         for (let j = i + 1; j < n; j++) {
//             if (arr[j] < arr[minIndex]) {
//                 minIndex = j;
//             }
//         }

//         if (minIndex !== i) {
//             let temp = arr[i];
//             arr[i] = arr[minIndex];
//             arr[minIndex] = temp;
//         }
//     }

//     return arr;
// }
// let array = [64, 25, 12, 22, 11];
// console.log(selectionSort(array);
