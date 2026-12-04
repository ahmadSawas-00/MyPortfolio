<div align="center">

# Ahmad Sawas — Backend Engineer Portfolio & API Console

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?style=for-the-badge&logo=docker&logoColor=white)](https://www.docker.com/)
[![Gemini AI](https://img.shields.io/badge/Google_Gemini-AI_Powered-8E75B2?style=for-the-badge&logo=google&logoColor=white)](https://ai.google.dev/)

**An engineering-focused, multilingual developer portfolio built with Laravel, featuring automated GitHub repository synchronization, AI-driven architectural case studies, and a live interactive API sandbox.**

[Live Demo](https://ahmad-sawas.onrender.com) • [API Documentation](/docs) • [LinkedIn](https://www.linkedin.com/in/ahmad-sawas-168129454) • [GitHub](https://github.com/ahmadSawas-00)

</div>

---

## Overview

Instead of relying on static frontend templates, this portfolio is engineered as a **live backend console**. It dynamically ingests repositories from GitHub via custom Artisan commands, enriches them with structured architectural case studies (Technical Challenge & Solution) using Google Gemini AI, and exposes RESTful endpoints with real-time latency benchmarking directly from the UI.

---

## Core Engineering Features

- **Automated GitHub Sync Pipeline:** Custom Artisan command (`portfolio:sync-github`) that fetches repositories, extracts tech stacks/topics, and dispatches background jobs to analyze README files.
- **AI-Enriched Case Studies:** Asynchronous queue jobs (`AnalyzeProjectWithAI`) powered by Gemini API to generate multilingual technical challenges and architectural solutions across **5 languages** (`EN`, `AR`, `TR`, `DE`, `PT`).
- **Dynamic Multi-Language Engine:** Full localization support (`SetLocale` middleware + JSON translation dictionaries + database-level multilingual fallback logic) with automatic `LTR` / `RTL` layout switching.
- **Interactive Live API Sandbox:** Built-in terminal console on the homepage allowing recruiters and Tech Leads to execute real-time `GET` requests (`/api/v1/profile`, `/api/v1/benchmark`) and inspect JSON payloads, memory usage, and query execution times in milliseconds.
- **Automated API Documentation:** Interactive OpenAPI/Swagger documentation generated automatically via **Scribe** at `/docs`.
- **Containerized Production Deployment:** Configured with a multi-step `Dockerfile` and entrypoint script for zero-downtime deployment on cloud platforms like Render.

---

## Tech Stack

| Layer | Technologies |
| :--- | :--- |
| **Backend & Architecture** | PHP 8.3+, Laravel 13, RESTful APIs, Eloquent ORM, Queues & Jobs, Custom Artisan Commands |
| **Database** | MySQL, SQLite (Production Container), UUID Primary Keys, JSON Multilingual Columns |
| **AI & Integrations** | Google Gemini API, GitHub REST API v3 |
| **Frontend & UI** | Blade Templates, Tailwind CSS, Vanilla JavaScript (Fetch API) |
| **DevOps & Docs** | Docker, Apache, Scribe API Docs, Git & GitHub |

---

## System Architecture

```text
┌───────────────────┐     Artisan Sync      ┌──────────────────────────┐
│   GitHub API v3   │ ────────────────────► │  SyncGithubProjects      │
└───────────────────┘                       └────────────┬─────────────┘
                                                         │ Dispatches Job
                                                         ▼
┌───────────────────┐     JSON Case Study   ┌──────────────────────────┐
│ Google Gemini API │ ◄───────────────────► │  AnalyzeProjectWithAI    │
└───────────────────┘                       └────────────┬─────────────┘
                                                         │ Persists (5 Langs)
                                                         ▼
┌───────────────────┐     Eager Loading     ┌──────────────────────────┐
│  Blade Console &  │ ◄──────────────────── │  Database (UUID + JSON)  │
│  Live API Sandbox │                       └──────────────────────────┘
└───────────────────┘
```

---

## Local Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/ahmadSawas-00/portfolio-laravel.git
   cd portfolio-laravel
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Configure environment variables:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your database credentials and add your Gemini API key:
   ```env
   GEMINI_API_KEY=your_gemini_api_key_here
   QUEUE_CONNECTION=sync
   ```

4. **Run database migrations & seed core CV projects:**
   ```bash
   php artisan migrate
   php artisan db:seed --class=CvProjectsSeeder
   ```

5. **Sync your GitHub repositories & generate API docs:**
   ```bash
   php artisan portfolio:sync-github ahmadSawas-00
   php artisan scribe:generate
   ```

6. **Start the local development server:**
   ```bash
   php artisan serve
   ```

---

## API Endpoints Overview

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/api/v1/profile` | Returns structured engineer profile, tech stack, and competitive programming achievements. |
| `GET` | `/api/v1/benchmark` | Executes an Eager Loading database query test and returns latency (`ms`) and memory metrics. |
| `GET` | `/api/v1/projects` | Lists featured projects localized according to the active session locale. |
| `GET` | `/docs` | Interactive Scribe API documentation portal. |

---

## Author

**Ahmad Sawas** — *Backend Developer | Computer Science (5th Year)*  
- **Competitive Programming:** ICPC 2025 Honorable Mention • 200+ Algorithmic Problems Solved (Codeforces & LeetCode)  
- **LinkedIn:** [linkedin.com/in/ahmad-sawas-168129454](https://www.linkedin.com/in/ahmad-sawas-168129454)  
- **GitHub:** [github.com/ahmadSawas-00](https://github.com/ahmadSawas-00)  
- **Email:** itahmadsawas@gmail.com