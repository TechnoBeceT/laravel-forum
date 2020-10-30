require('./bootstrap');

Vue.component("flash", () =>
    import ("./components/Flash/Success"));

Vue.component("thread-view", () =>
    import ("./pages/Thread"));

const app = new Vue({
    el: '#app'
});