// 1-savol <<qoy va tovuqlar oyog'i>>

//    const a = 10, b = 12;
    
//    function hisobla(qoy,tovuq) {
//        return (qoy*4)+(tovuq*2);
//    }
// console.log(hisobla(a,b))

// 2-savol <<devorni qancha gisht ketishi>>

// let boyi = window.prompt('devorni balandligini kiriting:',''),
//       eni = window.prompt("devorni enini kiriting:"),
//       hisob = 0;


// let hisobla = (boy,en) => {
//     hisob = ((boy*20)*(en*12))  
//     return hisob 
// }



// console.log(hisobla(boyi,eni))
      
// 3-savol  sonni <<teskarisini chiqaradi>>    qayta 

// let son = 123456789;

// function hisobla(raqamlar) {
//     const numberlist = String(raqamlar);
//     const reverseNumber = numberlist.split('').reverse().join('');
//     return reverseNumber;
// }

// console.log(hisobla(son));


// 4-savol <<birlik va onlik xonalar almashishi>>  qqqq

// const son = 878 ; 

// function teskari_qil(sonni) {
//     let raqamlar = sonni.toString().split('');

//     let onlar = raqamlar[1];
//     let birlar = raqamlar[2];

//     raqamlar[2] = onlar ;
//     raqamlar[1] = birlar ;  
//     return raqamlar.join('')
// }

// console.log(teskari_qil(son));

// 5-savol  <<raqamlar yig'indisi>>

// const son = 123;

// function hisobla(sonni) {
//     let yigindi = 0;
//     let  liststr = sonni.toString().split('');
//     for (let i  of liststr) {
//         yigindi = yigindi + Number(i);
//     }
//     return yigindi;
// }

// console.log(hisobla(son));




