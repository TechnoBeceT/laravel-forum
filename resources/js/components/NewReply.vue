<template>
    <div class="max-w-7xl mx-auto sm:px-6 pt-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div v-if="signedIn">
                <div class="bg-white rounded px-8 pt-6 pb-8 mb-4">
                    <div class="mb-4">
                        <textarea
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            id="body"
                            name="body"
                            placeholder="Have something to say?"
                            rows="5"
                            v-model="body" required></textarea>
                    </div>
                    <div class="flex items-center justify-between">
                        <button
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                            @click="addReply">
                            Post
                        </button>
                    </div>
                </div>
            </div>
            <p class="text-center" v-else>Please <a href="/login" class="mt-1 text-bold font-semibold hover:underline">sign
                in</a> to participate in this discussion.</p>
        </div>
    </div>
</template>
<script>
import 'at.js';
import 'jquery.caret'

export default {

    data() {
        return {
            body: '',
        }
    },

    computed: {
        signedIn() {
            return window.App.signedIn;
        }
    },

    mounted() {
        $('#body').atwho({
            at: "@",
            delay: 750,
            callbacks: {
                remoteFilter: function (query, callback) {
                    $.getJSON("/api/users", {username: query}, function (usernames) {
                        callback(usernames)
                    });
                }
            }
        });
    },

    methods: {
        addReply() {
            axios.post(location.pathname + '/replies', {body: this.body})
                .then(({data}) => {
                    this.body = '';

                    flash('Your reply has been posted.');

                    this.$emit('created', data);
                })
                .catch(error => {
                    flash(error.response.data, 'error');
                });
        }
    }
}
</script>
