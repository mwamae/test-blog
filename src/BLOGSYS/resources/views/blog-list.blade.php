<!-- blog.blade.php -->
@extends('layouts.default')

@section('content')
    <div x-data="{
    activeCategory: 'all',
    posts: {{ json_encode($posts->getCollection()) }},
    currentPage: {{ $posts->currentPage() }},
    lastPage: {{ $posts->lastPage() }},
    searchQuery: '',
    filteredPosts: [],
    categories: {{ json_encode($categories) }},

    init() {
        this.filteredPosts = this.posts
    },


    fetchPage(page) {
        const list = this.$refs.postList;

        setTimeout(() => {
            list.classList.remove('opacity-100');
            list.classList.add('opacity-0');

            fetch(`/blog?page=${page}`, {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                this.posts = data.data
                this.currentPage = data.current_page
                this.lastPage = data.last_page
                this.filterByCategory(this.activeCategory)
            })
            .finally(() => {
                setTimeout(() => {
                    list.classList.remove('opacity-0');
                    list.classList.add('opacity-100');
                }, 50);
            });
    }, 150);


    },

    filterByCategory(category) {
        this.activeCategory = category;

        if (category === 'all') {
            // Filter only by searchQuery when category is 'all'
            this.filteredPosts = this.posts.filter(post =>
                post.title?.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                post.content?.toLowerCase().includes(this.searchQuery.toLowerCase())
            );
        } else {
            // Filter by both category AND searchQuery
            this.filteredPosts = this.posts.filter(post =>
                post.tags?.some(cat => cat.slug === category) &&
                (post.title?.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                 post.content?.toLowerCase().includes(this.searchQuery.toLowerCase()))
            );
        }
    },

    nextPage() {
        if (this.currentPage < this.lastPage) {
            this.fetchPage(this.currentPage + 1)
        }
    },

    prevPage() {
        if (this.currentPage > 1) {
            this.fetchPage(this.currentPage - 1)
        }
    },
}">
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">Blog</h1>
            <p class="mt-3 text-xl text-gray-500">Articles, tutorials, and insights from my journey in tech.</p>
        </div>

        <!-- Category Filter -->
        <div class="mb-8">
            <div class="flex flex-wrap gap-2">
                <button @click="filterByCategory('all')"
                        :class="{'bg-indigo-600 text-white': activeCategory === 'all', 'bg-gray-100 text-gray-800 hover:bg-gray-200': activeCategory !== 'all'}"
                        class="px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                    All
                </button>
                <template x-for="category in categories" :key="category.id">
                    <button @click="filterByCategory(category.slug)"
                            :class="{'bg-indigo-600 text-white': activeCategory === category.slug, 'bg-gray-100 text-gray-800 hover:bg-gray-200': activeCategory !== category.slug}"
                            class="px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200"
                            x-text="category.name">
                    </button>
                </template>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="mb-8">
            <div class="flex rounded-md shadow-sm">
                <div class="relative flex-grow focus-within:z-10">
                    <input
                        type="text"
                        x-model="searchQuery"
                        @input="filterByCategory(activeCategory)"
                        placeholder="Search articles..."
                        class="block w-full rounded-md border-gray-300 pl-4 focus:border-indigo-500 focus:ring-indigo-500 p-4 sm:text-sm"
                    >
                </div>
            </div>
        </div>

        <!-- Blog Posts Grid -->
        <div  x-ref="postList"
             class="transition-opacity duration-150 ease-in-out opacity-100 grid gap-8 lg:grid-cols-2">


            <template x-for="post in filteredPosts" :key="post.id">
                <div class="flex flex-col bg-white rounded-lg shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md">
                    <a :href="'/articles/' + post.uniq" class="flex-shrink-0">
                        <img class="h-48 w-full object-cover" :src="'/storage/blog/' + post.thumnail" :alt="post.title">
                    </a>
                    <div class="flex-1 p-6 flex flex-col justify-between">
                        <div class="flex-1">
                            <div class="flex flex-wrap gap-2 mb-2">
                                <template x-for="category in post.tags" :key="category.id">
                                    <a :href="'/category/' + category.slug" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 hover:bg-indigo-200">
                                        <span x-text="category.name"></span>
                                    </a>
                                </template>
                            </div>
                            <a :href="'/articles/' + post.uniq" class="block">
                                <h3 class="text-xl font-semibold text-gray-900 hover:text-indigo-600" x-text="post.title"></h3>
                                <p class="mt-3 text-base text-gray-500" x-text="post.description"></p>
                            </a>
                        </div>
                        <div class="mt-6 flex items-center">

                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900" x-text="post.author.name"></p>
                                <div class="flex space-x-1 text-sm text-gray-500">
                                    <time :datetime="post.created_at" x-text="new Date(post.created_at).toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'})"></time>
                                    <span>&middot;</span>
                                    <span x-text="post.reading_time + ' min read'"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Empty State -->
        <div x-show="filteredPosts.length === 0" class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No posts found</h3>
            <p class="mt-1 text-sm text-gray-500">Try changing your search or filter criteria.</p>
            <div class="mt-6">
                <button @click="filterByCategory('all')" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    View all posts
                </button>
            </div>
        </div>

        <div class="flex justify-center mt-4 gap-4">
            <button @click="prevPage" :disabled="currentPage === 1"
                    class="px-3 py-1 bg-gray-200 rounded disabled:opacity-50 ">Prev</button>

            <span x-text="`Page ${currentPage} of ${lastPage}`"></span>

            <button @click="nextPage" :disabled="currentPage === lastPage"
                    class="px-3 py-1 bg-gray-200 rounded disabled:opacity-50">Next</button>
        </div>


    </div>
@endsection
