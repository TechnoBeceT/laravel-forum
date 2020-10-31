<template>
    <div class="relative float-right">
        <button @click="isOpen = !isOpen" class="relative z-10 block rounded-full focus:outline-none focus:text-red-500 text-purple-500 flex flex-col items-center">
            <div class="static">
                <svg class="stroke-current h-8 object-cover" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <div v-if="notifications.length"class="absolute top-0 left-0">
                    <span class="block mt-0 bg-red-900 rounded-lg px-1 text-white text-xxs text-center"v-text="notifications.length"></span>
                </div>
            </div>
        </button>
        <button v-if="isOpen" @click="isOpen = false" tabindex="-1" class="fixed inset-0 h-full w-full bg-black opacity-25 cursor-default"></button>
        <div v-if="isOpen" class="absolute right-0 mt-2 py-2 w-80 bg-white rounded-lg shadow-xl">
            <div v-if="notifications.length">
                <li v-for="notification in notifications" class="list-none">
                    <a :href="notification.data.link" class="block px-4 py-2 text-gray-800 hover:bg-indigo-500 hover:text-white" v-text="notification.data.message" @click="markAsRead(notification)"></a>
                </li>
            </div>
            <div v-else><span class="block px-4 py-2 text-gray-800">You don't have a any notification</span></div>
        </div>
    </div>
</template>
<script>
    export default {
        data() {
            return {
                isOpen: false,
                notifications: false
            }
        },

        created() {
            axios.get('/profiles/' + window.App.user.username + '/notifications')
                .then(response => this.notifications = response.data);
            const handleEscape = (e) => {
                if (e.key === 'Esc' || e.key === 'Escape') {
                    this.isOpen = false
                }
            }

            document.addEventListener('keydown', handleEscape)

            this.$once('hook:beforeDestroy', () => {
                document.removeEventListener('keydown', handleEscape)
            })
        },

        methods: {
            markAsRead(notification) {
                axios.delete('/profiles/' + window.App.user.username + '/notifications/' + notification.id)
            }
        }
    }
</script>
