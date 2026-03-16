// 1-topshiriq         <<kapitan xazin 7 yol >>

// function aniqla(list) {
//     let juft = 0;
//     for (let i of list){
//         if (i % 2 === 0 ) {
//             juft = juft + 1 
//         } 
//     }
//     if (juft === 7 ){
//         return ('xazina topildi')
//     }else {
//         return ('topa olmadizlar')
//     }
  
// }

// let list1 = [2,4,2,4,6,6,10]
// console.log(aniqla(list1))



//------------------------------------------------------------------------------------------------------------------------------------->

// 2-topshiriq                        <<son top oyini >>

// function komp_boshla() {
//     let number = Math.floor(Math.random() * 100);
//     let myNumber = prompt('son oyladim. topishga harakat qilib koring (1-100):');
//     let urinish = 1;

//     while (number != Number(myNumber)) {
//         if (Number(myNumber)> number) {
//             urinish = urinish + 1
//             myNumber = prompt('katta  boshqattan kiriting:')            
//         } else {
//             urinish = urinish + 1
//             myNumber = prompt('kichik  boshqattan kiriting:')  
//         }
//     }
//     alert (`meni ${number} sonimni ${urinish} ta urinishda topdingiz !!`);
// };


// function behruz_oyla() {
//     let yuz = 100,  bir = 1, tanlov, urinish = 1;

//     let start = alert('son oylang. oylagan bolsangiz okni bosing!');
    
//     while ( tanlov != 'yes') {
//        let number = Math.floor(Math.random() * (yuz-bir)) + bir;
//        tanlov = prompt(`siz ${number} sonini oyladingiz ( big | small | yes)`)

//        if (tanlov !== 'yes') {
//         if (tanlov === 'big') {
//             urinish = urinish+1
//             yuz = number
//         } else if (tanlov === 'small') {
//             urinish = urinish +1
//             bir = number 
//         } else {
//             alert (`iltimos faqat shu ( big | small | yes) qiymatlarni kiriting!`)
//         }
        
//        }else {
//          return alert (`sizning ${number} soningizni ${urinish} ta urinishda topdim !!`)
//        }
//     }
// };

// let oyin = prompt('kim son oylasin ( kompyuter (k) | behruz (b) )');

// if (oyin === 'k' ) {
//     komp_boshla() ;
// } else if (oyin === 'b') {
//     behruz_oyla() ;
// };


//------------------------------------------------------------------------------------------------------------------------------------->


//  3-topshiriq       <<bir xillarini>>

// function remove_items(array) {
//     let new_list = []
   
    
//     for (let i = 0; i<array.length;i++){
//         let sanoq = 0



//         for (let index = 0; index < array.length; index++) {
//             if (array[i] === array[index]) {
//                 sanoq = sanoq + 1           
//             }            
//         }

//         if (sanoq === 1 ) {
//             new_list.push(array[i])
            
//         }
//     }
//     return new_list
// }


// let b = [7,7,7,7,5,6,8,4,2,2,2]
// let a = (remove_items(b))

// console.log(a)

//------------------------------------------------------------------------------------------------------------------------------------->


// 4-topshiriq


// let soz = {
//     replace: function(word) {
//             let new_list = []
        
//             let a = word.split('')
//             let b = a.pop()
//             let c = a.pop()
        
//             new_list = a.concat(b,c)
//             new_list = new_list.join('')
//             return new_list
//             }
// }


// let b = soz.replace('bekzod')
// console.log(b);


//------------------------------------------------------------------------------------------------------------------------------------->

// 5-topshiriq

// let soz = {

//     remove:function(arr) {
//         let list = arr.split('') 
//         if (arr[0] === 'a' && arr[1] === 'b' ) {
//             return list.join('')                
               
//         } else if (arr[0] ==='a'&& arr[1] !== 'b' ){
//             list.splice(1,1)
//             list = list.join('')
//             return list
//         } else if (arr[0] !=='a'&& arr[1] === 'b' ){
//             list.splice(0,1)
//             list = list.join('')
//             return list
//         } else {
//             list.splice(0,2)
//             list = list.join('')
//             return list
//         }
//     }
// }

// let a = soz.remove('about')
// console.log(a);






function stone() {
    
    let number = Math.floor(Math.random()*3)
    

    


    oyin = {
        info: function() {
            if (number === 0 ) {
                return 'DRAW'
            } else if (number === 1) {
                return 'LOSE'
            } else if (number === 2 ) {
                return 'WIN'
            }
        },

        path: function() {
            if (number === 0){
                return './stone_comp.png'
            } else if (number === 1) {
                return './qaychi_comp.png'
            } else if (number === 2) {
                return './paper_comp.png'
            }

        }
    }
}

stone()
