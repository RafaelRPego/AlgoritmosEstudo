function quicksort(array) {
    if (array.length <= 1){
        return array;
    }

    let pivot = array[0];

    let left = [];

    let right = [];

    for (let i = 1; i < array.length; i++) {
        array[i] < pivot ? left.push(array[i]) : right.push(array[i]); 
    }

    return quicksort(left).concat(pivot, quicksort(right));

}

let arr = [
    82, 76, 6, 52, 45, 38, 24, 14, 54, 85, 143, 98, 65, 512, 96, 12, 4, 79,
  ];
  

console.log(quicksort(arr));
