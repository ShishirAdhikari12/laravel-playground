# 30-Day Laravel Learning Roadmap (testlearn)

**Goal:** Learn the fundamentals of Service Container, Dependency
Injection (DI), Policies, Gates, API Resources, Caching, Queues,
Testing, and AI Integration while preparing for exams.

**Time:** 1 hour/day

## Daily Routine

-   **10 min** --- Read Laravel documentation or watch a short tutorial.
-   **45 min** --- Implement the concept in the `testlearn` repository.
-   **5 min** --- Commit your progress with a meaningful message.

------------------------------------------------------------------------

# Week 1 --- Service Container & Dependency Injection

## Day 1

-   What is Dependency Injection?
-   Constructor Injection
-   Avoid using `new` directly in controllers

Commit:

``` text
feat: learn constructor dependency injection
```

## Day 2

-   Method Injection
-   Route Dependency Injection

Commit:

``` text
feat: explore method injection
```

## Day 3

-   Service Container basics
-   `app()`
-   Automatic Resolution

Commit:

``` text
feat: explore service container resolution
```

## Day 4

-   `bind()`
-   `singleton()`
-   Interface binding

Commit:

``` text
feat: bind interface to implementation
```

## Day 5

Create: - UserRepository - ProductRepository

Inject them into services.

## Day 6

Create: - ProductService

Inject repositories using DI.

## Day 7

Review and refactor everything from Week 1.

------------------------------------------------------------------------

# Week 2 --- Policies, Gates & API Resources

## Day 8

Create `PostPolicy`.

Only the owner can edit.

## Day 9

Expand Policy: - View - Delete

## Day 10

Learn Gates.

Create one Gate.

Compare Gate vs Policy.

## Day 11

Create: - Admin Gate - Multiple Gates

## Day 12

Create: - `UserResource`

## Day 13

Learn: - Resource Collections

## Day 14

Create:

`GET /api/users`

Return data using API Resources.

------------------------------------------------------------------------

# Week 3 --- Caching & Queues

## Day 15

Learn: - `Cache::put()` - `Cache::get()`

## Day 16

Learn: - `remember()` - `rememberForever()`

## Day 17

Learn: - `forget()` - `flush()`

## Day 18

Queues - Sync vs Queue - Create first Job

## Day 19

Dispatch Jobs

``` php
dispatch(...)
```

## Day 20

Queue Worker - Failed Jobs - Retry Jobs

## Day 21

Review Create a queued fake email/logging example.

------------------------------------------------------------------------

# Week 4 --- Testing & AI Integration

## Day 22

-   PHPUnit vs Pest
-   Run first test

## Day 23

Feature Test

Verify:

`GET /` returns HTTP 200.

## Day 24

Authentication Tests

## Day 25

Database Testing - Factories - Seeders

## Day 26

-   Mocking
-   Queue Fake
-   Mail Fake

## Day 27

Learn AI concepts: - Prompt - System Prompt - Temperature - Tokens -
Streaming

(No API key required.)

## Day 28

Create:

-   `AIService`
-   `AIProvider` interface

Return fake responses.

## Day 29

(Optional)

Connect to an AI API if available.

## Day 30

Review everything. Refactor. Update README.

Create a Git tag:

``` text
v1.0-learning-complete
```

------------------------------------------------------------------------

# Suggested Folder Structure

``` text
testlearn/
├── app/
├── routes/
├── tests/
└── notes/
    ├── day01.md
    ├── day02.md
    ├── ...
```

Each note can include: - What I learned - Commands used - Questions I
still have - Useful documentation links

------------------------------------------------------------------------

# Example Commit Messages

``` text
feat: learn constructor dependency injection
feat: bind repository interface
feat: add post policy
feat: implement admin gate
feat: create user api resource
feat: cache product queries
feat: dispatch welcome email job
test: add feature test for login
refactor: extract ai service interface
docs: summarize queue concepts
```

------------------------------------------------------------------------

# After the 30 Days

Apply these concepts to your main portfolio projects:

-   **KinmelHub** → Policies, Queues, Caching, Testing
-   **MediumClone** → API Resources, Policies, Queues
-   **MIS Inventory** → Caching, Testing, Service Layer

The playground is for learning. Your portfolio projects are where you
demonstrate those skills.
