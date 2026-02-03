<!-- resources/views/about.blade.php -->
@extends('layouts.default')

@section('content')
    <div class="container mx-auto px-4 py-12 max-w-6xl">
        <!-- Hero Section -->
        <div class="text-center mb-16">
            <h1 class="text-5xl font-bold text-gray-900 mb-6">About DevJourney</h1>
            <div class="w-24 h-1 bg-indigo-500 mx-auto mb-8"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                A leading technology publication dedicated to sharing insights, best practices, and innovations in software development.
            </p>
        </div>

        <!-- Company Section -->
        <div class="grid md:grid-cols-5 gap-12 mb-20">
            <div class="md:col-span-2">
                <div class="rounded-lg overflow-hidden shadow-md mb-6">
                    <img src="{{ asset('images/company-office.jpg') }}" alt="DevJourney Office" class="w-full">
                </div>
                <div class="bg-gray-50 p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-semibold mb-4">Quick Facts</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>Founded in 2015</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span>30+ Tech Contributors</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Global Audience in 150+ Countries</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                            <span>5,000+ Published Articles</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="md:col-span-3">
                <h2 class="text-3xl font-bold mb-6">Our Mission</h2>
                <p class="text-gray-700 mb-6">
                    At DevJourney, we believe that knowledge sharing is the cornerstone of technological advancement. Our mission is to provide high-quality, accessible tech content that helps professionals at all stages of their careers navigate the rapidly evolving software development landscape.
                </p>
                <p class="text-gray-700 mb-6">
                    Founded by a group of industry veterans in 2015, DevJourney has grown from a small technical blog into a comprehensive resource hub for developers, architects, and tech leaders worldwide. We cover everything from emerging technologies and programming best practices to career development and industry insights.
                </p>
                <p class="text-gray-700 mb-8">
                    Our diverse team of contributors brings expertise from various sectors of the tech industry, ensuring our content remains relevant, accurate, and valuable to practitioners across different specializations and experience levels.
                </p>

                <h2 class="text-3xl font-bold mb-6">Our Focus Areas</h2>
                <div class="grid md:grid-cols-2 gap-4 mb-8">
                    <div class="p-4 border border-gray-200 rounded-lg">
                        <h3 class="font-semibold mb-3">Technologies & Frameworks</h3>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">Web Development</span>
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">Mobile Development</span>
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">Cloud Computing</span>
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">DevOps</span>
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">AI & ML</span>
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">Blockchain</span>
                        </div>
                    </div>
                    <div class="p-4 border border-gray-200 rounded-lg">
                        <h3 class="font-semibold mb-3">Career & Professional Growth</h3>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">Leadership</span>
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">Career Advice</span>
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">Team Building</span>
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">Technical Interviews</span>
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">Skill Development</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Contact Section -->
        <div class="bg-gray-50 p-8 rounded-lg shadow-md">
            <h2 class="text-3xl font-bold mb-6 text-center">Get In Touch</h2>
            <p class="text-center text-gray-700 mb-8">
                Have a question for our team or interested in contributing to DevJourney? We'd love to hear from you!
            </p>
            <div class="flex flex-col md:flex-row justify-center items-center space-y-4 md:space-y-0 md:space-x-8">
                <a href="mailto:info@devjourney.com" class="flex items-center text-gray-700 hover:text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    info@devjourney.com
                </a>
                <a href="#" class="flex items-center text-gray-700 hover:text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    @devjourney
                </a>
                <a href="#" class="flex items-center text-gray-700 hover:text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                    </svg>
                    Submit a Pitch
                </a>
            </div>
        </div>
    </div>
@stop
