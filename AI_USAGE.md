# AI Usage

## Overview

AI was used as an engineering assistant during the planning, implementation, review, and documentation stages of this Laravel quiz system.

The project was not treated as a direct copy-paste output. AI was used to speed up architecture planning, boilerplate generation, requirement checking, and documentation drafting. The implementation was reviewed, corrected, tested, and adjusted to match the assignment requirements.

## Purpose Of Using AI

AI was used to support the following areas:

- Understanding the assignment requirements
- Breaking the system into modules
- Planning the Laravel MVC structure
- Designing an extensible evaluation architecture
- Generating repetitive Laravel boilerplate
- Improving code organization
- Reviewing missing requirements
- Creating documentation drafts
- Preparing setup and testing instructions

## How AI Helped

AI helped in the following ways:

### 1. Requirement Analysis

AI was used to analyze the assignment requirements and identify the major features needed in the project.

Key requirements identified:

- Laravel-based implementation
- Quiz creation
- Multiple question types
- Media support
- Quiz attempt flow
- Automatic evaluation
- Extensible scoring logic
- README documentation
- Architecture documentation
- AI usage documentation

### 2. Architecture Planning

AI helped plan a clean architecture using:

- Laravel MVC
- Service Layer
- Factory Pattern
- Strategy Pattern
- Enum-based question type management

This helped avoid hardcoded scoring logic inside controllers.

### 3. Boilerplate Generation

AI helped generate repetitive Laravel files such as:

- Models
- Controllers
- Migrations
- Blade views
- Evaluator classes
- Factory class
- Service class
- Seeder
- Test file

### 4. Frontend Structure

AI helped improve the Blade frontend into a dashboard-style interface with:

- Sidebar layout
- Dashboard metrics
- Quiz list
- Dynamic question builder
- Attempt page
- Result page
- Responsive styling

### 5. Requirement Review

AI was used to compare the implementation against the assignment PDF and identify missing pieces.

Important corrections made after review:

- Added option image support
- Added timeline estimate
- Improved AI usage documentation
- Added evaluation tests
- Improved architecture explanation

### 6. Debugging Support

AI helped identify and fix setup/runtime issues such as:

- Missing Laravel `artisan` file when using an incomplete folder
- Incorrect migration file naming
- Missing `questions` table during seeding
- Missing or non-writable `bootstrap/cache` directory
- Default Laravel test failing due to missing test database migrations

## Example Prompts Used

The following are representative prompts used during development:

```text
Build a Laravel quiz system that supports binary, single choice, multiple choice, number input, and text input questions.
