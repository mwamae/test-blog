@extends('layouts.default')

@section('content')
{{--	<x-slot name="seo_config">--}}
{{--		<meta name="description" content="Tag blog {{ $tag }} dengan konten edukatif yang berisi seputar teknologi.">--}}
{{--		<meta name="keywords" content="tag, blog, education, edukatif, teknologi, technology">--}}

{{--		<meta name="copyright"content="Entol Rizky Development" />--}}
{{--		<meta name="owner" content="Entol Rizky Development" />--}}
{{--		<meta name="author" content="Entol Rizky Development" />--}}
{{--        <meta name="publisher" content="Entol Rizky Development">--}}

{{--		<meta name="blogcatalog" />--}}
{{--	</x-slot>--}}


<div x-data="{ posts: {{ json_encode($blogs) }} }">



    <div class="mb-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">{{ $tag->name }} Articles</h1>
        <p class="mt-3 text-xl text-gray-500">Articles related to {{ $tag->name }}.</p>
    </div>


    <!-- Blog Posts Grid -->
    <div class="grid gap-8 lg:grid-cols-2">
        <template x-for="post in posts" :key="post.id">
            <div class="flex flex-col bg-white rounded-lg shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md">
                <a :href="'/articles/' + post.uniq" class="flex-shrink-0">
                    <img class="h-48 w-full object-cover" :src="'/storage/blog/' + post.thumnail" :alt="post.title">
                </a>
                <div class="flex-1 p-6 flex flex-col justify-between">
                    <div class="flex-1">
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
</div>








{{--        <section class="p-8 grid grid-cols-1 content-center" id="header">--}}
{{--            <div class="max-w-6xl mx-auto px-5 text-center">--}}
{{--                <p class="text-xl font-semibold text-sky-700 mt-16">Blog Categories</p>--}}
{{--                <h1 class="text-7xl font-bold uppercase text-sky-500">{{ $tag }}</h1>--}}
{{--            </div>--}}
{{--            <div class="max-w-6xl mx-auto px-5 pt-24 pb-32">--}}
{{--                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">--}}
{{--                @if(count($blogs) > 0)--}}
{{--                    @foreach($blogs as $blog)--}}
{{--                                        <div>--}}
{{--                                            <a href="{{ route('blog.detail', $blog->uniq) }}" class="h-full w-full group">--}}
{{--                                                <div class="h-full group shadow hover:scale-105 rounded overflow-hidden transition-all bg-white">--}}
{{--                                                    <div class="h-44 overflow-hidden bg-slate-400">--}}
{{--                                                        <img src="{{ asset('storage/blog/' . $blog->thumnail) }}" class="h-44 w-auto transition-all object-contain mx-auto" alt="{{ $blog->title }}">--}}
{{--                                                    </div>--}}
{{--                                                    <div class="px-4 py-6">--}}
{{--                                                        <p>--}}
{{--                                                            <span class="text-slate-600 font-thin hover:text-slate-600">{{ json_decode($blog->tag)[0] }}</span>--}}
{{--                                                        </p>--}}
{{--                                                        <h2 class="text-sky-700 group-hover:text-sky-500 font-bold text-2xl pt-2">{{ $blog->title }}</h2>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </a>--}}
{{--                                        </div>--}}
{{--                    @endforeach--}}
{{--                @else--}}
{{--					<div class="md:col-span-3 h-[30vh]">--}}
{{--						<h2 class="text-white text-2xl">Blog with <b>{{ $tag }}</b> tag not found.</h2>--}}
{{--					</div>--}}
{{--@endif--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </section>--}}
@stop
