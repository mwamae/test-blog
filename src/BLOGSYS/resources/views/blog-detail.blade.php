<!-- post.blade.php -->
@extends('layouts.default')

@section('content')
    <article class="prose prose-indigo lg:prose-lg mx-auto">
        <div class="mb-6">
            <a href="{{ route('blog.index') }}" class="text-indigo-600 hover:text-indigo-800 flex items-center">
                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to all posts
            </a>
        </div>

        <header class="mb-8">
            <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">{{ $post->title }}</h1>
            <div class="flex items-center mt-2 text-gray-500">
                <span>{{ $post->created_at->format('F j, Y') }}</span>
                <span class="mx-2">&middot;</span>
                <span>{{ $post->reading_time }} min read</span>
                <span class="mx-2">&middot;</span>
                <span>{{ $post->author->name }}</span>
            </div>
            <div class="flex flex-wrap gap-2 mt-3">
                @foreach($post->tags as $category)
                    <a href="{{ route('tag.detail', $category->slug) }}" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 hover:bg-indigo-200">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </header>

        @if($post->thumnail)
            <figure class="mb-8">
                <img class="w-full h-auto rounded-lg object-cover" src="{{ asset('storage/blog/' . $post->thumnail) }}" alt="{{ $post->title }}">
                @if($post->image_caption)
                    <figcaption class="text-center text-sm text-gray-500 mt-2">{{ $post->image_caption }}</figcaption>
                @endif
            </figure>
        @endif

        <div class="mb-10">
            {!! $post->content !!}
        </div>

        <div class="border-t border-gray-200 pt-8 mt-8">
            <div class="flex items-center">

                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-900">{{ $post->author->name }}</p>
                    <div class="flex space-x-1 text-sm text-gray-500">
                        <p>{{ $post->author->bio }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Posts -->
        @if(count($relatedPosts) > 0)
            <div class="border-t border-gray-200 pt-8 mt-8">
                <h2 class="text-xl font-bold mb-4">You might also like</h2>
                <div class="grid gap-6 md:grid-cols-2">
                    @foreach($relatedPosts as $relatedPost)
                        <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-all duration-300">
                            <a href="{{ route('blog.detail',  $relatedPost->uniq) }}" class="block">
                                <img class="h-40 w-full object-cover" src="{{ asset('storage/blog/' . $relatedPost->thumnail) }}" alt="{{ $relatedPost->title }}">
                                <div class="p-4">
                                    <h3 class="font-semibold text-gray-900">{{ $relatedPost->title }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">{{ $relatedPost->created_at->format('M d, Y') }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
    @endif

    <!-- Comments Section -->
        <div class="border-t border-gray-200 pt-8 mt-8" x-data="{ commentFormVisible: false, comments: {{ json_encode($post->comments) }} }">
            <h2 class="text-xl font-bold mb-4">Comments ({{ count($post->comments) }})</h2>

            <button @click="commentFormVisible = !commentFormVisible" class="mb-6 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Add Comment
            </button>

            <form x-show="commentFormVisible" x-cloak @submit.prevent="comments.push({name: $refs.name.value, content: $refs.content.value, created_at: 'Just now'}); $refs.name.value = ''; $refs.content.value = ''; commentFormVisible = false" class="mb-8 bg-gray-50 p-4 rounded-lg">
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" x-ref="name" id="name" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                </div>
                <div class="mb-4">
                    <label for="content" class="block text-sm font-medium text-gray-700">Comment</label>
                    <textarea id="content" x-ref="content" rows="3" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="button" @click="commentFormVisible = false" class="mr-3 inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </button>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Submit
                    </button>
                </div>
            </form>

            <template x-if="comments.length === 0">
                <p class="text-gray-500 italic">No comments yet. Be the first to share your thoughts!</p>
            </template>

            <div class="space-y-6">
                <template x-for="comment in comments" :key="comment.id">
                    <div class="bg-white p-4 rounded-lg shadow-sm">
                        <div class="flex justify-between items-start">
                            <h4 class="font-medium text-gray-900" x-text="comment.name"></h4>
                            <span class="text-sm text-gray-500" x-text="comment.created_at"></span>
                        </div>
                        <p class="mt-2 text-gray-600" x-text="comment.comment"></p>
                    </div>
                </template>
            </div>
        </div>
    </article>
@endsection
