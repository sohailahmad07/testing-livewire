// does not work uncomment the blade part to see the error
Alpine.data('counter', () => ({
    count: 0,
    increment() {
        this.count++
    }
}))

this.js.doSomething = function (e) {
    console.log(this.name);
    console.log(this.$wire.name)
    console.log($wire.name)
}

// works but give a inital error in console uncomment to see the error
/*
$wire.js.doSomething = function (e) {
    console.log(this.name);
    console.log(this.$wire.name)
    console.log($wire.name)
}
*/
