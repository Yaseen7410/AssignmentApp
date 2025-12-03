<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Questionnaire;
use App\Models\Question;
use App\Models\Option;
use App\Models\Attempt;
use App\Models\Answer;

class QuestionnaireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 3 questionnaires
        Questionnaire::factory(3)->create()->each(function ($questionnaire) {
            // For each questionnaire, create 5 questions
            $questions = Question::factory(5)->create(['questionnaire_id' => $questionnaire->id]);

            $questions->each(function ($question) {
                // For each question, create 4 options, one correct
                Option::factory(3)->create(['question_id' => $question->id, 'is_correct' => false]);
                Option::factory(1)->create(['question_id' => $question->id, 'is_correct' => true]);
            });

            // Create 10 attempts per questionnaire
            Attempt::factory(10)->create(['questionnaire_id' => $questionnaire->id])->each(function ($attempt) use ($questions) {

                $questions->each(function ($question) use ($attempt) {
                    // Pick a random option for this question as selected answer
                    $options = $question->options;
                    $selectedOption = $options->random();
                    Answer::factory()->create([
                        'attempt_id' => $attempt->id,
                        'question_id' => $question->id,
                        'selected_option_id' => $selectedOption->id,
                        'is_correct' => $selectedOption->is_correct,
                    ]);
                });
            });
        });
    }
}
