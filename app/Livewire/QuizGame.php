<?php

namespace App\Livewire;

use Livewire\Component;
use QuizzTemplate\Quizz\Models\Quiz;
use QuizzTemplate\Quizz\Models\QuizAttempt;
use QuizzTemplate\Quizz\Models\Question;
use QuizzTemplate\Quizz\Models\Answer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizGame extends Component
{
    public ?Quiz $selectedQuiz = null;
    public ?QuizAttempt $currentAttempt = null;
    public array $quizzes = [];
    public int $currentQuestionIndex = 0;
    public array $answers = [];
    public array $showExplanation = [];
    public bool $quizStarted = false;
    public bool $quizCompleted = false;
    public ?float $finalScore = null;
    public bool $passed = false;
    public ?int $timeRemaining = null;
    public bool $showResults = false;

    public function mount(): void
    {
        $this->loadQuizzes();
    }

    public function getStatisticsProperty(): array
    {
        if (!$this->selectedQuiz) {
            return ['totalPlays' => 0, 'gameType' => 'Quiz', 'aiEnabled' => true];
        }

        return [
            'totalPlays' => QuizAttempt::where('quiz_id', $this->selectedQuiz->id)->count(),
            'gameType' => 'Quiz',
            'aiEnabled' => true,
        ];
    }

    public function getRecentScoresProperty(): array
    {
        if (!$this->selectedQuiz) {
            return [];
        }

        return QuizAttempt::where('quiz_id', $this->selectedQuiz->id)
            ->whereNotNull('completed_at')
            ->with('user')
            ->latest('completed_at')
            ->limit(5)
            ->get()
            ->map(fn ($attempt) => [
                'user' => $attempt->user?->name ?? 'Guest User',
                'score' => $attempt->score ?? 0,
                'passed' => $attempt->passed ?? false,
                'date' => $attempt->completed_at?->diffForHumans() ?? $attempt->created_at->diffForHumans(),
            ])
            ->toArray();
    }

    public function loadQuizzes(): void
    {
        $this->quizzes = Quiz::where('is_published', true)
            ->with('questions')
            ->get()
            ->filter(fn ($quiz) => $quiz->questions->count() > 0)
            ->map(fn ($quiz) => [
                'id' => $quiz->id,
                'title' => $quiz->title,
                'description' => $quiz->description,
                'questions' => $quiz->questions->toArray(),
                'time_limit' => $quiz->time_limit,
                'passing_score' => $quiz->passing_score,
            ])
            ->values()
            ->toArray();
    }

    public function selectQuiz(int $quizId): void
    {
        $this->selectedQuiz = Quiz::with(['questions.options'])->findOrFail($quizId);
        $this->resetQuizState();
    }

    public function startQuiz(): void
    {
        if (!$this->selectedQuiz) {
            return;
        }

        $user = Auth::user();

        // Check max attempts only for authenticated users
        if ($user && $this->selectedQuiz->max_attempts) {
            $attemptCount = QuizAttempt::where('quiz_id', $this->selectedQuiz->id)
                ->where('user_id', $user->id)
                ->count();

            if ($attemptCount >= $this->selectedQuiz->max_attempts) {
                $this->dispatch('quiz-error', message: 'Maximum attempts reached for this quiz.');
                return;
            }
        }

        // Create quiz attempt (guests can take quizzes with user_id = null)
        $this->currentAttempt = QuizAttempt::create([
            'quiz_id' => $this->selectedQuiz->id,
            'user_id' => $user?->id,
            'started_at' => now(),
        ]);

        $this->quizStarted = true;
        $this->currentQuestionIndex = 0;
        $this->answers = [];
        $this->showExplanation = [];
        $this->currentScore = 0;

        // Initialize time limit if set
        if ($this->selectedQuiz->time_limit) {
            $this->timeRemaining = $this->selectedQuiz->time_limit * 60; // Convert to seconds
        }
    }

    public function submitAnswer(): void
    {
        if (!$this->currentAttempt || !$this->selectedQuiz) {
            return;
        }

        $questions = $this->selectedQuiz->questions;
        $currentQuestion = $questions->get($this->currentQuestionIndex);

        if (!$currentQuestion) {
            return;
        }

        $answerText = $this->answers[$this->currentQuestionIndex] ?? '';
        $isCorrect = $this->checkAnswer($currentQuestion, $answerText);
        $pointsEarned = $isCorrect ? $currentQuestion->points : 0;

        // Save or update answer
        Answer::updateOrCreate(
            [
                'quiz_attempt_id' => $this->currentAttempt->id,
                'question_id' => $currentQuestion->id,
            ],
            [
                'answer_text' => is_array($answerText) ? json_encode($answerText) : (string) $answerText,
                'is_correct' => $isCorrect,
                'points_earned' => $pointsEarned,
            ]
        );

        // Update current score
        $this->updateCurrentScore();

        // Show explanation if available
        if ($currentQuestion->explanation) {
            $this->showExplanation[$this->currentQuestionIndex] = true;
        }
    }

    protected function updateCurrentScore(): void
    {
        if (!$this->currentAttempt) {
            return;
        }

        $totalPoints = $this->selectedQuiz->questions->sum('points');
        $earnedPoints = Answer::where('quiz_attempt_id', $this->currentAttempt->id)
            ->sum('points_earned');

        if ($totalPoints > 0) {
            $this->currentScore = (int) round(($earnedPoints / $totalPoints) * 100);
        }
    }

    public function nextQuestion(): void
    {
        $questionsCount = $this->selectedQuiz->questions->count();
        if ($this->currentQuestionIndex < $questionsCount - 1) {
            $this->currentQuestionIndex++;
        } else {
            $this->completeQuiz();
        }
    }

    public function previousQuestion(): void
    {
        if ($this->currentQuestionIndex > 0) {
            $this->currentQuestionIndex--;
        }
    }

    public function completeQuiz(): void
    {
        if (!$this->currentAttempt || !$this->selectedQuiz) {
            return;
        }

        // Calculate final score
        $totalPoints = $this->selectedQuiz->questions->sum('points');
        $earnedPoints = Answer::where('quiz_attempt_id', $this->currentAttempt->id)
            ->sum('points_earned');

        $this->finalScore = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100, 2) : 0;
        $this->passed = $this->finalScore >= $this->selectedQuiz->passing_score;

        // Update attempt
        $this->currentAttempt->update([
            'completed_at' => now(),
            'score' => $this->finalScore,
            'passed' => $this->passed,
        ]);

        $this->quizCompleted = true;
        $this->showResults = true;
    }

    protected function checkAnswer(Question $question, $answerText): bool
    {
        switch ($question->type) {
            case 'multiple_choice':
                $selectedOptionIds = is_array($answerText) ? $answerText : [$answerText];
                $correctOptions = $question->options()->where('is_correct', true)->pluck('id')->toArray();
                sort($selectedOptionIds);
                sort($correctOptions);
                return $selectedOptionIds === $correctOptions;

            case 'true_false':
                $correctAnswer = $question->options()->where('is_correct', true)->first();
                return $correctAnswer && $answerText == $correctAnswer->id;

            case 'short_answer':
                $correctAnswers = $question->options()->where('is_correct', true)
                    ->pluck('option_text')
                    ->map(fn ($text) => strtolower(trim($text)))
                    ->toArray();
                $userAnswer = strtolower(trim($answerText));
                return in_array($userAnswer, $correctAnswers);

            default:
                return false;
        }
    }

    public function resetQuizState(): void
    {
        $this->quizStarted = false;
        $this->quizCompleted = false;
        $this->currentQuestionIndex = 0;
        $this->answers = [];
        $this->showExplanation = [];
        $this->finalScore = null;
        $this->passed = false;
        $this->timeRemaining = null;
        $this->showResults = false;
        $this->currentAttempt = null;
        $this->currentScore = 0;
    }

    public function restartQuiz(): void
    {
        $this->resetQuizState();
    }

    public function render()
    {
        $currentQuestion = null;
        if ($this->selectedQuiz && $this->selectedQuiz->questions) {
            $currentQuestion = $this->selectedQuiz->questions->get($this->currentQuestionIndex);
        }

        return view('livewire.quiz-game', [
            'currentQuestion' => $currentQuestion,
        ]);
    }
}
