//    1-topshiriq     <<kiritilgan 2 ta sonni kattasini songra kichigini songra kichigini songra kattasini chiqaradigan>>

// const  a = 5,  b = 10;

// if (a>b){
//     console.log(`${a} ${b} ${b} ${a}`)
// } else {
//     console.log(`${b} ${a} ${a} ${b}`)
// }

//   2-topshiriq         <<uch xonali sonni raqamlari takrorlanganmi yoki yoqmi>>


// const a = 779;
// let stringlist = a.toString().split('')
// let raqam1 = stringlist[0],
//     raqam2 = stringlist[1],
//     raqam3 = stringlist[2];

// if (raqam1 === raqam2 || raqam1 === raqam3 || raqam2 === raqam3){
//     console.log('takrorlangan')
// } else {
//     console.log('takrorlanmagan!')
// }




//  3-topshiriq           <<son 3 ga va 5 ga karrali yoki manfiy bo’lsa ushbu sonning kvadratini aks holda kubini hisoblash >>

// const a = 31;

// if (a % 3 == 0 && a % 5 == 0 || a  <0) {
//     console.log(a**2);
// } else {
//     console.log(a**3);
// }





//    4-topshiriq             <<3 ta sondan eng kattasini topuvchi funksiya yarating>>

// let a = 1,
//     b = 2,
//     c = 3;


// function topp(son1,son2,son3){
//     if (a > b || a > c) {
//         return(`kattasi ${a}`);
//     }else if (b > a || b > c) {
//         return(`kattasi ${b}`);
//     }else {
//         return(`kattasi ${c}`);
//     }
// } 

// console.log(topp(a,b,c));






// 5-topshiriq               <<1 dan 12 gacha bo’lgan kiritilgan songa mos oy nomini va ushbu oy qaysi faslga tegishli >>   switch case 

// function kiritilgan_oy(raqam) {

//     const oylar = {
//         1:{oy:'yanvar',fasl:'qish'},
//         2:{oy:'fevral',fasl:'qish'},
//         3:{oy:'mart',fasl:'bahor'},
//         4:{oy:'aprel',fasl:'bahor'},
//         5:{oy:'may',fasl:'bahor'},
//         6:{oy:'iyun',fasl:'yoz'},
//         7:{oy:'iyul',fasl:'yoz'},
//         8:{oy:'avgust',fasl:'yoz'},
//         9:{oy:'sentabr',fasl:'kuz'},
//         10:{oy:'oktabr',fasl:'kuz'},
//         11:{oy:'noyabr',fasl:'kuz'},
//         12:{oy:'dekabr',fasl:'qish'}
//     };

//     if (raqam >=1 && raqam <= 12) {
//         return (`oy: ${oylar[raqam].oy}, fasl: ${oylar[raqam].fasl}`);
//     } else {
//         return (`bunday sonli oy mavjud emas !`);
//     }
// }

// console.log(kiritilgan_oy(15));




