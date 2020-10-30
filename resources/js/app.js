require('./bootstrap');

Vue.component("flash", () =>
    import ("./components/Flash/Success"));

Vue.component("thread-view", () =>
    import ("./pages/Thread"));

Vue.component("paginator", () =>
    import ("./components/Paginator"));

const app = new Vue({
    el: '#app'
});