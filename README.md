# Poll App

Poll App is a simple polling application built with **Laravel 12** and **Livewire**. Users can create polls with multiple options and vote on them in real-time.

---

## Table of Contents

* [Features](#features)
* [Technologies](#technologies)
* [Database Schema](#database-schema)
* [Livewire Components](#livewire-components)
* [Setup Instructions](#setup-instructions)
* [Usage](#usage)
* [License](#license)

---

## Features

* Create polls with multiple options.
* Add or remove options dynamically.
* Real-time poll updates using Livewire events.
* Vote for poll options and see vote counts instantly.

---

## Technologies

* PHP 8.x
* Laravel 12
* Livewire
* Blade Templates
* MySQL

---

## Database Schema

The app uses three main tables:

### Polls

| Column     | Type      |
| ---------- | --------- |
| id         | bigint    |
| title      | string    |
| created_at | timestamp |
| updated_at | timestamp |

### Options

| Column     | Type                    |
| ---------- | ----------------------- |
| id         | bigint                  |
| name       | string                  |
| poll_id    | foreign key → polls(id) |
| created_at | timestamp               |
| updated_at | timestamp               |

### Votes

| Column     | Type                      |
| ---------- | ------------------------- |
| id         | bigint                    |
| option_id  | foreign key → options(id) |
| created_at | timestamp                 |
| updated_at | timestamp                 |

**Relationships:**

* `Poll` has many `Options`.
* `Option` belongs to a `Poll` and has many `Votes`.

---

## Livewire Components

### 1. `CreatePoll`

**Purpose:** Allows users to create a new poll with options.

**Features:**

* Add new options dynamically.
* Remove options.
* Validate title and option lengths.
* Dispatch `pollCreated` event after creation.

**Blade Example:**

```blade
<form wire:submit="storePoll">
    <input wire:model.live.debounce.500ms="title" type="text" placeholder="Poll title">
    <button wire:click="createOption">Add Option</button>
    @foreach ($options as $index => $option)
        <input wire:model.live="options.{{$index}}" type="text" placeholder="Option name">
        <button wire:click="removeOption({{$index}})">Remove</button>
    @endforeach
    <button type="submit">Create Poll</button>
</form>
```

### 2. `ShowPoll`

**Purpose:** Displays all polls and their options, allows voting.

**Features:**

* Display all polls with options.
* Show current vote count.
* Vote on an option.
* Listens to `pollCreated` event to update automatically.

**Blade Example:**

```blade
@forelse($polls as $poll)
    <h1>{{$poll->title}}</h1>
    @foreach ($poll->options as $option)
        <span>{{$option->name}} ({{$option->votes->count()}})</span>
        <button wire:click="voteOption({{$option->id}})">Vote</button>
    @endforeach
@empty
    <p>No polls to show</p>
@endforelse
```

---

## Setup Instructions

1. Clone the repository:

```bash
git clone <repository-url>
```

2. Navigate to the project directory:

```bash
cd poll-app
```

3. Install dependencies:

```bash
composer install
npm install
```

4. Copy the `.env` file and configure database:

```bash
cp .env.example .env
```

5. Generate application key:

```bash
php artisan key:generate
```

6. Run migrations:

```bash
php artisan migrate
```

7. Compile assets:

```bash
npm run dev
```

8. Start the Laravel development server:

```bash
php artisan serve
```

---

## Usage

* Navigate to `http://localhost:8000`.
* Create a new poll using the form.
* Add multiple options dynamically.
* Click "Create Poll" to save.
* Vote on options in the "Active Polls" section.
* Vote counts update automatically without page reload.

---

## License

This project is open-source and available under the [MIT License](LICENSE).
