require('./bootstrap');

Vue.component("flash.success", () =>
    import ("./components/Flash/Success"));

const app = new Vue({
    el: '#app'
});