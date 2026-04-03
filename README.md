# FitTrack

FitTrack is a PHP MVC web application for planning workouts, following trainer-created workout plans, and tracking fitness progress over time.

This project was built for the Web Development 1 end assignment and follows the approved proposal for an authentic use case: helping gym users track workouts and helping an admin or trainer manage exercises and plans.

## Project Summary

### Main user features

- Register, log in, and log out with session-based authentication
- Browse available workout plans
- Select an active workout plan
- See the exercises included in each workout plan
- Log workouts with date, exercise, sets, reps, and weight
- View recent workout history
- View dashboard statistics such as:
  - total workouts
  - workouts this week
  - total weight lifted
  - weekly activity chart

### Admin features

- Manage exercises with create, read, update, and delete operations
- Manage workout plans with create, read, update, and delete operations
- Add exercises to workout plans
- Review users and their total number of workouts in the admin dashboard

## Technologies Used

- PHP 8
- MariaDB
- PDO with prepared statements
- FastRoute for routing
- Bootstrap 5 for styling and responsive layout
- JavaScript `fetch()` for live dashboard updates
- Docker / Docker Compose for local development

## Architecture

The application follows an MVC-style structure with service and repository layers.

### Controllers

Controllers receive the request, enforce authorization, call services, and select views.

Important files:

- `app/src/Controllers/AuthController.php`
- `app/src/Controllers/DashboardController.php`
- `app/src/Controllers/ExerciseController.php`
- `app/src/Controllers/WorkoutController.php`
- `app/src/Controllers/WorkoutPlanController.php`
- `app/src/Controllers/UserWorkoutController.php`
- `app/src/Controllers/AdminController.php`
- `app/src/Controllers/ApiController.php`

### Services

Services contain business logic and validation instead of putting that logic in controllers or views.

Important files:

- `app/src/Services/UserService.php`
- `app/src/Services/ExerciseService.php`
- `app/src/Services/WorkoutPlanService.php`
- `app/src/Services/WorkoutService.php`

Examples:

- `UserService` validates registration input, hashes passwords, and manages login sessions
- `WorkoutPlanService` validates plan data and enriches plans with their exercises
- `WorkoutService` validates workout logging input and calculates dashboard statistics

### Repositories

Repositories are responsible for data access and database queries.

Important files:

- `app/src/Repositories/UserRepository.php`
- `app/src/Repositories/ExerciseRepository.php`
- `app/src/Repositories/WorkoutPlanRepository.php`
- `app/src/Repositories/WorkoutRepository.php`
- `app/src/Repositories/WorkoutEntryRepository.php`
- `app/src/Repositories/UserWorkoutPlanRepository.php`

All repositories use prepared statements for database safety.

### Models

Models represent application data structures.

Important files:

- `app/src/Models/User.php`
- `app/src/Models/Exercise.php`
- `app/src/Models/WorkoutPlan.php`

### Views

Views are responsible for HTML output and escaping output with `htmlspecialchars()`.

Important files:

- `app/src/Views/layouts/header.php`
- `app/src/Views/layouts/footer.php`
- `app/src/Views/dashboard/index.php`
- `app/src/Views/workouts/create.php`
- `app/src/Views/user-workouts/index.php`
- `app/src/Views/admin/index.php`

## Routing

Routing is defined in:

- `app/public/index.php`

Examples of routed areas:

- authentication routes
- dashboard route
- admin exercise routes
- admin workout-plan routes
- user workout-plan routes
- API routes

## Security

The project includes multiple security measures required by the rubric.

### SQL injection protection

All database writes and most reads use prepared statements with parameter binding.

Examples:

- `app/src/Repositories/UserRepository.php`
- `app/src/Repositories/ExerciseRepository.php`
- `app/src/Repositories/WorkoutPlanRepository.php`
- `app/src/Repositories/WorkoutRepository.php`
- `app/src/Repositories/UserWorkoutPlanRepository.php`

### Password security

Passwords are never stored in plain text.

Implementation:

- Password hashing: `app/src/Services/UserService.php`
- Password verification: `app/src/Services/UserService.php`

### Authentication and authorization

