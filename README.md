# Library API

A RESTful API for managing library books and rentals built with Laravel 12, implementing CQRS pattern with Docker support.

## Table of Contents

- [Setup Instructions](#setup-instructions)
- [Architecture](#architecture)
- [API Endpoints](#api-endpoints)
- [Trade-offs & Design Decisions](#trade-offs--design-decisions)

## Setup Instructions

### Prerequisites
- Docker & Docker Compose
- Git

### Quick Start

```bash
# Clone repository
git clone <repository-url>
cd library-api

# Run setup script
chmod +x docker-setup.sh
./docker-setup.sh
```

The script will:
- Create `.env` file
- Build and start Docker containers (PHP, MySQL, Redis, Nginx)
- Install dependencies
- Generate application key
- Run migrations and seed database
- Generate Swagger documentation

**Access:**
- API: http://localhost:8000/api/v1
- Swagger: http://localhost:8000/api/documentation

### Health Check Commands

```bash
# Run tests
docker exec library-api-app php artisan test

# Code style check
docker exec library-api-app ./vendor/bin/pint

# Static analysis
docker exec library-api-app ./vendor/bin/phpstan analyse
```

## Architecture

### CQRS Pattern (Command Query Responsibility Segregation)

The application separates read operations (Queries) from write operations (Commands):

**Commands** - Modify state (Create, Update, Delete)
- `RentBookCommand`, `CreateBookCommand`, `UpdateUserCommand`
- Handled by Command Handlers
- Invalidate caches after mutations

**Queries** - Read state (List, Get)
- `GetBookQuery`, `ListBooksQuery`, `GetUserQuery`
- Handled by Query Handlers
- Use Redis caching (300s TTL)

**Benefits:**
- Clear separation of concerns
- Easier to test and maintain
- Optimized read/write paths
- Scalable architecture

### Project Structure

```
app/
├── Domain/              # Business logic (CQRS)
│   ├── Auth/           
│   ├── Book/           
│   ├── BookRental/     
│   ├── User/           
│   └── Shared/         
├── Http/
│   ├── Controllers/    
│   ├── Middleware/ 
│   └── Requests/       
│   └── Resources/       
├── Models/             
├── Support/            # CommandBus, CacheManager
└── Enums/             

config/
└── cqrs.php           # Command/Query to Handler mapping
```

### Key Technologies

- **Laravel 12** - PHP framework
- **PHP 8.4** - Minimum required version
- **CQRS** - Command Query Responsibility Segregation
- **Sanctum** - API token authentication
- **Redis** - Caching layer
- **MySQL 8.0** - Database
- **Docker** - Containerization
- **Swagger/OpenAPI** - API documentation
- **PHPStan** - Static analysis (Level 5)
- **Laravel Pint** - Code style (Laravel preset)


### Default Credentials:
- Admin: `admin@library.com` / `password`
- Member: `member@library.com` / `password`

**Full API Documentation:** http://localhost:8000/api/documentation

## Trade-offs & Design Decisions

### Summary

This project prioritizes **simplicity and maintainability** over architectural purity. Key decisions favor pragmatic Laravel patterns while incorporating CQRS benefits without excessive complexity.

### 1. CQRS Without Event Sourcing

**Decision:** Implemented CQRS pattern for separating reads/writes but without full event sourcing.

**Trade-offs:**
- ✅ Simpler implementation, easier to understand
- ✅ Optimized read/write paths with caching
- ✅ Clear separation of concerns
- ❌ No event history/audit trail
- ❌ Cannot replay events

**Rationale:** For a library management system, the complexity of event sourcing outweighs benefits. CQRS alone provides enough separation for optimization and maintainability.

### 2. Direct Eloquent Usage (No Repository Pattern)

**Decision:** Handlers use Eloquent models directly instead of repositories.

**Trade-offs:**
- ✅ Less boilerplate code
- ✅ Leverages Laravel's powerful Eloquent features
- ✅ Faster development
- ❌ Tighter coupling to Eloquent
- ❌ Harder to switch ORMs

**Rationale:** Repository pattern adds unnecessary abstraction for this use case. Eloquent is stable and unlikely to change. Handlers already provide abstraction layer.

### 3. Point-Based Rate Limiting

**Decision:** Custom point-based rate limiter instead of Laravel's built-in throttle.

**Trade-offs:**
- ✅ More granular control (different costs per operation)
- ✅ Fairer resource allocation
- ✅ Better protection against abuse
- ❌ More complex implementation
- ❌ Requires Redis for distributed systems

**Rationale:** Different operations have different costs. Reading a book list (1 point) should allow more requests than creating a book (5 points).

### 4. Redis Caching Strategy

**Decision:** Cache query results with 300s TTL, invalidate on mutations.

**Trade-offs:**
- ✅ Significantly faster read operations
- ✅ Reduced database load
- ✅ Simple cache invalidation
- ❌ Potential stale data (max 5 minutes)
- ❌ Requires Redis infrastructure

**Rationale:** Library data doesn't change frequently. 5-minute staleness is acceptable for better performance.

### 5. Sanctum Over JWT

**Decision:** Laravel Sanctum for API authentication instead of JWT packages.

**Trade-offs:**
- ✅ Native Laravel integration
- ✅ Simpler token management
- ✅ Database-backed tokens (can revoke)
- ❌ Requires database query per request
- ❌ Not stateless like JWT

**Rationale:** Sanctum is officially supported, well-tested, and sufficient for this use case. Token revocation is important for password changes.

### 6. Soft Deletes

**Decision:** Use soft deletes for users and books.

**Trade-offs:**
- ✅ Data recovery possible
- ✅ Maintains referential integrity
- ✅ Audit trail
- ❌ Queries need `withTrashed()` awareness
- ❌ Database grows larger

**Rationale:** Library systems need historical data. Deleted users/books should remain for rental history.

### 7. PHPStan Level 5

**Decision:** PHPStan at level 5 (not max level 9).

**Trade-offs:**
- ✅ Good balance of strictness vs pragmatism
- ✅ Catches most type errors
- ✅ Doesn't fight Laravel's magic
- ❌ Some type issues may slip through

**Rationale:** Level 9 is too strict for Laravel projects (fights framework magic). Level 5 provides good type safety without excessive overhead.

### 8. Single Database

**Decision:** One MySQL database for all data (no separate read/write databases).

**Trade-offs:**
- ✅ Simpler setup and deployment
- ✅ No replication lag issues
- ✅ Easier transactions
- ❌ Read/write contention on same database
- ❌ Limited horizontal scaling

**Rationale:** For a library system, traffic is manageable with single database. Can add read replicas later if needed.

## Business Rules

- **Max Active Rentals:** 5 per user
- **Rental Period:** 14 days
- **Extension Period:** 7 days
- **Max Extensions:** 2 per rental
- **Rate Limit:** 100 points/minute
- **Cache TTL:** 300 seconds (5 minutes)

Run tests:
```bash
docker exec library-api-app php artisan test
```
