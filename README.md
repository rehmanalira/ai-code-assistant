# AI Code Assistant

A full-stack AI-powered code analysis tool built with **Laravel + Vue 3 + OpenRouter AI**.
Users paste code and receive AI-generated analysis, explanations and improvement suggestions
through a clean Vue.js interface backed by a Laravel REST API.

## Features

- Paste code in multiple languages and get instant AI analysis
- Explanation, bug spotting and improvement suggestions powered by LLM APIs
- Laravel REST API with validation, error handling and rate-limit awareness
- Vue 3 frontend with reactive, component-based UI

## Tech stack

- **Backend:** PHP 8, Laravel, REST API design
- **Frontend:** Vue 3, JavaScript
- **AI:** OpenRouter API (LLM integration)
- **Database:** MySQL
- **DevOps:** Docker, GitHub Actions CI

## Architecture

```
Vue 3 frontend  ->  Laravel REST API  ->  OpenRouter AI API
                          |
                        MySQL
```

## Setup

```bash
git clone https://github.com/rehmanalira/ai-code-assistant.git
cd ai-code-assistant
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
php artisan serve
```

Add your `OPENROUTER_API_KEY` to `.env`.

### With Docker

```bash
docker compose up -d
```

## Author

Muhammad Abdur Rehman — Full Stack Developer (PHP/Laravel/Vue.js/React.js/TypeScript)
[LinkedIn](https://www.linkedin.com/in/rehmanalira) · [GitHub](https://github.com/rehmanalira)
