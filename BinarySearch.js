let arr = [4, 6, 12, 14, 24, 38, 45, 52, 54, 65, 76, 79, 82, 85, 96, 98, 143, 512];

let iterativeFunction = function (arr, x) {
    let start = 0;
    let end = arr.length - 1;

    while (start <= end) {
        let mid = Math.floor((start + end) / 2);

        if (arr[mid] === x) {
            return true;
        }

        if (arr[mid] < x) {
            start = mid + 1;
        } else {
            end = mid - 1;
        }
    }

    return false;
};

let x = 38;
console.log(iterativeFunction(arr, x) ? "Element found!" : "Element not found!");

x = 8;
console.log(iterativeFunction(arr, x) ? "Element found!" : "Element not found!");
