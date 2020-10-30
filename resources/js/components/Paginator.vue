<template>
  <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between" v-if="shouldPaginate">
    <div>
      <p class="text-sm text-gray-700 leading-5">
        Showing
        <span class="font-medium">1</span>
        to
        <span class="font-medium">1</span>
        of
        <span class="font-medium">2204</span>
        results
      </p>
    </div>
    <div>
        <span class="relative z-0 inline-flex shadow-sm rounded-md">
            <a href="#" rel="previous" aria-label="&amp;laquo; Previous" 
            class="relative inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-gray-500 bg-white 
            border border-gray-300 rounded-l-md leading-5 hover:text-gray-400 focus:z-10 focus:outline-none 
            focus:border-blue-300 focus:shadow-outline-blue active:bg-gray-100 active:text-gray-500 transition ease-in-out duration-150" v-show="prevUrl" @click.prevent="page--">
            <svg fill="currentColor" viewBox="0 0 20 20" class="w-5 h-5">
                <path
                    fill-rule="evenodd"
                    d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                    clip-rule="evenodd"></path></svg>
            </a>
            <!-- <span aria-current="page">
                <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default leading-5">
                1
                </span>
            </span
            >
            <a href="#"
            aria-label="Go to page 2"
            class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 hover:text-gray-500 focus:z-10 focus:outline-none focus:border-blue-300 focus:shadow-outline-blue active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150">
            2
            </a>
            <a href="#"
            aria-label="Go to page 3"
            class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 hover:text-gray-500 focus:z-10 focus:outline-none focus:border-blue-300 focus:shadow-outline-blue active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150">
            3
            </a>
            <a href="#"
            aria-label="Go to page 4"
            class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 hover:text-gray-500 focus:z-10 focus:outline-none focus:border-blue-300 focus:shadow-outline-blue active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150">
            4
            </a> -->
            <a href="#" rel="next" aria-label="Next &amp;raquo;" 
            class="relative inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-gray-500 bg-white 
            border border-gray-300 rounded-r-md leading-5 hover:text-gray-400 focus:z-10 focus:outline-none 
            focus:border-blue-300 focus:shadow-outline-blue active:bg-gray-100 active:text-gray-500 transition ease-in-out duration-150" 
            v-show="nextUrl" @click.prevent="page++">
            <svg fill="currentColor" viewBox="0 0 20 20" class="w-5 h-5">
                <path
                fill-rule="evenodd"
                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                clip-rule="evenodd">
                </path>
            </svg>
            </a>
        </span>
    </div>
  </div>
</template>
<script>
export default {
    props: ['dataSet'],

    data() {
        return {
            page: 1,
            prevUrl: false,
            nextUrl: false
        }
    },

    watch: {
        dataSet() {
            this.page       = this.dataSet.current_page;
            this.prevUrl    = this.dataSet.prev_page_url;
            this.nextUrl    = this.dataSet.next_page_url;
        },
        
        page() {
            this.broadcast().updateUrl();
        }
    },

    computed: {
        shouldPaginate() {
            return !! this.prevUrl || !! this.nextUrl;
        }
    },
    
    methods: {
        broadcast() {
            return this.$emit('changed', this.page);
        },

        updateUrl() {
            history.pushState(null, null,'?page=' + this.page);
        }
    }
};
</script>