Session-based authentication and role-based authorization are implemented.

Implementation:

- Session start and route dispatch: `app/public/index.php`
- Auth helper: `app/src/Framework/Auth.php`
- Admin-only protection:
  - `app/src/Controllers/AdminController.php`
  - `app/src/Controllers/ExerciseController.php`
  - `app/src/Controllers/WorkoutPlanController.php`

### XSS protection

Input is stored as plain validated data in the service layer. Output is escaped in the views when rendered in the browser.

Examples:

- `app/src/Views/plans/index.php`
- `app/src/Views/user-workouts/index.php`
- `app/src/Views/dashboard/index.php`
- `app/src/Views/exercises/index.php`

### Server-side validation

Validation is handled in service classes.

Examples:

- `UserService` validates required fields, email format, unique email, and minimum password length
- `ExerciseService` validates required fields and trims data
- `WorkoutPlanService` validates required plan names
- `WorkoutService` validates dates and numeric workout values

Files:

- `app/src/Services/UserService.php`
- `app/src/Services/ExerciseService.php`
- `app/src/Services/WorkoutPlanService.php`
- `app/src/Services/WorkoutService.php`

## Sessions

Sessions are used to:

- store logged-in user id
- store logged-in user name
- store user role
- display success and error flash messages

Files:

- `app/public/index.php`
- `app/src/Services/UserService.php`
- multiple view files using `$_SESSION['success']` and `$_SESSION['error']`

## CSS and Responsive Design

The application is styled with Bootstrap 5.

Evidence:

- Bootstrap CSS import: `app/src/Views/layouts/header.php`
- Bootstrap JS bundle: `app/src/Views/layouts/footer.php`

Responsive behavior appears in:

- grid layout on home page: `app/src/Views/home/index.php`
- dashboard stat cards: `app/src/Views/dashboard/index.php`
- plan-selection cards: `app/src/Views/user-workouts/index.php`
- admin overview cards and table: `app/src/Views/admin/index.php`

The application also includes hover transitions for cards in:

- `app/src/Views/layouts/header.php`

## API Endpoints

The application exposes JSON endpoints through `ApiController`.

### `GET /api/plans`

Returns workout plans with their exercises.

File references:

- route: `app/public/index.php`
- controller: `app/src/Controllers/ApiController.php`
- service: `app/src/Services/WorkoutPlanService.php`

### `GET /api/dashboard-stats`

Returns dashboard summary statistics and weekly activity for the logged-in user.

Response includes:

- `summary.total_workouts`
- `summary.workouts_this_week`
- `summary.total_weight_lifted`
- `weekly_activity`

File references:

- route: `app/public/index.php`
- controller: `app/src/Controllers/ApiController.php`
- service: `app/src/Services/WorkoutService.php`
- repository: `app/src/Repositories/WorkoutRepository.php`

## JavaScript Functionality

The rubric requires JavaScript that reads JSON and updates part of the page without refreshing.

This is implemented on the dashboard:

- `app/src/Views/dashboard/index.php`

How it works:

- the page loads initial server-rendered statistics
- JavaScript calls `GET /api/dashboard-stats`
- the statistic values are replaced in the DOM
- the weekly activity chart is rebuilt dynamically from JSON data

This demonstrates:

- API consumption with `fetch()`
- DOM updates without a page refresh
- JSON processing on the client side

## CRUD Overview

### Exercises

- Create: `ExerciseController::store`
- Read: `ExerciseController::index`
- Update: `ExerciseController::update`
- Delete: `ExerciseController::delete`

Files:

- `app/src/Controllers/ExerciseController.php`
- `app/src/Repositories/ExerciseRepository.php`
- `app/src/Services/ExerciseService.php`

### Workout Plans

- Create: `WorkoutPlanController::store`
- Read: `WorkoutPlanController::index` and `WorkoutPlanController::show`
- Update: `WorkoutPlanController::update`
- Delete: `WorkoutPlanController::delete`

Files:

- `app/src/Controllers/WorkoutPlanController.php`
- `app/src/Repositories/WorkoutPlanRepository.php`
- `app/src/Services/WorkoutPlanService.php`

