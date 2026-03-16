// stack    LIFO (last in, first out)   oxirgi kirgan birinchi chiqadi     .push()    .pop()    
// 5-topshiriq  2-vazifa
// const Arr = [7, 3, 9, 2, 5]

// Arr.push(100)

// const pushed = Arr.pop()

// console.log(pushed)
//------------------------------------------------------------------------------------------------------------------------------------------------>>
//queue FIFO (first in, first out) birinchi kirib birinchi chiqadi
// 5-topshiriq 3-vazifa 

// const Arr = [6, 2, 8, 1]

// Arr.push(3)    // enqueue massiv obyektida bu methodlar yoq

// Arr.shift()

// console.log(Arr)
//------------------------------------------------------------------------------------------------------------------------------------------------>>
// 5-topshiriq  5-vazifa
// B = [12, -4, 0, 9]

// B.push(5)  // [12,-4, 0, 9, 5]

// B.shift() //[-4, 0, 9, 5]

// console.log(B)

class Node {
    constructor(value) {
        this.value = value;
        this.next = null;
    }
}

// Linked List tuzish
class LinkedList {
    constructor() {
        this.head = null;
    }

    // Element qo'shish
    append(value) {
        let newNode = new Node(value);
        if (!this.head) {
            this.head = newNode;
        } else {
            let current = this.head;
            while (current.next) {
                current = current.next;
            }
            current.next = newNode;
        }
    }

    // Linked Listdagi elementlarni chiqarish
    printList() {
        let current = this.head;
        while (current) {
            console.log(current.value);
            current = current.next;
        }
    }

    pop() {
        if (!this.head) {
            console.log("Ro'yxat bo'sh!");
            return;
        }

        if (!this.head.next) {
            this.head = null;  // Faqat bitta element bor bo'lsa, uni o'chiramiz
            return;
        }

        let current = this.head;
        while (current.next && current.next.next) {
            current = current.next;
        }

        current.next = null;  // Oxirgi elementni o'chirish
    }

    // Shift: Birinchi elementni o'chirish
    shift() {
        if (!this.head) {
            console.log("Ro'yxat bo'sh!");
            return;
        }

        this.head = this.head.next;  // Birinchi elementni o'chirish va keyingisini bosh qilib olish
    }
}

let Linkedlist = new LinkedList()    // queue
Linkedlist.append(1)
Linkedlist.append(2)
Linkedlist.append(3)

Linkedlist.shift()

Linkedlist.printList()


// let Linkedlist = new LinkedList()    // stack
// Linkedlist.append(1)
// Linkedlist.append(2)
// Linkedlist.append(3)

// Linkedlist.pop()

// Linkedlist.printList()
