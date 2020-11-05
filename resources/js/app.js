require('./bootstrap');

Vue.component("flash", () =>
    import ("./components/Flash"));

Vue.component("thread-view", () =>
    import ("./pages/Thread"));

Vue.component("paginator", () =>
    import ("./components/Paginator"));

Vue.component("user-notifications", () =>
    import ("./components/UserNotifications.vue"));

Vue.component("wysiwyg", () =>
    import ("./components/Wysiwyg.vue"));

const app = new Vue({
    el: '#app'
});
