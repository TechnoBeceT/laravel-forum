<template>
    <div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div v-for="(reply, index) in items">
                    <Reply :data="reply" @deleted="remove(index)"></Reply>
                </div>
            </div>
        </div>
        <new-reply :endpoint="endpoint" @created="add"></new-reply>
    </div>
</template>
<script>
    import Reply from './Reply';
    import NewReply from './NewReply';

    export default {
        components: { Reply, NewReply },
        props: ['data'],

        data() {
            return {
                items: this.data,
                endpoint: location.pathname + '/replies'
            }
        },

        methods: {
            add(reply) {
                this.items.push(reply);

                this.$emit('added');
            },
            remove(index) {
                this.items.splice(index, 1);

                this.$emit('removed');

                flash('Reply was deleted.');
            }
        }
    }
</script>