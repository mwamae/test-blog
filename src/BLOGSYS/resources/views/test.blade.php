@extends('layouts.default')

@section('content')
    <div>
        <!-- Hero Section -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl md:text-6xl">
                <span class="block">Tech Career</span>
                <span class="block text-indigo-600">Journey & Insights</span>
            </h1>
            <p class="mt-3 max-w-md mx-auto text-base text-gray-500 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                Sharing my experiences, learnings, and projects in the world of software development.
            </p>
        </div>

        <!-- Featured Posts -->
        <div class="mb-16">
            <h2 class="text-2xl font-bold mb-6">Featured Posts</h2>
            <div class="grid gap-6 lg:grid-cols-3 md:grid-cols-2 sm:grid-cols-1">
                @foreach([
                    ['category' => 'AI & Machine Learning', 'tab' => 'ai', 'title' => 'The Evolution of Generative AI in 2025', 'excerpt' => 'Exploring how generative AI has transformed industries and what to expect next.', 'author' => 'Alex Johnson', 'date' => 'Mar 15, 2025', 'image' => '/api/placeholder/600/400', 'read' => '5 min read', 'tags' => ['AI', 'Future Tech', 'GPT']],
                    ['category' => 'Gadgets', 'tab' => 'gadgets', 'title' => 'Review: The Next Generation Foldable Phones', 'excerpt' => 'Are foldable phones finally ready for mainstream adoption? Our comprehensive review.', 'author' => 'Maria Chen', 'date' => 'Mar 12, 2025', 'image' => '/api/placeholder/600/400', 'read' => '8 min read', 'tags' => ['Phones', 'Review', 'Samsung']],
                    ['category' => 'Web Development', 'tab' => 'dev', 'title' => 'Web Components: The Future of Frontend Development', 'excerpt' => 'How web components are revolutionizing how we build and scale modern applications.', 'author' => 'Jason Park', 'date' => 'Mar 10, 2025', 'image' => '/api/placeholder/600/400', 'read' => '6 min read', 'tags' => ['Web Dev', 'JavaScript', 'Frontend']]
                    ] as  $post)

                    <div class="bg-white rounded-lg shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md">
                        <img class="h-48 w-full object-cover" src="{{ $post['image'] }}" alt="{{ $post['title'] }}">
                        <div class="p-4">
                            <div class="text-sm text-gray-500 mb-1">{{ $post['date'] }}</div>
                            <h3 class="font-semibold text-lg mb-2">{{ $post['title'] }}</h3>
                            <p class="text-gray-600 mb-4 line-clamp-3">{{ $post['excerpt'] }}</p>
                            <a href=""
                               class="text-indigo-600 hover:text-indigo-800 font-medium">Read more →</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Latest Projects Section -->
        <div>
            <h2 class="text-2xl font-bold mb-6">Recent Projects</h2>
            <div class="grid gap-6 lg:grid-cols-2 md:grid-cols-2 sm:grid-cols-1">
                @foreach([
                    ['category' => 'AI & Machine Learning', 'tab' => 'ai', 'title' => 'The Evolution of Generative AI in 2025', 'description' => 'Exploring how generative AI has transformed industries and what to expect next.', 'author' => 'Alex Johnson', 'date' => 'Mar 15, 2025', 'github_url' => '/api/placeholder/600/400', 'read' => '5 min read', 'technologies' => ['AI', 'Future Tech', 'GPT']],
                    ['category' => 'Gadgets', 'tab' => 'gadgets', 'title' => 'Review: The Next Generation Foldable Phones', 'description' => 'Are foldable phones finally ready for mainstream adoption? Our comprehensive review.', 'author' => 'Maria Chen', 'date' => 'Mar 12, 2025', 'github_url' => '/api/placeholder/600/400', 'read' => '8 min read', 'technologies' => ['Phones', 'Review', 'Samsung']],
                    ['category' => 'Web Development', 'tab' => 'dev', 'title' => 'Web Components: The Future of Frontend Development', 'description' => 'How web components are revolutionizing how we build and scale modern applications.', 'author' => 'Jason Park', 'date' => 'Mar 10, 2025', 'github_url' => '/api/placeholder/600/400', 'read' => '6 min read', 'technologies' => ['Web Dev', 'JavaScript', 'Frontend']]
                    ] as $project)
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md border border-gray-100">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2">{{ $project['title'] }}</h3>
                            <div class="flex flex-wrap gap-2 mb-3">
                                @foreach($project['technologies'] as $tech)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                            {{ $tech }}
                        </span>
                                @endforeach
                            </div>
                            <p class="text-gray-600 mb-4">{{ $project['description'] }}</p>
                            <div class="flex justify-between items-center">
                                <a href="{{ $project['github_url'] }}" class="text-gray-500 hover:text-gray-700">
                                    <span class="sr-only">GitHub</span>
                                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"></path>
                                    </svg>
                                </a>
                                <a href="{{ $project['github_url'] }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    View Demo
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Newsletter -->
        <div class="mt-16 bg-indigo-50 rounded-lg p-8">
            <div class="max-w-xl mx-auto text-center">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Subscribe to my newsletter</h2>
                <p class="text-gray-600 mb-6">Get the latest articles and tech insights delivered to your inbox.</p>
                <form x-data="{ email: '', subscribed: false }" @submit.prevent="subscribed = true" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-grow">
                        <label for="email-address" class="sr-only">Email address</label>
                        <input x-show="!subscribed" x-model="email" id="email-address" name="email" type="email" autocomplete="email" required class="w-full px-5 py-3 border border-gray-300 shadow-sm placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 rounded-md" placeholder="Enter your email">
                    </div>
                    <button x-show="!subscribed" type="submit" class="flex-none w-full sm:w-auto px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Subscribe
                    </button>
                    <div x-show="subscribed" x-cloak class="w-full text-center py-3 text-green-600 font-medium">
                        Thanks for subscribing!
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>

@endsection

