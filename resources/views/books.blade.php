@extends('layouts.app')

@section('title', 'Books by SJ Treven | Fiction and Literary Nonfiction')
@section('meta_title', 'Books by SJ Treven | Fiction and Literary Nonfiction')
@section('meta_description', 'Browse books by SJ Treven. Read the synopses for He Never Said a Word and The Legend of Ndike.')
@section('og_title', 'Books by SJ Treven')
@section('og_description', 'A collection of literary works exploring human experience, resilience, and connection.')
@section('twitter_title', 'Books by SJ Treven')
@section('twitter_description', 'A collection of literary works exploring human experience, resilience, and connection.')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 pt-12 sm:pt-16 lg:pt-24 pb-16 sm:pb-20 lg:pb-32">
        <div class="mb-8 sm:mb-12 lg:mb-16 text-center animate-fade-in-up">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-bold text-gray-900 mb-4 leading-tight">
                Books
            </h1>
            <p class="text-base sm:text-lg lg:text-xl text-gray-800 font-medium max-w-2xl mx-auto">
                A collection of literary works exploring human experience, resilience, and connection.
            </p>
        </div>

        <div class="book-grid">
            <!-- He Never Said a Word - OUT NOW -->
            <article 
                x-data="{ synopsisOpen: false }"
                x-intersect="synopsisOpen = false"
                class="book-card bg-white/90 rounded-lg shadow-xl border-2 border-gray-900/10 overflow-hidden animate-fade-in-up"
                style="animation-delay: 0.1s"
            >
                <div class="p-6 sm:p-8 lg:p-10">
                    <div class="mb-6">
                        <img 
                            src="{{ asset('uploads/heNeverSaidaWord.jpeg') }}" 
                            alt="He Never Said a Word book cover"
                            class="book-cover w-full max-w-[280px] mx-auto shadow-2xl mb-6"
                            loading="lazy"
                        >
                        <div class="text-center mb-4">
                            <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 mb-3 leading-tight">
                                <a href="{{ route('books.show', 'he-never-said-a-word') }}" class="hover:underline underline-offset-4">He Never Said a Word</a>
                            </h2>
                            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                                <span class="inline-block text-[10px] sm:text-xs font-bold uppercase tracking-widest text-gray-900 border-2 border-gray-900 bg-yellow-200 px-4 py-2 rounded-full">
                                    Out Now
                                </span>
                                @include('books.he-never-said-a-word-purchase-link')
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-gray-800 leading-relaxed">
                        <p class="mb-5 font-medium text-base sm:text-lg">
                            He Never Said a Word is a literary nonfiction exploration of the silent emotional lives of men who are praised for their strength while quietly unraveling inside.
                        </p>
                        
                        <button 
                            @click="synopsisOpen = !synopsisOpen"
                            class="font-sans text-sm font-semibold text-gray-900 hover:text-gray-700 underline underline-offset-4 transition-all duration-300 hover:scale-105 mb-4"
                        >
                            <span x-show="!synopsisOpen">Read full synopsis</span>
                            <span x-show="synopsisOpen">Close synopsis</span>
                        </button>
                        
                        <div 
                            x-show="synopsisOpen"
                            x-transition:enter="transition ease-out duration-500"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-300"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-2"
                            class="space-y-4 pt-6 border-t-2 border-gray-900/20 text-sm sm:text-base"
                        >
                            <p class="font-medium">
                                Through a series of intimate, scene-driven vignettes, the book follows a composite figure He as he moves through work, love, fatherhood, loss, and responsibility without ever voicing what hurts.
                            </p>
                            <p class="font-light">
                                Each chapter reveals how silence is learned early and reinforced by culture, turning humor, endurance, and productivity into masks that conceal loneliness, fear, grief, and doubt. What appears as stability on the outside slowly becomes isolation within.
                            </p>
                            <p class="font-light">
                                Rather than offering advice or easy solutions, the book bears witness to the moments where silence nearly destroys and the quiet, human moments where it finally breaks. A late-night message. A single honest sentence. A breath taken out loud.
                            </p>
                            <p class="font-light">
                                Ultimately, He Never Said a Word reframes masculinity, suggesting that true strength is not found in holding everything in, but in the courage to speak, to be seen, and to let someone else carry part of the weight.
                            </p>
                            <p class="font-bold italic text-gray-900 pt-2 text-base sm:text-lg">
                                He never said a word.<br>
                                Until he had to.
                            </p>
                        </div>
                    </div>
                </div>
            </article>

            <!-- The Legend of Ndike - OUT NOW -->
            <article 
                x-data="{ synopsisOpen: false }"
                x-intersect="synopsisOpen = false"
                class="book-card bg-white/90 rounded-lg shadow-xl border-2 border-gray-900/10 overflow-hidden animate-fade-in-up"
                style="animation-delay: 0.2s"
            >
                <div class="p-6 sm:p-8 lg:p-10">
                    <div class="mb-6">
                        <img 
                            src="{{ asset('uploads/theLegendofNdike.jpeg') }}" 
                            alt="The Legend of Ndike book cover"
                            class="book-cover w-full max-w-[280px] mx-auto shadow-2xl mb-6"
                            loading="lazy"
                        >
                        <div class="text-center mb-4">
                            <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 mb-3 leading-tight">
                                <a href="{{ route('books.show', 'the-legend-of-ndike') }}" class="hover:underline underline-offset-4">The Legend of Ndike</a>
                            </h2>
                            <span class="inline-block text-[10px] sm:text-xs font-bold uppercase tracking-widest text-gray-900 border-2 border-gray-900 bg-yellow-200 px-4 py-2 rounded-full">
                                Out Now
                            </span>
                        </div>
                    </div>
                    
                    <div class="text-gray-800 leading-relaxed">
                        <p class="mb-5 font-medium text-base sm:text-lg">
                            Where Harry Potter introduced a hidden magical world, The Legend of Ndike reveals something closer and more dangerous: the magic buried inside the real one.
                        </p>
                        
                        <button 
                            @click="synopsisOpen = !synopsisOpen"
                            class="font-sans text-sm font-semibold text-gray-900 hover:text-gray-700 underline underline-offset-4 transition-all duration-300 hover:scale-105 mb-4"
                        >
                            <span x-show="!synopsisOpen">Read full synopsis</span>
                            <span x-show="synopsisOpen">Close synopsis</span>
                        </button>
                        
                        <div 
                            x-show="synopsisOpen"
                            x-transition:enter="transition ease-out duration-500"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-300"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-2"
                            class="space-y-4 pt-6 border-t-2 border-gray-900/20 text-sm sm:text-base"
                        >
                            <p class="font-medium">
                                At St. Magnus Magnus Academy, an ancient boarding school built on tradition and discipline, boys are trained to lead and girls are taught to stay quiet. Silence is praised as excellence. Questioning the system is quietly punished.
                            </p>
                            <p class="font-light">
                                When twelve-year-old Ndike arrives, she immediately notices the imbalance, the iron gates carved with the faces of past champions, all boys; teachers who reward confidence in boys and call it disruption in girls; classmates who mock her simply for speaking her name.
                            </p>
                            <p class="font-light">
                                Unlike Harry Potter, Ndike is not invited into magic.<br>
                                She becomes it.
                            </p>
                            <p class="font-light">
                                As the school prepares for its most celebrated tradition, the Festival of Masks, Ndike begins to experience unsettling moments: words appearing in her notebook, lights flickering when she's humiliated, objects responding when she speaks the truth. With the help of her loyal friend Amara, she uncovers evidence of a girl erased from the school's history.
                            </p>
                            <p class="font-light">
                                When Ndike is publicly humiliated at the Festival and refuses to apologize, her defiance awakens a power that doesn't destroy but reveals. Labeled dangerous, she is put on trial before the entire school, where her voice sparks a reckoning that forces tradition itself to change.
                            </p>
                            <p class="font-light">
                                The Legend of Ndike is a bold middle-grade fantasy about voice, justice, and the power of truth, designed to grow with its readers and resonate worldwide.
                            </p>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </section>
@endsection
