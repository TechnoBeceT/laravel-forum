<template>
    <button type="submit" :class="classes" @click="subscribe">
        {{ active === true ? 'Unsubscribe' : 'Subscribe' }}
    </button>
</template>
<script>
export default {

    props: ['active'],

    computed: {
        classes() {
            return this.active ? ['inline-flex', 'items-center', 'px-1', 'py-1', 'bg-gray-600', 'text-white',
            'border', 'border-transparent', 'rounded-md', 'uppercase', 'font-normal', 'text-xs', 'text-white', 'tracking-widest',
            'hover:bg-gray-700', 'active:bg-gray-900', 'focus:outline-none', 'focus:border-gray-900', 'focus:shadow-outline-gray',
            'disabled:opacity-25', 'transition', 'ease-in-out', 'duration-150'] : ['inline-flex', 'items-center', 'px-1', 'py-1', 'bg-orange-600', 'text-white',
            'border', 'border-transparent', 'rounded-md', 'uppercase', 'font-normal', 'text-xs', 'text-white', 'tracking-widest',
            'hover:bg-orange-700', 'active:bg-orange-900', 'focus:outline-none', 'focus:border-orange-900', 'focus:shadow-outline-orange',
            'disabled:opacity-25', 'transition', 'ease-in-out', 'duration-150']
        },
    },

    methods: {

        subscribe() {
            axios[(this.active ? 'delete' : 'post')](`${location.pathname}/subscriptions`)
            .then(this.active = ! this.active);
        }
    }
}
</script>
