require('./bootstrap');

Vue.component("flash", () =>
    import ("./components/Flash/Success"));

Vue.component("reply", () =>
    import ("./components/Reply"));

const app = new Vue({
    el: '#app'
});