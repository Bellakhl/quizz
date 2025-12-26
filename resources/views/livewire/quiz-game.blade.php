<div class="min-h-screen bg-gradient-to-br from-gray-900 via-purple-900 to-blue-900 text-white">
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        {{-- Header --}}
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-4xl font-bold">AI Quiz Master</h1>
                <div class="flex items-center gap-4">
                    @auth
                        <a href="/admin" class="text-blue-400 hover:text-blue-300 transition-colors font-medium">
                            Admin Panel
                        </a>
                        {{-- Profile Dropdown --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center gap-2 text-blue-400 hover:text-blue-300 transition-colors">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-500 to-blue-500 flex items-center justify-center text-white font-semibold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="open"
                                 @click.away="open = false"
                                 x-transition
                                 class="absolute right-0 mt-2 w-64 bg-gray-800 rounded-xl shadow-2xl border border-gray-700 py-2 z-50">
                                <div class="px-4 py-3 border-b border-gray-700">
                                    <p class="text-white font-semibold">{{ auth()->user()->name }}</p>
                                    <p class="text-gray-400 text-sm">{{ auth()->user()->email }}</p>
                                </div>
                                <div class="px-4 py-2">
                                    <div class="flex items-center gap-2">
                                        <span class="text-gray-400 text-sm">Role:</span>
                                        <span class="px-2 py-1 bg-purple-500/20 text-purple-400 text-xs font-semibold rounded-full border border-purple-500/30">
                                            Admin
                                        </span>
                                    </div>
                                </div>
                                <div class="px-4 py-2 border-t border-gray-700 mt-2">
                                    <form method="POST" action="/admin/logout" class="inline">
                                        @csrf
                                        <button type="submit" class="w-full text-left text-red-400 hover:text-red-300 transition-colors text-sm font-medium">
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="/admin/login" class="text-blue-400 hover:text-blue-300 transition-colors font-medium">
                            Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Content Area --}}
            <div class="lg:col-span-2">
                <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700/50 shadow-2xl">
                    {{-- Tabs --}}
                    <div class="flex gap-4 mb-6 border-b border-gray-700">
                        <button class="px-6 py-3 text-lg font-semibold text-purple-400 border-b-2 border-purple-400">
                            AI Powered
                        </button>
                        <button class="px-6 py-3 text-lg font-semibold text-gray-400 hover:text-white transition-colors">
                            Quiz
                        </button>
                    </div>

                    {{-- Quiz Selection --}}
                    @if (!$quizStarted && !$selectedQuiz)
                        <div class="mb-6">
                            <p class="text-gray-300 text-lg mb-8">
                                Test your knowledge with AI-generated trivia questions on various topics. Each question is dynamically created to challenge your intellect! <span class="text-purple-400 font-semibold">Start playing instantly - no login required!</span>
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @forelse($quizzes as $quiz)
                                    <button wire:click="selectQuiz({{ $quiz['id'] }})"
                                            wire:key="quiz-{{ $quiz['id'] }}"
                                            class="bg-gray-700/50 hover:bg-gray-700 border border-gray-600 rounded-xl p-6 text-left transition-all hover:border-purple-500 hover:shadow-lg hover:shadow-purple-500/20 group">
                                        <div class="flex items-start justify-between mb-2">
                                            <h3 class="text-xl font-bold group-hover:text-purple-400 transition-colors">{{ $quiz['title'] }}</h3>
                                            <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-semibold rounded-full border border-green-500/30">
                                                FAST QUIZ
                                            </span>
                                        </div>
                                        @if($quiz['description'])
                                            <p class="text-gray-400 text-sm mb-4">{{ \Illuminate\Support\Str::limit($quiz['description'], 80) }}</p>
                                        @endif
                                        <div class="flex items-center gap-4 text-sm text-gray-400">
                                            <span>{{ count($quiz['questions'] ?? []) }} questions</span>
                                            @if($quiz['time_limit'])
                                                <span>{{ $quiz['time_limit'] }} min</span>
                                            @endif
                                        </div>
                                    </button>
                                @empty
                                    <div class="col-span-full text-center py-12 text-gray-400">
                                        <p>No quizzes available. Create one in the admin panel!</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endif

                    {{-- Quiz Details Before Start --}}
                    @if($selectedQuiz && !$quizStarted && !$quizCompleted)
                        <div class="mb-6">
                            <p class="text-gray-300 text-lg mb-8">
                                Test your knowledge with AI-generated trivia questions on various topics. Each question is dynamically created to challenge your intellect!
                            </p>

                            <div class="bg-gray-900/50 rounded-xl p-8 border border-gray-700">
                                <h2 class="text-3xl font-bold mb-4">{{ $selectedQuiz->title }}</h2>
                                @if($selectedQuiz->description)
                                    <p class="text-gray-400 mb-6">{{ $selectedQuiz->description }}</p>
                                @endif

                                <div class="grid grid-cols-3 gap-4 mb-8">
                                    <div class="bg-gray-800/50 rounded-lg p-4 text-center border border-gray-700">
                                        <div class="text-2xl font-bold text-purple-400">{{ $selectedQuiz->questions->count() }}</div>
                                        <div class="text-sm text-gray-400 mt-1">Questions</div>
                                    </div>
                                    @if($selectedQuiz->time_limit)
                                        <div class="bg-gray-800/50 rounded-lg p-4 text-center border border-gray-700">
                                            <div class="text-2xl font-bold text-blue-400">{{ $selectedQuiz->time_limit }}</div>
                                            <div class="text-sm text-gray-400 mt-1">Minutes</div>
                                        </div>
                                    @endif
                                    <div class="bg-gray-800/50 rounded-lg p-4 text-center border border-gray-700">
                                        <div class="text-2xl font-bold text-green-400">{{ $selectedQuiz->passing_score }}%</div>
                                        <div class="text-sm text-gray-400 mt-1">Passing</div>
                                    </div>
                                </div>

                                <div class="flex gap-4">
                                    <button wire:click="startQuiz"
                                            class="flex-1 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-all transform hover:scale-105 shadow-lg">
                                        Start Quiz
                                    </button>
                                    <button wire:click="resetQuizState"
                                            class="px-6 py-3 bg-gray-700 hover:bg-gray-600 text-white font-semibold rounded-lg transition-colors">
                                        Back
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Quiz in Progress --}}
                    @if($quizStarted && $selectedQuiz && $currentQuestion && !$quizCompleted)
                        <div class="bg-gray-900/50 rounded-xl p-8 border border-gray-700">
                            {{-- Score and Progress Header --}}
                            <div class="flex justify-between items-center mb-6">
                                <div>
                                    <div class="text-sm text-gray-400 mb-1">Score</div>
                                    <div class="text-2xl font-bold text-blue-400">{{ $currentScore }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm text-gray-400 mb-1">Question</div>
                                    <div class="text-2xl font-bold">
                                        {{ $currentQuestionIndex + 1 }} of {{ $selectedQuiz->questions->count() }}
                                    </div>
                                </div>
                                @if($timeRemaining)
                                    <div class="text-right">
                                        <div class="text-sm text-gray-400 mb-1">Time</div>
                                        <div class="text-2xl font-bold text-yellow-400"
                                             x-data="{ time: @entangle('timeRemaining') }"
                                             x-init="setInterval(() => { if(time > 0) time--; else $wire.completeQuiz(); }, 1000)">
                                            <span x-text="Math.floor(time / 60) + ':' + String(time % 60).padStart(2, '0')"></span>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- Progress Bar --}}
                            <div class="mb-8">
                                <div class="w-full bg-gray-700 rounded-full h-2 overflow-hidden">
                                    <div class="bg-gradient-to-r from-purple-600 to-blue-600 h-2 rounded-full transition-all duration-300"
                                         style="width: {{ (($currentQuestionIndex + 1) / $selectedQuiz->questions->count()) * 100 }}%"></div>
                                </div>
                            </div>

                            {{-- Question --}}
                            <div class="mb-8">
                                <div class="flex items-center gap-3 mb-6">
                                    <select class="bg-gray-800 border border-gray-600 text-white rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                        <option>Medium</option>
                                        <option>Easy</option>
                                        <option>Hard</option>
                                    </select>
                                    <select class="bg-gray-800 border border-gray-600 text-white rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                        <option>General Knowledge</option>
                                    </select>
                                </div>

                                <h3 class="text-2xl font-bold mb-6 text-gray-100">
                                    {{ $currentQuestion->question_text }}
                                </h3>

                                {{-- Multiple Choice Options --}}
                                @if($currentQuestion->type === 'multiple_choice')
                                    <div class="space-y-3">
                                        @foreach($currentQuestion->options as $index => $option)
                                            @php
                                                $letter = chr(65 + $index); // A, B, C, D
                                                $isSelected = in_array($option->id, $answers[$currentQuestionIndex] ?? []);
                                            @endphp
                                            <label class="block cursor-pointer">
                                                <input type="checkbox"
                                                       wire:model.live="answers.{{ $currentQuestionIndex }}"
                                                       value="{{ $option->id }}"
                                                       class="hidden">
                                                <div class="bg-gray-800/50 hover:bg-gray-700 border-2 rounded-xl p-4 transition-all {{ $isSelected ? 'border-purple-500 bg-purple-500/20' : 'border-gray-600' }}">
                                                    <div class="flex items-center">
                                                        <span class="font-bold text-lg mr-4 text-purple-400">{{ $letter }}.</span>
                                                        <span class="text-gray-200 flex-1">{{ $option->option_text }}</span>
                                                    </div>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                @endif

                                {{-- True/False Options --}}
                                @if($currentQuestion->type === 'true_false')
                                    <div class="space-y-3">
                                        @foreach($currentQuestion->options as $index => $option)
                                            @php
                                                $letter = chr(65 + $index);
                                                $isSelected = ($answers[$currentQuestionIndex] ?? null) == $option->id;
                                            @endphp
                                            <label class="block cursor-pointer">
                                                <input type="radio"
                                                       wire:model.live="answers.{{ $currentQuestionIndex }}"
                                                       value="{{ $option->id }}"
                                                       class="hidden">
                                                <div class="bg-gray-800/50 hover:bg-gray-700 border-2 rounded-xl p-4 transition-all {{ $isSelected ? 'border-purple-500 bg-purple-500/20' : 'border-gray-600' }}">
                                                    <div class="flex items-center">
                                                        <span class="font-bold text-lg mr-4 text-purple-400">{{ $letter }}.</span>
                                                        <span class="text-gray-200 flex-1">{{ $option->option_text }}</span>
                                                    </div>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                @endif

                                {{-- Short Answer --}}
                                @if($currentQuestion->type === 'short_answer')
                                    <div>
                                        <input type="text"
                                               wire:model.live="answers.{{ $currentQuestionIndex }}"
                                               class="w-full bg-gray-800 border-2 border-gray-600 rounded-xl px-6 py-4 text-white text-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                                               placeholder="Enter your answer">
                                    </div>
                                @endif
                            </div>

                            {{-- AI Explanation --}}
                            @if(isset($showExplanation[$currentQuestionIndex]) && $showExplanation[$currentQuestionIndex] && $currentQuestion->explanation)
                                <div class="mb-6 p-4 bg-blue-500/20 border-l-4 border-blue-500 rounded-lg">
                                    <p class="text-sm font-semibold text-blue-400 mb-2">💡 AI Explanation:</p>
                                    <p class="text-blue-200">{{ $currentQuestion->explanation }}</p>
                                </div>
                            @endif

                            {{-- Navigation Buttons --}}
                            <div class="flex justify-between gap-4">
                                <button wire:click="previousQuestion"
                                        wire:disabled="{{ $currentQuestionIndex === 0 }}"
                                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 text-white font-semibold rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                    Previous
                                </button>

                                <div class="flex gap-3">
                                    <button wire:click="submitAnswer"
                                            class="px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all transform hover:scale-105">
                                        Submit Answer
                                    </button>
                                    @if($currentQuestionIndex < $selectedQuiz->questions->count() - 1)
                                        <button wire:click="nextQuestion"
                                                class="px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-semibold rounded-lg transition-all transform hover:scale-105">
                                            Next Question
                                        </button>
                                    @else
                                        <button wire:click="completeQuiz"
                                                class="px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-semibold rounded-lg transition-all transform hover:scale-105">
                                            Finish Quiz
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Quiz Results --}}
                    @if($quizCompleted && $showResults)
                        <div class="bg-gray-900/50 rounded-xl p-8 border border-gray-700 text-center">
                            @if($passed)
                                <div class="text-7xl mb-6">🎉</div>
                                <h2 class="text-4xl font-bold text-green-400 mb-4">Congratulations!</h2>
                                <p class="text-gray-300 text-lg mb-8">You passed the quiz!</p>
                            @else
                                <div class="text-7xl mb-6">📚</div>
                                <h2 class="text-4xl font-bold text-orange-400 mb-4">Keep Practicing!</h2>
                                <p class="text-gray-300 text-lg mb-8">You didn't pass this time, but you can try again!</p>
                            @endif

                            <div class="bg-gray-800/50 rounded-xl p-8 mb-6 inline-block border border-gray-700">
                                <div class="text-5xl font-bold text-blue-400 mb-2">{{ number_format($finalScore, 1) }}%</div>
                                <div class="text-gray-400">Your Score</div>
                            </div>

                            <p class="text-gray-400 mb-8">
                                Passing Score: <span class="font-semibold text-white">{{ $selectedQuiz->passing_score }}%</span>
                            </p>

                            <button wire:click="resetQuizState"
                                    class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-semibold py-3 px-8 rounded-lg transition-all transform hover:scale-105 shadow-lg">
                                Take Another Quiz
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Game Statistics --}}
                @if($selectedQuiz)
                    <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700/50 shadow-2xl">
                        <div class="flex items-center gap-3 mb-6">
                            <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <h3 class="text-xl font-bold">Game Statistics</h3>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <div class="text-sm text-gray-400 mb-1">Total Plays</div>
                                <div class="text-2xl font-bold text-white">{{ $this->statistics['totalPlays'] }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-400 mb-1">Game Type</div>
                                <div class="text-lg font-semibold text-gray-300">{{ $this->statistics['gameType'] }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-400 mb-1">AI Enabled</div>
                                <span class="inline-block px-3 py-1 bg-green-500/20 text-green-400 rounded-full text-sm font-semibold border border-green-500/30">
                                    Yes
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Recent Scores --}}
                    @if(count($this->recentScores) > 0)
                        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700/50 shadow-2xl">
                            <div class="flex items-center gap-3 mb-6">
                                <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                </svg>
                                <h3 class="text-xl font-bold">Recent Scores</h3>
                            </div>
                            <div class="space-y-4">
                                @foreach($this->recentScores as $score)
                                    <div class="flex items-center justify-between p-3 bg-gray-900/50 rounded-lg border border-gray-700">
                                        <div>
                                            <div class="font-semibold text-white">{{ $score['user'] }}</div>
                                            <div class="text-sm text-gray-400">{{ $score['date'] }}</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-xl font-bold text-blue-400">{{ number_format($score['score'], 0) }}</div>
                                            @if($score['passed'])
                                                <span class="text-xs text-green-400 font-semibold">WIN</span>
                                            @else
                                                <span class="text-xs text-red-400 font-semibold">LOSE</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
