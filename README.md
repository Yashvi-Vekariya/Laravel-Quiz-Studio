# Laravel Quiz Studio

Advanced Laravel quiz system built for the Wozku evaluation assignment.

## Features

- Dashboard with quiz, question, attempt, and average-score metrics
- Quiz CRUD with publish/draft control
- Dynamic question builder
- Five required question types:
  - Binary
  - Single Choice
  - Multiple Choice
  - Number Input
  - Text Input
- Question image upload through Laravel storage
- Option image upload for text-only, image-only, or mixed text/image options
- Video URL support with iframe display
- Attempt flow with participant name, answer capture, and result page
- Extensible evaluator architecture using Factory + Strategy patterns
- Seeder with sample quiz covering all five question types
- Feature test for scoring logic

## Setup

Install dependencies in your Laravel app:

```bash
composer install
php artisan key:generate
```

Use SQLite or configure MySQL in `.env`.

For SQLite:

```bash
New-Item database/database.sqlite -ItemType File
```

Then run:

```bash
php artisan storage:link
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

## Important Integration Note

If you already created basic migrations like `create_quizzes.php`, `create_questions.php`, `create_options.php`, `create_attempts.php`, or `create_answers.php`, remove those old custom migration files before copying this project overlay. This project includes properly ordered Laravel migration files.

## Adding A New Question Type

1. Add a new case in `app/Enums/QuestionType.php`
2. Create a new evaluator class in `app/Evaluators`
3. Register it in `app/Factories/QuestionEvaluatorFactory.php`
4. Add the frontend input rendering in `resources/views/attempts/start.blade.php`

The controller and service layer do not need scoring logic changes.

## Estimated Timeline

Estimated effort: 1 to 2 days.

- 2 to 3 hours: database design, models, and relationships
- 3 to 4 hours: quiz and dynamic question builder UI
- 2 to 3 hours: evaluator architecture and scoring logic
- 1 to 2 hours: media support and result review flow
- 1 to 2 hours: testing, documentation, and final cleanup

This estimate is based on implementing a Laravel-native solution with Blade, SQLite/MySQL-compatible migrations, and reusable scoring architecture instead of hardcoded controller logic.




# Laravel Quiz Studio

Laravel Quiz Studio is a dynamic quiz system built for the Wozku evaluation assignment. It supports multiple question types, media-based questions, quiz attempts, automatic evaluation, and an extensible scoring architecture.


## Objective

The objective of this project is to build a flexible Laravel-based quiz system that supports:

- Multiple question types
- Question and option media
- Quiz attempts
- Automatic scoring
- Clean data modeling
- Extensible evaluation logic
- Structured documentation

This implementation follows Laravel MVC conventions and separates evaluation logic from controllers using a service layer, factory pattern, and strategy pattern.

## Tech Stack

- Laravel 12
- PHP 8.2+
- SQLite by default
- MySQL compatible
- Blade templates
- Vanilla JavaScript
- Local Laravel storage for media uploads
- PHPUnit for testing

## Features

### Dashboard

- Total quizzes count
- Total questions count
- Total attempts count
- Average score display
- Recent attempts list
- Quiz management section

### Quiz Management

- Create quiz with title and description
- Edit quiz
- Publish or keep quiz as draft
- View quiz details
- View quiz questions
- View quiz attempts

### Supported Question Types

The system supports all required question types:

1. Binary  
   Example: True/False or Yes/No

2. Single Choice  
   One correct answer from multiple options

3. Multiple Choice  
   Multiple correct answers from available options

4. Number Input  
   User enters a numeric answer

5. Text Input  
   User enters a text answer

### Question Editor

The question builder supports:

- Question text
- HTML/rich text content
- Marks per question
- Question image upload
- Video URL support
- Dynamic option creation
- Correct option selection
- Text-based options
- Image-based options
- Mixed text and image options

### Media Support

Media is handled using Laravel local storage.

Supported media features:

- Question image upload
- Option image upload
- Video URL embedding
- Public storage access using `php artisan storage:link`

### Quiz Attempt Flow

Users can:

- Open a published quiz
- Enter participant name
- Answer all available question types
- Submit the quiz
- View score immediately after submission
- Review per-question result breakdown

### Evaluation Logic

Each question has marks. The system calculates:

- Marks awarded per question
- Total quiz marks
- Final score
- Percentage score
- Correct/incorrect answer breakdown

## Database Structure

The project uses the following main tables:

### quizzes

Stores quiz information.

Important fields:

- `id`
- `title`
- `description`
- `is_published`
- `created_at`
- `updated_at`

### questions

Stores quiz questions.

Important fields:

- `id`
- `quiz_id`
- `question_text`
- `type`
- `marks`
- `position`
- `image_path`
- `video_url`
- `correct_answer`
- `created_at`
- `updated_at`

### options

Stores answer options for binary, single choice, and multiple choice questions.

Important fields:

- `id`
- `question_id`
- `option_text`
- `image_path`
- `is_correct`
- `position`
- `created_at`
- `updated_at`

### attempts

Stores quiz attempt records.

Important fields:

- `id`
- `quiz_id`
- `participant_name`
- `score`
- `total_marks`
- `submitted_at`
- `created_at`
- `updated_at`

### answers

Stores submitted answers for each attempt.

Important fields:

- `id`
- `attempt_id`
- `question_id`
- `answer`
- `is_correct`
- `marks_awarded`
- `created_at`
- `updated_at`

## Installation

Clone or extract the project.

Go to the project directory:

```bash
cd laravel_quiz_full_submission_FIXED

