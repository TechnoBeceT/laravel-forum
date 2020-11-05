<template>
    <div>
        <div :id="'post-'+id" :data-postid="id" :data-userid="data.user_id" class="flex flex-col p-2" :class="isBest ? 'bg-green-200' : 'bg-white' ">
            <div class="flex items-center">
                <div class="w-8">
                    <img class="h-8 w-8 rounded-full object-cover" :src="data.owner.profile_photo_url"
                         :alt="data.owner.username">
                </div>
                <div class="w-1/2 ml-6">
                    <div class="mt-1 text-bold font-semibold hover:underline"><a
                        :href="'/profiles/'+data.owner.username" v-text="data.owner.username"></a></div>
                    <div class="text-sm text-gray-600"><span v-text="ago"></span></div>
                </div>

                <div v-if="signedIn" class="w-1/2 text-right">
                    <favorite :reply="data"></favorite>
                </div>
            </div>
            <div class="mt-4 text-center">
                <div v-if="editing">
                    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
                        <form @submit="update">
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2" for="body">
                                    Edit Reply
                                </label>
                                <textarea
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                    v-model="body" name="body" id="body" rows=5 autofocus required></textarea>
                            </div>
                            <div class="flex items-center justify-between">
                                <button
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                                    Save
                                </button>
                                <button
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                                    @click="cancelEdit" type="button">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div v-else>
                    <p class="pt-5" v-html="body"></p>
                </div>
            </div>
            <!-- Can Update Reply -->
            <div class="flex">
                <div class="flex w-1/2">
                    <button
                        class="inline-flex items-center px-1 py-1 bg-blue-600 border border-transparent rounded-md font-normal
                    text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900
                    focus:outline-none focus:border-blue-900 focus:shadow-outline-blue disabled:opacity-25
                    transition ease-in-out duration-150" @click="editReply" v-if="authorize('owns', reply) || authorize('isAdmin')">
                        Edit
                    </button>
                    <button
                        class="inline-flex items-center px-1 py-1 bg-red-600 border border-transparent rounded-md font-normal
                    text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-900
                    focus:outline-none focus:border-red-900 focus:shadow-outline-red disabled:opacity-25
                    transition ease-in-out duration-150 ml-2" @click="destroy"v-if="authorize('owns', reply) || authorize('isAdmin')">
                        DELETE
                    </button>
                </div>
                <div class="w-1/2 text-right">
                    <button
                        class="inline-flex items-center px-1 py-1 bg-blue-600 border border-transparent rounded-md font-normal
                        text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900
                        focus:outline-none focus:border-blue-900 focus:shadow-outline-blue disabled:opacity-25
                        transition ease-in-out duration-150" @click="markBestReply" v-if="authorize('owns', reply.thread)">
                        Best Reply
                    </button>
                </div>
            </div>
        </div>
        <hr>
    </div>
</template>
<script>
import Favorite from './Favorite';
import moment from 'moment';

export default {
    props: ['data'],

    components: {Favorite},

    data() {
        return {
            editing: false,
            id: this.data.id,
            body: this.data.body,
            isBest: this.data.isBest,
            reply: this.data,
        }
    },

    computed: {
        ago() {
            return moment(this.data.created_at).fromNow();
        },
    },

    created() {
        window.events.$on('best-reply-selected', id => {
            this.isBest = (id === this.id);
        });
    },

    methods: {
        editReply() {
            this._beforeEditingCache = this.body;
            this.editing = true;
        },

        cancelEdit() {
            this.body = this._beforeEditingCache;
            this._beforeEditingCache = null;
            this.editing = false;
        },

        update() {
            axios.patch('/replies/' + this.data.id, {
                body: this.body
            }).then(({data}) => {
                this._beforeEditingCache = null;
                this.editing = false;
                flash('Your reply has been updated.');
                this.$emit('created', data);
            }).catch(error => {
                this.body = this._beforeEditingCache;
                this._beforeEditingCache = null;
                this.editing = false;
                flash(error.response.data, 'error');
            });
        },

        destroy() {
            axios.delete('/replies/' + this.data.id);
            this.$emit('deleted', this.data.id);
        },
        markBestReply() {
            axios.post('/replies/' + this.data.id + '/best')
                .then(({data}) => {
                    window.events.$emit('best-reply-selected', this.data.id);
                    flash('This reply marked as best reply.');
                }).catch(error => {
                    flash(error.response.data, 'error');
                });
        }
    }
}
</script>
