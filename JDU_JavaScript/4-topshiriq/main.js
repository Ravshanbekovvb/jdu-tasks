// 1-topshiriq                      <<kabisa yili>>

// function kabisa(yil) {
//     if (yil % 4 === 0 && yil % 100 !==0 ) {
//         console.log('kabisa yili 366 kun bor')
//     }

//     else if (yil % 400 === 0 ) {
//         console.log('kabisa yili 366 kun bor')

//     } else {
//         console.log('kabisa emas 365')
        
//     };
// };

// kabisa(2000);


// 2-topshiriq    << tub yoki tu emasligini aniqlovchi >>

// function range(son) {
//     let list = [], n = 0;
//     for (let i = 0;i<son;i++) {
//         n = n + 1 
//         list.push(n)
//     };
//     return list
// };

// let a = 7, b = 0, c = range(a);

// if (a < 0) {
//     console.log('tub sonlar 1 dan katta boladi');
// } else {
//     for (let i of c){
//         if (a % i === 0) {
//             b = b + 1; 
//         }
//     }
// }

// if (b == 2) {
//     console.log(`${a} tub son`);   
// } else {
//     console.log(`${a} tub son emas`);
// }



// 3-topshiriq      << generateSumm(start,stop,step) >>

// function generateSumm(start,stop,step) {
//     let yigindi = 0;
//     for (start ; start < stop ; start =  start + step) {
//       yigindi = yigindi + start
//     };
//     return yigindi
//   };
  

// console.log(generateSumm(1,10,4));


// 4--topshiriq          <<FIBONACHCHI>>


// function  fibonachchi(hadi) {
//     let fibo = [1,1];


//     while (fibo.length < hadi){
//         let last1 = fibo[fibo.length - 1];
//         let last2 = fibo[fibo.length - 2];
//         let yigindi = last1 + last2;
//         fibo.push(yigindi);
//     }
//     return fibo
// };

// console.log(fibonachchi(7));




//   5-topshiriq          <<N va K butun sonlari berilgan.  1 ^ k + 2 ^ k +...+N^ K>>  summa
 


function range(son) {
    let list = [], n = 0;
    for (let i = 0;i<son;i++) {
        n = n + 1 
        list.push(n)
    };
    return list
};

function nk(n,k) {
    let yigindilar = []
    for ( let i = 1; i <= n ; i++ ) {
        let yigindi = i ** k
        yigindilar.push(yigindi)
    }
    return yigindilar
}

console.log(nk(5,2));
