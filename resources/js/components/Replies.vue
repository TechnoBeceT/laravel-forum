<template>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div v-for="(reply, index) in items">
                <Reply :data="reply" @deleted="remove(index)"></Reply>
            </div>
        </div>
    </div>
</template>
<script>
    import Reply from './Reply';

    export default {
        components: { Reply },
        props: ['data'],

        data() {
            return {
                items: this.data
            }
        },

        methods: {
            remove(index) {
                this.items.splice(index, 1);

                this.$emit('removed');

                flash('Reply was deleted.');
            }
        }
    }
</script>