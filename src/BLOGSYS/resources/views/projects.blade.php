@extends('layouts.default')

@section('content')

    <div class="container mx-auto px-4 py-12 max-w-6xl">
        <!-- Hero Section -->
        <div class="text-center mb-16">
            <h1 class="text-5xl font-bold text-gray-900 mb-6">Community Projects</h1>
            <div class="w-24 h-1 bg-indigo-500 mx-auto mb-8"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Innovative tools and resources to support the developer community.
            </p>
        </div>

        <!-- Filter Section -->
        <div class="mb-12" x-data="{ activeFilter: 'all' }">
            <div class="flex flex-wrap justify-center gap-4 mb-8">
                <button @click="activeFilter = 'all'" :class="{'bg-indigo-600 text-white': activeFilter === 'all', 'bg-gray-100 text-gray-800 hover:bg-gray-200': activeFilter !== 'all'}" class="px-6 py-2 rounded-full font-medium transition-colors">
                    All Projects
                </button>
                <button @click="activeFilter = 'tools'" :class="{'bg-indigo-600 text-white': activeFilter === 'tools', 'bg-gray-100 text-gray-800 hover:bg-gray-200': activeFilter !== 'tools'}" class="px-6 py-2 rounded-full font-medium transition-colors">
                    Developer Tools
                </button>
                <button @click="activeFilter = 'education'" :class="{'bg-indigo-600 text-white': activeFilter === 'education', 'bg-gray-100 text-gray-800 hover:bg-gray-200': activeFilter !== 'education'}" class="px-6 py-2 rounded-full font-medium transition-colors">
                    Educational
                </button>
                <button @click="activeFilter = 'open-source'" :class="{'bg-indigo-600 text-white': activeFilter === 'open-source', 'bg-gray-100 text-gray-800 hover:bg-gray-200': activeFilter !== 'open-source'}" class="px-6 py-2 rounded-full font-medium transition-colors">
                    Open Source
                </button>
            </div>

            <!-- Project Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                @foreach($projects as $project)
                <!-- Project 1 -->
                <div x-show="activeFilter === 'all' || activeFilter === '{{$project->category ?? 'tools'}}'" class="bg-white rounded-lg shadow-md overflow-hidden transition-all duration-300">
                    <img src="{{ asset('storage/projects/'. $project->thumbnail ) }}" alt="{{ $project->title }}" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="font-bold text-xl">{{ $project->title }}</h3>
                            <span class="bg-{{ $project->project_status == "Beta" ? "yellow" : "green" }}-100 text-{{ $project->project_status == "Beta" ? "yellow" : "green" }}-800 text-xs px-3 py-1 rounded-full">{{ $project->project_status }}</span>
                        </div>
                        <p class="text-gray-600 mb-4">
                           {{ $project->description }}
                        </p>
                        <div class="flex flex-wrap gap-2 mb-6">
                            @foreach(json_decode($project->tags) as $tag)
                                <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">{{ $tag }}</span>
                            @endforeach
                        </div>
                        <div class="flex justify-between">
                            <a href="#" class="text-indigo-600 hover:text-indigo-800 font-medium">View Project</a>
                            <a href="#" class="text-gray-600 hover:text-gray-800 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                </svg>
                                GitHub
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
        <!-- Contribution CTA -->
        <div class="bg-indigo-50 rounded-lg p-8 shadow-md">
            <div class="md:flex md:items-center md:justify-between">
                <div class="mb-6 md:mb-0 md:w-2/3">
                    <h2 class="text-2xl font-bold mb-4">Contribute to Projects</h2>
                    <p class="text-gray-700">
                        We believe in the power of community collaboration. Many of the projects we support are open source and therefore welcome contributions from developers around the world. Whether it's fixing bugs, adding features, or improving documentation, your help makes these projects better for everyone.
                    </p>
                </div>
                <div class="md:w-1/3 md:text-center">
                    <a target="_blank" href="https://opensource.guide/how-to-contribute/" class="inline-block px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors">
                        How to Contribute
                    </a>
                </div>
            </div>
        </div>
    </div>

@stop