## Proposal Alignment

This implementation directly supports the approved proposal.

### Standard user

- Register and log in
- Browse workout plans
- choose an active plan
- log workouts
- view workout history
- view dashboard progress statistics

Relevant files:

- `app/src/Controllers/AuthController.php`
- `app/src/Controllers/UserWorkoutController.php`
- `app/src/Controllers/WorkoutController.php`
- `app/src/Controllers/DashboardController.php`

### Admin or trainer

- Manage exercises
- Manage workout plans
- Add exercises to plans
- Review users with workout totals

Relevant files:

- `app/src/Controllers/AdminController.php`
- `app/src/Controllers/ExerciseController.php`
- `app/src/Controllers/WorkoutPlanController.php`

## Accessibility (WCAG Considerations)

The project includes practical accessibility decisions that are documented here for the rubric.

### Semantic structure

- pages use headings and section-like content blocks
- tables are used for tabular admin data
- buttons and links are used for their intended purpose

Examples:

- `app/src/Views/admin/index.php`
- `app/src/Views/plans/index.php`
- `app/src/Views/dashboard/index.php`

### Form labeling

Inputs include explicit labels.

Examples:

- `app/src/Views/auth/register.php`
- `app/src/Views/auth/login.php`
- `app/src/Views/exercises/create.php`
- `app/src/Views/plans/create.php`
- `app/src/Views/workouts/create.php`

### Responsive layout

Bootstrap grid classes help the interface adapt to phone, tablet, laptop, and desktop sizes.

Examples:

- `app/src/Views/home/index.php`
- `app/src/Views/dashboard/index.php`
- `app/src/Views/user-workouts/index.php`

### Feedback and live updates

The dashboard chart container uses `aria-live="polite"` so screen readers can be informed when live statistics update.

File:

- `app/src/Views/dashboard/index.php`

## GDPR Considerations

The rubric asks that GDPR considerations are documented with references to the implementation.

### Data minimization

The application stores only the data needed for authentication, authorization, and workout tracking:

- user name
- email
- password hash
- role
- workout history and entries

Evidence:

- user model: `app/src/Models/User.php`
- user repository: `app/src/Repositories/UserRepository.php`
- workout repository: `app/src/Repositories/WorkoutRepository.php`
- workout entry repository: `app/src/Repositories/WorkoutEntryRepository.php`

### Password handling

Passwords are hashed before storage and never displayed.

Evidence:

- `app/src/Services/UserService.php`

### Deletion request information

The interface informs users that they can contact the administrator to request deletion of their account data.

Evidence:

- register page note: `app/src/Views/auth/register.php`
- footer privacy note: `app/src/Views/layouts/footer.php`

### Transparent data use

The register page and footer explain that only essential account and workout data is stored.

Evidence:

- `app/src/Views/auth/register.php`
- `app/src/Views/layouts/footer.php`

## Setup Instructions

### 1. Clone the repository

```bash
git clone <repository-url>
cd web_development_1_boilerplate-main
```

### 2. Start the containers

```bash
docker compose up
```

### 3. Install Composer dependencies

```bash
docker compose run --rm php composer install
```

### 4. Regenerate the autoloader if needed

```bash
docker compose run --rm php composer dump-autoload
```

### 5. Open the application

- Application: `http://localhost`
- PHPMyAdmin: `http://localhost:8080`

### 6. Default database credentials

Defined in `docker-compose.yml`.

Example from the starter setup:

- username: `developer`
- password: `secret123`

## Suggested Demo Flow

For presenting the project:

1. Register a normal user account
2. Log in as admin and create exercises
3. Create a workout plan and add exercises to it
4. Log in as the normal user
5. Select the workout plan
6. Log workouts using the plan exercises
7. Open the dashboard to show:
   - recent workouts
   - summary statistics
   - weekly activity chart loaded from the JSON API
8. Show the admin panel user overview

## Notes

- This repository includes a clean separation between controller, service, and repository responsibilities.
- The README intentionally references the most relevant files so the rubric items can be verified quickly.
- A public deployment URL should be added separately if required for final submission.
