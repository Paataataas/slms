# SLMS - Student Learning Management System

A simple web application built with Laravel for managing student learning activities.

## Features

- **Dashboard** - overview of your stats and recent activity
- **Pomodoro Timer** - focus timer with break intervals
- **Attendance Tracker** - record and view your attendance per subject
- **Study Notes** - create, edit and organize your notes
- **Task Planner** - manage your to-do list with priorities and due dates

## Requirements

- PHP 8.1+
- Composer
- SQLite (or MySQL)

## Setup

1. Clone the repository
2. Run `composer install`
3. Copy `.env.example` to `.env`
4. Generate app key: `php artisan key:generate`
5. Run migrations: `php artisan migrate`
6. Start the server: `php artisan serve`

Then open `http://localhost:8000` in your browser.
