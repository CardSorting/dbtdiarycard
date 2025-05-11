# DBT Diary Card Application

A Laravel-based application for Dialectical Behavior Therapy (DBT) diary cards. This application allows therapists to track their clients' progress through electronic diary cards.

## Architecture

This application follows SOLID principles, Domain-Driven Design (DDD), Clean Architecture, and the Command Query Responsibility Segregation (CQRS) pattern.

### Key Components

- **Domain Layer**: Contains the core business logic and entities
- **Application Layer**: Contains commands, queries, and application services
- **Infrastructure Layer**: Contains implementations of repositories and services
- **UI Layer**: Contains API controllers and web views

## Features

- Therapist and client management
- Electronic DBT diary cards
- Daily emotion and urge tracking
- Skill usage tracking
- Behavior tracking
- Weekly summaries
- High-risk monitoring

## Installation

1. Clone the repository:
```
git clone https://github.com/yourusername/dbtdiarycard.git
cd dbtdiarycard
```

2. Install dependencies:
```
composer install
```

3. Set up your environment:
```
cp .env.example .env
php artisan key:generate
```

4. Configure your database in the `.env` file:
```
DB_CONNECTION=pgsql
DB_HOST=your_database_host
DB_PORT=your_database_port
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

5. Run migrations:
```
php artisan migrate
```

6. Seed the database (optional):
```
php artisan db:seed
```

7. Start the development server:
```
php artisan serve
```

## API Endpoints

### Diary Cards

- `GET /api/v1/diary-cards?client_id={clientId}` - Get all diary cards for a client
- `POST /api/v1/diary-cards` - Create a new diary card
- `GET /api/v1/diary-cards/{id}` - Get a specific diary card
- `GET /api/v1/diary-cards/by-client-week?client_id={clientId}&week_start_date={date}` - Get a diary card by client and week

## Project Structure

```
app/
├── Application/              # Application layer (Commands, Queries)
│   ├── Commands/
│   └── Queries/
├── Domain/                   # Domain layer (Entities, Repositories interfaces)
│   ├── Aggregates/
│   ├── Entities/
│   ├── Enums/
│   ├── Events/
│   ├── Exceptions/
│   ├── Repositories/
│   │   └── Interfaces/
│   ├── Services/
│   └── ValueObjects/
├── Http/                     # UI layer (Controllers)
│   ├── Controllers/
│   │   ├── Api/
│   │   └── Web/
│   └── Resources/
└── Infrastructure/           # Infrastructure layer (Implementations)
    ├── Commands/
    ├── Persistence/
    │   ├── QueryBuilders/
    │   ├── ReadModels/
    │   └── Repositories/
    ├── Queries/
    └── Services/
```

## License

The DBT Diary Card Application is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
