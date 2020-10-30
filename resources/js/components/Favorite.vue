<template>
<button type="submit" :class="classes" @click="toggle">
    <span>
        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"/></svg>
    </span>
    <span v-text="count"></span>
</button>
</template>

<script>
export default {
    props: ['reply'],

    data() {
        return {
            count: this.reply.favoritesCount,
            active: this.reply.isFavorited
        }
    },

    computed: {
        classes() {
            return this.active ? ['inline-flex', 'items-center', 'px-1', 'py-1', 'bg-pink-600', 'text-white', 
            'border', 'border-transparent', 'rounded-md', 'font-normal', 'text-xs', 'text-white', 'tracking-widest', 
            'hover:bg-pink-700', 'active:bg-pink-900', 'focus:outline-none', 'focus:border-pink-900', 'focus:shadow-outline-pink', 
            'disabled:opacity-25', 'transition', 'ease-in-out', 'duration-150'] : ['inline-flex', 'items-center', 'px-1', 'py-1', 'bg-gray-600', 'text-white', 
            'border', 'border-transparent', 'rounded-md', 'font-normal', 'text-xs', 'text-white', 'tracking-widest', 
            'hover:bg-gray-700', 'active:bg-gray-900', 'focus:outline-none', 'focus:border-gray-900', 'focus:shadow-outline-gray', 
            'disabled:opacity-25', 'transition', 'ease-in-out', 'duration-150']
        },
        endPoint() {
            return '/replies/' + this.reply.id + '/favorites';
        }
    },

    methods: {
        toggle() {
            return this.active ? this.destroy() : this.create();
        },
        
        create() {
        axios.post(this.endPoint);
        this.active = true;
        this.count++;
        },

        destroy() {
            axios.delete(this.endPoint);
            this.active = false;
            this.count--;
        }
    }
}
</script>