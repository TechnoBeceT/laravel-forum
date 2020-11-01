<template>
    <div v-show="show">
        <div v-if="level == 'success'" class="bg-green-100 border-t-4 border-green-500 rounded-b text-green-900 px-6 py-4 shadow-md alert-flash" role="alert" >
            <div class="flex items-center">
                <div class="w-10"><svg class="stroke-current h-10 w-10 text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg></div>
                <div class="ml-2">
                    <p class="mt-1 text-bold font-bold">Success</p>
                    <p class="text-sm">{{ body }}</p>
                </div>
            </div>
        </div>
        <div v-else class="bg-red-100 border-t-4 border-red-500 rounded-b text-red-900 px-6 py-4 shadow-md alert-flash" role="alert" >
            <div class="flex items-center">
                <div class="w-10"><svg class="stroke-current h-10 w-10 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg></div>
                <div class="ml-2">
                    <p class="mt-1 text-bold font-bold">Error</p>
                    <p class="text-sm">{{ body }}</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        props: ['message'],
        data() {
            return {
                body: '',
                show: false,
                level: 'success',
            }
        },
        created() {
            if (this.message) {
                this.flash(this.message);
            }
            window.events.$on(
                'flash', data => this.flash(data)
            );
        },
        methods: {
            flash(data) {
                this.body = data.message;
                this.level = data.level;
                this.show = true;
                this.hide();
            },
            hide() {
                setTimeout(() => {
                    this.show = false;
                }, 3000);
            }
        }
    };
</script>

<style>
    .alert-flash {
        position: fixed;
        right: 25px;
        bottom: 25px;
    }
</style>
