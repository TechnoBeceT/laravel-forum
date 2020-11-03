<template>
    <div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div v-for="(reply, index) in items" :key="reply.id">
                    <Reply :data="reply" @deleted="remove(index)"></Reply>
                </div>
            </div>
        </div>
        <paginator :dataSet="dataSet" @changed="fetch"></paginator>
        <p v-if="$parent.data.locked" class="text-center items-center"> This thread has been locked. No more replies are allowed.</p>
        <new-reply @created="add" v-else></new-reply>
    </div>
</template>
<script>
    import Reply from './Reply';
    import NewReply from './NewReply';
    import collection from '../mixins/Collection';

    export default {
        components: { Reply, NewReply },

        mixins: [collection],

        data() {
            return {
                dataSet: false,
            }
        },

        created() {
            this.fetch();
        },

        methods: {
            fetch(page) {
                axios.get(this.url(page))
                    .then(this.refresh);
            },

            url(page) {
                if (!page) {
                    let query = location.search.match(/page=(\d+)/);

                    page = query ? query[1] : 1;
                }
                return `${location.pathname}/replies?page=${page}`;
            },

            refresh({data}) {
                this.dataSet = data;
                this.items = data.data;

                window.scrollTo(0,0);
            }
        }
    }
</script>
